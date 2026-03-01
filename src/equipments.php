<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$full_name = htmlspecialchars($_SESSION['full_name']);
$role = htmlspecialchars($_SESSION['role']);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการอุปกรณ์ | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <style> body { font-family: 'Kanit', sans-serif; background-color: #f8fafc; } </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-800">

    <aside class="w-72 bg-slate-900 text-white flex flex-col shadow-2xl z-20 hidden md:flex">
        <div class="h-20 flex items-center justify-center border-b border-slate-800/50">
            <h1 class="text-2xl font-bold tracking-wider text-cyan-400">Sports Borrow</h1>
        </div>
        <nav class="flex-1 px-4 py-8 space-y-3">
            <a href="dashboard.php" class="group flex items-center px-4 py-3.5 text-slate-400 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <i class="fa-solid fa-chart-pie w-8"></i> ภาพรวมระบบ
            </a>
            <a href="equipments.php" class="group flex items-center px-4 py-3.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-xl shadow-md">
                <i class="fa-solid fa-box-open w-8"></i> จัดการอุปกรณ์
            </a>
            <a href="#" class="group flex items-center px-4 py-3.5 text-slate-400 hover:bg-slate-800 hover:text-white rounded-xl transition">
                <i class="fa-solid fa-right-left w-8"></i> รายการยืม-คืน
            </a>
        </nav>
        <div class="p-5 border-t border-slate-800">
            <button id="btnLogout" class="w-full text-red-400 hover:bg-red-500 hover:text-white py-2 rounded-xl transition">
                <i class="fa-solid fa-sign-out-alt mr-2"></i> ออกจากระบบ
            </button>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen relative">
        <header class="h-20 bg-white shadow-sm flex items-center justify-between px-8 border-b border-slate-200">
            <h2 class="text-2xl font-bold text-slate-800">คลังอุปกรณ์กีฬา</h2>
        </header>

        <div class="p-8 overflow-y-auto">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-1">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-list text-cyan-500 mr-2"></i> รายการทั้งหมด</h3>
                    <button onclick="openModal('create')" class="bg-cyan-500 hover:bg-cyan-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow transition">
                        <i class="fa-solid fa-plus mr-2"></i> เพิ่มอุปกรณ์
                    </button>
                </div>
                
                <div class="overflow-x-auto p-4">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                                <th class="p-4 font-semibold rounded-tl-lg w-20 text-center">รูปภาพ</th>
                                <th class="p-4 font-semibold">ชื่ออุปกรณ์</th>
                                <th class="p-4 font-semibold">รายละเอียด</th>
                                <th class="p-4 font-semibold text-center">ทั้งหมด</th>
                                <th class="p-4 font-semibold text-center">พร้อมยืม</th>
                                <th class="p-4 font-semibold text-center rounded-tr-lg">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody id="equipmentTableBody" class="divide-y divide-slate-100">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div id="equipmentModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform scale-95 transition-transform duration-300" id="modalContent">
            <div class="bg-gradient-to-r from-cyan-500 to-blue-500 p-6 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white" id="modalTitle">เพิ่มอุปกรณ์ใหม่</h3>
                <button onclick="closeModal()" class="text-white hover:text-slate-200 transition"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <form id="equipmentForm" class="p-6 space-y-4">
                <input type="hidden" id="equip_id" name="id">
                <input type="hidden" id="form_action" name="action" value="create">
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ลิงก์รูปภาพ (URL)</label>
                    <input type="url" id="equip_image" name="image_url" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none" placeholder="https://...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ชื่ออุปกรณ์ *</label>
                    <input type="text" id="equip_name" name="name" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">รายละเอียด (ถ้ามี)</label>
                    <textarea id="equip_desc" name="description" rows="2" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">จำนวนทั้งหมด *</label>
                    <input type="number" id="equip_qty" name="total_qty" required min="1" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                <div class="pt-4 flex justify-end space-x-3 border-t border-slate-100">
                    <button type="button" onclick="closeModal()" class="px-5 py-2 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg font-medium transition">ยกเลิก</button>
                    <button type="submit" class="px-5 py-2 bg-cyan-500 hover:bg-cyan-600 text-white rounded-lg font-medium transition shadow-md">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadEquipments();

            $('#equipmentForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: 'controllers/equipment_controller.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(res) {
                        if(res.status === 'success') {
                            closeModal();
                            loadEquipments();
                            $.alert({ title: 'สำเร็จ!', content: res.message, type: 'green', theme: 'modern', autoClose: 'ok|1500' });
                        } else {
                            $.alert({ title: 'ผิดพลาด!', content: res.message, type: 'red', theme: 'modern' });
                        }
                    }
                });
            });

            $('#btnLogout').click(function() { window.location.href = './controllers/logout.php'; });
        });

        function loadEquipments() {
            $.ajax({
                url: 'controllers/equipment_controller.php',
                type: 'GET',
                data: { action: 'read' },
                dataType: 'json',
                success: function(res) {
                    let html = '';
                    if(res.data && res.data.length > 0) {
                        res.data.forEach(function(item) {
                            // จัดการกรณีไม่มีรูปภาพ ให้แสดงไอคอนแทน
                            let imgTag = item.image_url 
                                ? `<img src="${item.image_url}" class="w-12 h-12 rounded-lg object-cover mx-auto shadow-sm border border-slate-200">` 
                                : `<div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center mx-auto text-slate-400 border border-slate-200"><i class="fa-solid fa-image"></i></div>`;
                            
                            // ป้องกัน Error กรณีมี Single Quote ในชื่อหรือรายละเอียด
                            let safeName = item.name ? item.name.replace(/'/g, "&#39;") : '';
                            let safeDesc = item.description ? item.description.replace(/'/g, "&#39;") : '';
                            let safeImg = item.image_url ? item.image_url.replace(/'/g, "&#39;") : '';

                            html += `<tr class="hover:bg-slate-50 transition border-b border-slate-100">
                                <td class="p-4 text-center">${imgTag}</td>
                                <td class="p-4 font-medium text-slate-800">${item.name}</td>
                                <td class="p-4 text-slate-500 text-sm truncate max-w-[200px]">${item.description || '-'}</td>
                                <td class="p-4 text-center font-semibold text-blue-600">${item.total_qty}</td>
                                <td class="p-4 text-center font-semibold text-emerald-600">${item.available_qty}</td>
                                <td class="p-4 text-center space-x-2">
                                    <button onclick="openModal('update', ${item.id}, '${safeName}', '${safeDesc}', ${item.total_qty}, '${safeImg}')" class="text-amber-500 hover:text-amber-600 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition" title="แก้ไข"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button onclick="deleteEquipment(${item.id})" class="text-red-500 hover:text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition" title="ลบ"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>`;
                        });
                    } else {
                        html = `<tr><td colspan="6" class="p-8 text-center text-slate-400">ยังไม่มีข้อมูลอุปกรณ์ในระบบ</td></tr>`;
                    }
                    $('#equipmentTableBody').html(html);
                }
            });
        }

        function openModal(action, id = '', name = '', desc = '', qty = '', imageUrl = '') {
            $('#form_action').val(action);
            $('#equip_id').val(id);
            $('#equip_name').val(name.replace(/&#39;/g, "'"));
            $('#equip_desc').val(desc !== 'null' ? desc.replace(/&#39;/g, "'") : '');
            $('#equip_qty').val(qty);
            $('#equip_image').val(imageUrl !== 'null' ? imageUrl.replace(/&#39;/g, "'") : ''); // โหลดรูปลงฟอร์ม
            
            $('#modalTitle').text(action === 'create' ? 'เพิ่มอุปกรณ์ใหม่' : 'แก้ไขอุปกรณ์');
            $('#equipmentModal').removeClass('hidden');
            setTimeout(() => $('#modalContent').removeClass('scale-95').addClass('scale-100'), 10);
        }

        function closeModal() {
            $('#modalContent').removeClass('scale-100').addClass('scale-95');
            setTimeout(() => {
                $('#equipmentModal').addClass('hidden');
                $('#equipmentForm')[0].reset();
            }, 300);
        }

        function deleteEquipment(id) {
            $.confirm({
                title: 'ยืนยันการลบ!',
                content: 'คุณแน่ใจหรือไม่ว่าต้องการลบอุปกรณ์นี้?',
                type: 'red', theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ลบข้อมูล', btnClass: 'btn-red',
                        action: function () {
                            $.post('controllers/equipment_controller.php', { action: 'delete', id: id }, function(res) {
                                if(res.status === 'success') loadEquipments();
                                else $.alert('เกิดข้อผิดพลาดในการลบ');
                            }, 'json');
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }
    </script>
</body>
</html>