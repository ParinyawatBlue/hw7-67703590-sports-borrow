### 3. `task.md` - แผนการทำงาน (Checklist)

```markdown
# Project Task & Checklist

## Phase 1: Database & Login System (Foundation)
- [ ] ออกแบบและสร้างไฟล์ `docker-compose.yml` สำหรับ PHP และ MySQL
- [ ] รันสคริปต์ SQL สร้างตาราง `users`, `equipments`, `borrowings`
- [ ] สร้างไฟล์เชื่อมต่อฐานข้อมูล `config/database.php` ด้วย PDO
- [ ] สร้างหน้า UI Login (`index.php`) ด้วย Tailwind CSS
- [ ] เขียนระบบ Login ฝั่ง Backend ตรวจสอบข้อมูลผู้ใช้และจัดการ Session
- [ ] ใช้ AJAX ส่งข้อมูล Login และใช้ jQuery Confirm แจ้งเตือนเมื่อสำเร็จ/ล้มเหลว

## Phase 2: Equipment Management (CRUD สำหรับ Admin/Staff)
- [ ] สร้างหน้า UI Dashboard และตารางแสดงรายการอุปกรณ์กีฬา
- [ ] **Create:** ทำฟอร์มเพิ่มอุปกรณ์ใหม่ (ใช้ AJAX + PDO Insert)
- [ ] **Read:** ดึงข้อมูลจากฐานข้อมูลมาแสดงผลแบบ Real-time (ไม่ต้องรีเฟรชหน้า)
- [ ] **Update:** ทำระบบแก้ไขข้อมูลและจำนวนอุปกรณ์ (อัปเดต Stock)
- [ ] **Delete:** ทำปุ่มลบอุปกรณ์ (เพิ่ม Confirmation ด้วย jQuery Confirm)

## Phase 3: Borrowing & Returning Core System (ฟังก์ชันหลัก)
- [ ] สร้างหน้า UI สำหรับให้นักศึกษาเลือกยืมอุปกรณ์ (แสดงเฉพาะอุปกรณ์ที่มี available_qty > 0)
- [ ] เขียนลอจิกการยืม: บันทึกลงตาราง `borrowings` และหักลบยอด `available_qty` ใน `equipments`
- [ ] สร้างหน้าประวัติการยืมของตัวเอง (สำหรับนักศึกษา)
- [ ] สร้างหน้าระบบคืนอุปกรณ์ (สำหรับ Staff): อัปเดตสถานะเป็น 'returned' และบวกยอด `available_qty` กลับคืน

## Phase 4: Security & Polish
- [ ] ตรวจสอบการป้องกัน SQL Injection อย่างเข้มงวดด้วยการทำ PDO Prepared Statements ทั้งหมด
- [ ] ปรับแต่ง UI/UX ให้ใช้งานผ่านมือถือได้สะดวก (Responsive Design)
- [ ] สรุปและทดสอบการทำงานของระบบแบบ End-to-End