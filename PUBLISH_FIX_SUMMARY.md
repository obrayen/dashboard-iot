# MQTT Publish Fix Summary

## ✅ Changes Made

### 1. **Enhanced Error Logging in Controllers**

#### LCDController.php
- Added try-catch block to capture connection/publish errors
- Added Log::info() calls to trace execution flow
- Added 100ms delay (usleep) after publish to ensure message is sent before disconnect
- Returns error message in JSON response for debugging

#### ServoController.php  
- Added try-catch block to capture connection/publish errors
- Added Log::info() calls to trace execution flow
- Added 100ms delay (usleep) after publish to ensure message is sent before disconnect
- Returns error message in JSON response for debugging
- Fixed angle response (was returning $request->angle instead of $angle variable)

### 2. **Enhanced MQTT Listener Logging**

#### MQTTSubscribe.php (Console Command)
- Added connection error handling with logging
- Added Log facade import
- Added subscriptions for `iot/lcd/message` and `iot/servo/control` (debug purposes)
- Added loop error handling
- All callbacks now log to both console and storage/logs/laravel.log

### 3. **Debug Subscriptions**
The listener now monitors ALL topics for debugging:
- ✓ `iot/sensor/suhu` → Stores in DB
- ✓ `iot/sensor/kelembapan` → Stores in DB  
- ✓ `iot/device/status` → Stores in DB
- ✓ `iot/lcd/message` → Logs only (for verification)
- ✓ `iot/servo/control` → Logs only (for verification)

---

## 🧪 How to Test Publish Direction

### **Step 1: Start MQTT Listener (Terminal 1)**
```bash
cd "c:\Punya Ali\SIoT_buparni\Dashboard-SIoT-main"
php artisan mqtt:subscribe
```
You should see: `MQTT Listening...`

### **Step 2: Monitor Laravel Logs (Terminal 2)**
```bash
cd "c:\Punya Ali\SIoT_buparni\Dashboard-SIoT-main"
Get-Content storage/logs/laravel.log -Wait
```

### **Step 3: Send Test Message from Dashboard**
1. Open http://localhost:8000/dashboard
2. In the LCD section, enter a message like "TEST" and click Send
3. Or move the Servo slider to test angle control

### **Step 4: Observe Results**

#### ✅ Success Case - Should see:
**Terminal 1 (Listener):**
```
LCD MESSAGE: TEST
```

**Terminal 2 (Logs):**
```
[INFO] LCD: MQTT connected
[INFO] LCD: Message published
[INFO] LCD message forwarded
```

**Wokwi Serial Monitor:**
```
Received: TEST
```

#### ❌ Failure Cases - Should see errors:

**Connection Error:**
```
[ERROR] LCD Error: Connection refused at praktek.cloud.shiftr.io:1883
```
→ Check MQTT_HOST, MQTT_PORT, MQTT_USERNAME, MQTT_PASSWORD in .env

**Publish Error:**
```
[ERROR] LCD Error: Failed to publish message
```
→ Check MQTT broker status at https://cloud.shiftr.io

**ESP32 Not Receiving:**
- Message appears in listener but not in Wokwi
→ Check ESP32 has client.subscribe() for the topic

---

## 📋 Expected Behavior

### Dashboard → MQTT → ESP32 Flow:

1. **Dashboard (Frontend)**
   - User clicks "Send" on LCD form or moves servo slider
   - JavaScript sends POST to `/lcd/send` or `/servo/send`
   - Request includes message or angle + CSRF token

2. **Laravel Controller**
   - LCDController.send() or ServoController.send() receives request
   - Validates input
   - Connects to MQTT broker (praktek.cloud.shiftr.io:1883)
   - Publishes message to topic with QoS=0, retain=false
   - Waits 100ms for delivery
   - Disconnects
   - Returns JSON response

3. **MQTT Broker (Shiftr.io)**
   - Receives publish message
   - Routes to all subscribers of that topic

4. **MQTT Listener (Laravel)**
   - Receives message on subscribed topics
   - Logs it for debugging

5. **ESP32 (Wokwi)**
   - Has connected to MQTT broker
   - Is subscribed to `iot/lcd/message` and `iot/servo/control`
   - Receives message from broker
   - Calls callback function
   - Updates LCD or moves servo

---

## 🔍 Debugging Checklist

- [ ] Listener shows "MQTT Listening..." on startup
- [ ] Listener receives sensor data from ESP32 (Suhu/Kelembapan messages)
- [ ] Laravel logs show LCD/Servo connection success
- [ ] Laravel logs show message published successfully  
- [ ] Listener receives LCD/Servo messages
- [ ] Wokwi serial monitor shows received messages
- [ ] Servo physically moves in simulator
- [ ] LCD physically updates in simulator

---

## ⚙️ Routes & Endpoints

| Endpoint | Method | Protected | Purpose |
|----------|--------|-----------|---------|
| `/lcd/send` | POST | ✓ Auth | Send message to LCD via MQTT |
| `/servo/send` | POST | ✓ Auth | Send angle to servo via MQTT |
| `/dashboard` | GET | ✓ Auth | Dashboard UI |
| `/dashboard/realtime` | GET | ✓ Auth | Real-time sensor data |

---

## 📌 Files Modified

- ✅ `app/Http/Controllers/LCDController.php`
- ✅ `app/Http/Controllers/ServoController.php`
- ✅ `app/Console/Commands/MQTTSubscribe.php`
- ✅ `PUBLISH_TEST.md` (new - testing instructions)

---

## 🚀 Next Steps if Still Not Working

1. **Check MQTT Broker Status**
   - Visit https://cloud.shiftr.io
   - Login with praktek / alie
   - Verify your connections are listed

2. **Test MQTT Connection from CLI**
   ```bash
   # Use mosquitto_pub/mosquitto_sub if available
   mosquitto_pub -h praktek.cloud.shiftr.io -p 1883 -u praktek -P alie -t "iot/lcd/message" -m "TEST"
   ```

3. **Verify ESP32 Code**
   - Check esp32-main.ino has proper client.subscribe() calls
   - Verify callback functions are defined
   - Check client.loop() is running

4. **Check Network/Firewall**
   - Ensure praktek.cloud.shiftr.io:1883 is reachable
   - No proxy/firewall blocking MQTT port 1883

5. **Enable Debug Mode**
   - Set Laravel APP_DEBUG=true in .env
   - Check storage/logs/laravel.log for detailed errors
