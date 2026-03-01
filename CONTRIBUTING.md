# Contribution Guidelines

เพื่อรักษามาตรฐานของโค้ดให้สะอาด (Clean Code) และง่ายต่อการ Maintain ขอให้ปฏิบัติตามกฎกติกาดังนี้ครับ

## 📝 Naming Conventions (การตั้งชื่อ)

- **Database Columns & Tables:** ใช้ `snake_case` ทั้งหมด 
  - *ตัวอย่าง:* `user_id`, `created_at`, `equipments`
- **PHP Variables & Functions:** ใช้ `camelCase` 
  - *ตัวอย่าง:* `$userData`, `checkLogin()`, `fetchEquipmentList()`
- **PHP Classes/Models:** ใช้ `PascalCase`
  - *ตัวอย่าง:* `DatabaseConnection`, `UserModel`
- **HTML/CSS IDs & Classes:** ใช้ `kebab-case` 
  - *ตัวอย่าง:* `btn-submit`, `login-form` (Tailwind จัดการส่วนใหญ่ให้แล้ว)

## 🗃 Coding Standard (PHP & JS)
- ใช้ PDO Prepared Statements ในทุก Query ที่มีการรับค่าจากผู้ใช้ **ห้าม** นำตัวแปรไปต่อ String ใน SQL โดยตรงเด็ดขาด
- การแจ้งเตือน (Alert/Confirm) ให้ใช้ปลั๊กอิน `jQuery Confirm` เท่านั้น เพื่อคุม UI ให้เป็นไปในทิศทางเดียวกัน ห้ามใช้ `alert()` ปกติ
- Response จาก PHP ที่ส่งกลับไปให้ AJAX ควรจัดรูปแบบเป็น JSON เสมอ เช่น:
  `echo json_encode(['status' => 'success', 'message' => 'Login successful']);`

## 🌿 Git Commit Message Format

ใช้รูปแบบ Conventional Commits เพื่อง่ายต่อการอ่านประวัติ:
- `feat:` เพิ่มฟีเจอร์ใหม่ (เช่น `feat: add ajax login system`)
- `fix:` แก้ไขบั๊ก (เช่น `fix: resolve pdo connection error`)
- `docs:` แก้ไข/เพิ่มเติมเอกสาร (เช่น `docs: update readme for docker setup`)
- `style:` จัดรูปแบบโค้ด หรือปรับ UI เล็กน้อย (เช่น `style: update button colors via tailwind`)
- `refactor:` ปรับโครงสร้างโค้ดโดยไม่กระทบการทำงาน (เช่น `refactor: extract database connection logic`)