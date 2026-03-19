# Lotto System (wa-system-lotto)

ระบบบริหารจัดการหวย พัฒนาด้วย CodeIgniter 3 และ SQLite รองรับการทำงานผ่าน Container (Podman/Docker)

## ความต้องการของระบบ
- **Podman** หรือ **Docker**
- **Podman Compose** หรือ **Docker Compose**

## ขั้นตอนการติดตั้งและรันโปรเจกต์

1. **ดาวน์โหลดโปรเจกต์**
   ดาวน์โหลดไฟล์โปรเจกต์ลงในเครื่องของคุณ

2. **เริ่มทำงานด้วย Podman/Docker**
   รันสคริปต์เพื่อให้ระบบเริ่มทำงาน:
   ```bash
   sh podman.sh
   # หรือใช้คำสั่งโดยตรง
   podman-compose up -d
   ```
   ระบบจะรันอยู่ที่ URL: **http://localhost:8088**

3. **ติดตั้งฐานข้อมูล (Database Schema Initialization)**
   หากเข้าหน้าเว็บแล้วพบข้อผิดพลาด "no such table" ให้รันคำสั่งด้านล่างภายใน Container เพื่อสร้างตารางฐานข้อมูลและข้อมูลเริ่มต้น:
   ```bash
   podman exec -it wa-system-lotto php restore_lotto_schema.php
   ```

## ข้อมูลการเข้าใช้งาน
- **URL:** [http://localhost:8088](http://localhost:8088)
- **ชื่อผู้ใช้ (Username):** `admin`
- **รหัสผ่าน (Password):** `123456`

## โครงสร้างโปรเจกต์ที่สำคัญ
- `app/`: โค้ดส่วนหลักของแอปพลิเคชัน (Models, Controllers, Views)
- `database.sqlite`: ไฟล์ฐานข้อมูล SQLite สำหลักของระบบ
- `restore_lotto_schema.php`: สคริปต์สำหรับสร้างตารางและกู้คืนโครงสร้างฐานข้อมูล
- `podman.sh`: สคริปต์ความสะดวกสำหรับการติดตั้งและรัน Podman Compose

## การแก้ไขปัญหาเบื้องต้น
- หากพบข้อผิดพลาดเกี่ยวกับ **Carbon (Trailing data)** หรือ **JWT Decode Error**: ตรวจสอบว่าได้อัปเดตไฟล์ `app/core/MY_Controller.php` และสคริปต์ที่เกี่ยวข้องตามเวอร์ชันล่าสุดแล้ว
- การตั้งค่าฐานข้อมูลอยู่ที่: `app/config/database.php`


หากต้องการข้อมูลเพิ่มเติมติดต่อ p.kanthakamala@gmail.com