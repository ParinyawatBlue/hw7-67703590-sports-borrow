### 2. `architecture.md` - โครงสร้างระบบและฐานข้อมูล

```markdown
# System Architecture & Database Design

## 📁 โครงสร้างไฟล์ (File Structure)
เพื่อให้โค้ดเป็นระเบียบ เราจะแยกส่วนการทำงานออกจากกันอย่างชัดเจน:

```text
/
├── docker-compose.yml     # ตั้งค่า Docker สำหรับ PHP และ MySQL
├── /public                # ไฟล์ที่ให้เข้าถึงได้จากภายนอก (Web Root)
│   ├── index.php          # หน้า Login / หน้าแรก
│   ├── dashboard.php      # หน้า Dashboard หลัก
│   └── /assets            # CSS (Tailwind), JS, Images
├── /src                   # โค้ด Backend (PHP) ไม่ให้เข้าถึงโดยตรง
│   ├── /config            # ไฟล์ตั้งค่า เช่น database.php (PDO Connection)
│   ├── /controllers       # ไฟล์จัดการ Logic รับส่งข้อมูลผ่าน AJAX
│   └── /models            # คลาสจัดการ Database CRUD
└── /database              # ไฟล์ .sql สำหรับสร้างตาราง