#include <WiFi.h>
#include <PubSubClient.h>
#include <DHTesp.h>
#include <LiquidCrystal_I2C.h>
#include <ESP32Servo.h>

// WiFi
const char* WIFI_SSID = "Wokwi-GUEST";
const char* WIFI_PASSWORD = "";

// MQTT Broker
const char* MQTT_SERVER = "praktek.cloud.shiftr.io";
const int MQTT_PORT = 1883;
const char* MQTT_USER = "praktek";
const char* MQTT_PASSWORD = "alie";

// Topics
const char* TOPIC_TEMP = "iot/sensor/suhu";
const char* TOPIC_HUM = "iot/sensor/kelembapan";
const char* TOPIC_LCD = "iot/lcd/message";
const char* TOPIC_DEVICE = "iot/device/status";
const char* TOPIC_SERVO = "iot/servo/control";

#define DHT_PIN 15
#define SERVO_PIN 18

WiFiClient espClient;
PubSubClient client(espClient);
DHTesp dht;
LiquidCrystal_I2C lcd(0x27, 16, 2);
Servo servoMotor;

unsigned long lastSensorPublish = 0;
unsigned long lastDeviceHeartbeat = 0;

const unsigned long SENSOR_INTERVAL = 2000; // 2s to be gentle in simulator
const unsigned long HEARTBEAT_INTERVAL = 5000; // 5s heartbeat

String lastServoPayload = "";

void safePrintTopicPayload(const char* topic, const String &message) {
  Serial.print("TOPIC: ");
  Serial.println(topic);
  Serial.print("MSG: ");
  Serial.println(message);
}

void callback(char* topic, byte* payload, unsigned int length) {
  String message;
  for (unsigned int i = 0; i < length; i++) {
    message += (char)payload[i];
  }

  // Trim whitespace and newline characters
  message.trim();

  safePrintTopicPayload(topic, message);

  if (String(topic) == TOPIC_LCD) {
    lcd.clear();
    lcd.setCursor(0, 0);
    lcd.print("Message:");
    lcd.setCursor(0, 1);
    if (message.length() > 16) {
      message = message.substring(0, 16);
    }
    lcd.print(message);
  }

  if (String(topic) == TOPIC_SERVO) {
    // avoid repeated same command spam
    if (message == lastServoPayload) return;
    lastServoPayload = message;

    // Convert to integer safely
    int angle = 90; // default
    if (message.length() > 0) {
      angle = message.toInt();
    }

    angle = constrain(angle, 0, 180);

    Serial.print("Writing servo to: ");
    Serial.println(angle);

    servoMotor.write(angle);
  }
}

String makeClientId() {
  // Use MAC to make unique client id
  uint8_t mac[6];
  WiFi.macAddress(mac);
  char id[32];
  sprintf(id, "esp32-ali-%02X%02X", mac[4], mac[5]);
  return String(id);
}

void connectWiFi() {
  Serial.print("Connecting WiFi");
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  unsigned long start = millis();
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
    if (millis() - start > 20000) {
      Serial.println();
      Serial.println("WiFi connect timeout, retrying...");
      start = millis();
    }
  }
  Serial.println();
  Serial.print("WiFi Connected, IP: ");
  Serial.println(WiFi.localIP());
}

void publishDeviceStatus() {
  const char* payload = "{\"device_id\":\"esp32_ali\",\"status\":\"online\"}";
  bool sent = client.publish(TOPIC_DEVICE, payload);
  Serial.print("Device heartbeat: ");
  Serial.println(sent ? "sent" : "failed");
}

void connectMQTT() {
  if (WiFi.status() != WL_CONNECTED) {
    connectWiFi();
  }

  String clientId = makeClientId();

  while (!client.connected()) {
    Serial.print("Connecting MQTT...");
    if (client.connect(clientId.c_str(), MQTT_USER, MQTT_PASSWORD)) {
      Serial.println(" connected");
      // Subscribe and confirm
      if (client.subscribe(TOPIC_LCD)) {
        Serial.println("Subscribed to LCD topic");
      }
      if (client.subscribe(TOPIC_SERVO)) {
        Serial.println("Subscribed to SERVO topic");
      }
      publishDeviceStatus();
      lastDeviceHeartbeat = millis();
    } else {
      Serial.print(" failed, rc=");
      Serial.println(client.state());
      delay(2000);
    }
  }
}

void publishSensorData() {
  TempAndHumidity data = dht.getTempAndHumidity();
  float temp = data.temperature;
  float hum = data.humidity;

  if (isnan(temp) || isnan(hum)) {
    Serial.println("DHT read failed");
    return;
  }

  char buf[32];
  dtostrf(temp, 4, 2, buf);
  bool tempSent = client.publish(TOPIC_TEMP, buf);

  dtostrf(hum, 4, 2, buf);
  bool humSent = client.publish(TOPIC_HUM, buf);

  Serial.print("Temp publish: "); Serial.println(tempSent ? "sent" : "failed");
  Serial.print("Hum publish: "); Serial.println(humSent ? "sent" : "failed");
}

void setup() {
  Serial.begin(115200);
  delay(100);

  dht.setup(DHT_PIN, DHTesp::DHT22);

  lcd.init();
  lcd.backlight();
  lcd.setCursor(0, 0);
  lcd.print("Dashboard Ali");

  servoMotor.attach(SERVO_PIN);
  servoMotor.write(90);

  connectWiFi();

  client.setServer(MQTT_SERVER, MQTT_PORT);
  client.setCallback(callback);

  connectMQTT();
}

void loop() {
  if (WiFi.status() != WL_CONNECTED) {
    connectWiFi();
  }

  if (!client.connected()) {
    Serial.println("MQTT disconnected. Reconnecting...");
    connectMQTT();
  }

  client.loop();

  unsigned long currentTime = millis();

  if (currentTime - lastDeviceHeartbeat >= HEARTBEAT_INTERVAL) {
    lastDeviceHeartbeat = currentTime;
    publishDeviceStatus();
  }

  if (currentTime - lastSensorPublish >= SENSOR_INTERVAL) {
    lastSensorPublish = currentTime;
    publishSensorData();
  }
}
