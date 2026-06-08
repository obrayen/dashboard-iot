# Testing MQTT Publish Direction (Dashboard → ESP32)

## Langkah-langkah untuk debug mengapa input ke Wokwi tidak bekerja:

### 1. **Jalankan listener di terminal terpisah**
```bash
cd "c:\Punya Ali\SIoT_buparni\Dashboard-SIoT-main"
php artisan mqtt:subscribe
```
Akan menampilkan: `MQTT Listening...`

### 2. **Cek Laravel logs real-time** (terminal lain)
```bash
cd "c:\Punya Ali\SIoT_buparni\Dashboard-SIoT-main"
tail -f storage/logs/laravel.log
```
Atau di Windows:
```bash
Get-Content storage/logs/laravel.log -Wait
```

### 3. **Test LCD message (gunakan curl)**
```bash
curl -X POST http://localhost:8000/lcd/send \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: token-here" \
  -d "{\"message\": \"TEST\"}"
```

### 4. **Test servo angle (gunakan curl)**
```bash
curl -X POST http://localhost:8000/servo/send \
  -H "Content-Type: application/json" \
  -H "X-CSRF-TOKEN: token-here" \
  -d "{\"angle\": 90}"
```

### 5. **Amati output pada:**
- ✓ Terminal listener (harus muncul "LCD MESSAGE:" atau "SERVO ANGLE:")
- ✓ Laravel logs (harus muncul "LCD connected" dan "Message published")
- ✓ Wokwi serial monitor (harus muncul pesan LCD atau gerakan servo)

---

## Yang akan dicek:

1. **LCD Message Flow:**
   - [x] Laravel connects to MQTT ✓
   - [ ] Message published to `iot/lcd/message` ✓
   - [ ] Listener receives message on `iot/lcd/message` 
   - [ ] ESP32 callback receives message
   - [ ] LCD displays message

2. **Servo Angle Flow:**
   - [x] Laravel connects to MQTT ✓
   - [ ] Angle published to `iot/servo/control` ✓
   - [ ] Listener receives angle on `iot/servo/control`
   - [ ] ESP32 callback receives angle
   - [ ] Servo moves to angle

---

## Possible Issues Checklist:

- [ ] MQTT connection failed
  - Check: Laravel logs for connection errors
  - Fix: Verify MQTT credentials in .env
  
- [ ] Message published but not reaching MQTT server
  - Check: Listener output for message receipt
  - Fix: Check Shiftr.io broker dashboard at https://cloud.shiftr.io
  
- [ ] ESP32 not subscribed to topics
  - Check: Wokwi serial monitor
  - Fix: Verify ESP32 code has client.subscribe() calls
  
- [ ] Topic name mismatch
  - Check: Listener topics vs ESP32 subscriptions
  - Expected: `iot/lcd/message`, `iot/servo/control`
  
- [ ] Network/Firewall blocking
  - Check: MQTT connection from Laravel
  - Fix: Verify praktek.cloud.shiftr.io:1883 is accessible
