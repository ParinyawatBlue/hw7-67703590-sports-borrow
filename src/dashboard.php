<?php
session_start();

// ดึงไฟล์เชื่อมต่อฐานข้อมูล
require_once 'config/db.php';

// ตรวจสอบ Session ป้องกันการเข้าถึงโดยตรง
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$full_name = htmlspecialchars($_SESSION['full_name']);
$role = htmlspecialchars($_SESSION['role']);

// --- ดึงข้อมูลสถิติจากฐานข้อมูล ---
$stats = ['total' => 0, 'available' => 0, 'borrowed' => 0];
$latest_equipments = [];

try {
    // หาผลรวมจำนวนอุปกรณ์ (รวมทุกชิ้น ไม่ใช่แค่ประเภท)
    $stmt_stats = $conn->query("SELECT IFNULL(SUM(total_qty), 0) AS total, IFNULL(SUM(available_qty), 0) AS available FROM equipments");
    $row_stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);
    
    $stats['total'] = (int)$row_stats['total'];
    $stats['available'] = (int)$row_stats['available'];
    $stats['borrowed'] = $stats['total'] - $stats['available'];

    // ดึงรายการอุปกรณ์ล่าสุด 5 รายการ
    $stmt_latest = $conn->query("SELECT * FROM equipments ORDER BY id DESC LIMIT 5");
    $latest_equipments = $stmt_latest->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // กรณีมี Error ดาต้าเบส
    $db_error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8fafc; }
        
        /* Custom Animations */
        .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; opacity: 0; transform: translateY(20px); }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }

        /* Waving Hand Animation */
        .wave-hand { animation: wave 2.5s infinite; transform-origin: 70% 70%; display: inline-block; }
        @keyframes wave {
            0% { transform: rotate( 0.0deg) } 10% { transform: rotate(14.0deg) }
            20% { transform: rotate(-8.0deg) } 30% { transform: rotate(14.0deg) }
            40% { transform: rotate(-4.0deg) } 50% { transform: rotate(10.0deg) }
            60% { transform: rotate( 0.0deg) } 100% { transform: rotate( 0.0deg) }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-800">

    <aside class="w-72 bg-slate-900 text-white flex flex-col hidden md:flex shadow-2xl z-20 relative">
        <div class="absolute top-0 left-0 w-full h-48 bg-cyan-600 opacity-20 blur-[50px] rounded-full pointer-events-none"></div>

        <div class="h-20 flex items-center justify-center border-b border-slate-800/50 backdrop-blur-sm z-10">
            <h1 class="text-2xl font-bold tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 flex items-center">
                <i class="fa-solid fa-basketball text-cyan-400 mr-3 animate-bounce" style="animation-duration: 2s;"></i> 
                Sports Borrow
            </h1>
        </div>
        
        <nav class="flex-1 px-4 py-8 space-y-3 z-10 overflow-y-auto">
            <a href="dashboard.php" class="group flex items-center px-4 py-3.5 bg-gradient-to-r from-cyan-600 to-blue-600 text-white rounded-xl shadow-md shadow-cyan-900/50 transition-all duration-300">
                <i class="fa-solid fa-chart-pie w-8 text-lg group-hover:scale-110 transition-transform"></i> 
                <span class="font-medium">ภาพรวมระบบ</span>
            </a>
            <a href="equipments.php" class="group flex items-center px-4 py-3.5 text-slate-400 hover:bg-slate-800/80 hover:text-white rounded-xl transition-all duration-300">
                <i class="fa-solid fa-box-open w-8 text-lg group-hover:text-cyan-400 group-hover:scale-110 transition-all"></i> 
                <span class="font-medium">จัดการอุปกรณ์</span>
            </a>
            <a href="#" class="group flex items-center px-4 py-3.5 text-slate-400 hover:bg-slate-800/80 hover:text-white rounded-xl transition-all duration-300">
                <i class="fa-solid fa-right-left w-8 text-lg group-hover:text-cyan-400 group-hover:scale-110 transition-all"></i> 
                <span class="font-medium">รายการยืม-คืน</span>
            </a>
        </nav>

        <div class="p-5 border-t border-slate-800/50 z-10 bg-slate-900/50 backdrop-blur-md">
            <div class="flex items-center mb-5 bg-slate-800 p-3 rounded-xl border border-slate-700/50">
                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-cyan-500 to-blue-500 flex items-center justify-center text-white font-bold text-lg shadow-inner">
                    <?= mb_substr($full_name, 0, 1, 'UTF-8') ?>
                </div>
                <div class="ml-4 overflow-hidden">
                    <p class="text-sm font-semibold text-white truncate"><?= $full_name ?></p>
                    <p class="text-xs text-cyan-400 font-medium tracking-wide uppercase mt-0.5"><?= $role ?></p>
                </div>
            </div>
            <button id="btnLogout" class="group w-full flex items-center justify-center px-4 py-2.5 text-sm text-red-400 bg-red-400/10 hover:bg-red-500 hover:text-white rounded-xl transition-all duration-300">
                <i class="fa-solid fa-arrow-right-from-bracket mr-2 group-hover:-translate-x-1 transition-transform"></i> ออกจากระบบ
            </button>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen relative">
        <header class="h-20 bg-white/80 backdrop-blur-md shadow-sm flex items-center justify-between px-8 border-b border-slate-200 sticky top-0 z-10">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    สวัสดีครับ, <?= $full_name ?> <span class="wave-hand text-2xl">👋</span>
                </h2>
                <p class="text-sm text-slate-500 mt-1">ยินดีต้อนรับเข้าสู่ระบบจัดการอุปกรณ์กีฬา</p>
            </div>
            <div class="hidden sm:flex items-center text-slate-400">
                <i class="fa-regular fa-clock mr-2"></i>
                <span id="currentTime" class="text-sm font-medium"></span>
            </div>
        </header>

        <div class="p-8 overflow-y-auto">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="fade-in-up bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-slate-400 uppercase tracking-wide">อุปกรณ์ทั้งหมด (ชิ้น)</p>
                            <h3 class="text-3xl font-bold text-slate-700 mt-2"><?= number_format($stats['total']) ?></h3>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                            <i class="fa-solid fa-boxes-stacked text-2xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="fade-in-up delay-100 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-slate-400 uppercase tracking-wide">พร้อมให้ยืม (ชิ้น)</p>
                            <h3 class="text-3xl font-bold text-emerald-600 mt-2"><?= number_format($stats['available']) ?></h3>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                            <i class="fa-solid fa-check-circle text-2xl"></i>
                        </div>
                    </div>
                </div>

                <div class="fade-in-up delay-200 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group cursor-pointer">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-slate-400 uppercase tracking-wide">กำลังถูกยืม (ชิ้น)</p>
                            <h3 class="text-3xl font-bold text-amber-500 mt-2"><?= number_format($stats['borrowed']) ?></h3>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                            <i class="fa-solid fa-hand-holding-hand text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="fade-in-up delay-300 bg-white rounded-2xl shadow-sm border border-slate-100 p-1">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center">
                        <i class="fa-solid fa-list-ul text-cyan-500 mr-2"></i> รายการอุปกรณ์กีฬาล่าสุด
                    </h3>
                    <button onclick="window.location.href='equipments.php'" class="bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-md shadow-cyan-200 hover:shadow-lg transition-all transform hover:-translate-y-0.5 flex items-center">
                        <i class="fa-solid fa-gear mr-2"></i> จัดการอุปกรณ์
                    </button>
                </div>
                
                <?php if (count($latest_equipments) > 0): ?>
                    <div class="overflow-x-auto p-4">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                                    <th class="p-4 font-semibold rounded-tl-lg">ชื่ออุปกรณ์</th>
                                    <th class="p-4 font-semibold text-center">ทั้งหมด</th>
                                    <th class="p-4 font-semibold text-center rounded-tr-lg">พร้อมยืม</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($latest_equipments as $item): ?>
                                <tr class="hover:bg-slate-50 transition border-b border-slate-100">
                                    <td class="p-4 font-medium text-slate-800">
                                        <?= htmlspecialchars($item['name']) ?>
                                        <div class="text-xs text-slate-400 font-normal mt-1"><?= htmlspecialchars($item['description'] ?? '') ?></div>
                                    </td>
                                    <td class="p-4 text-center font-semibold text-blue-600"><?= number_format($item['total_qty']) ?></td>
                                    <td class="p-4 text-center font-semibold text-emerald-600"><?= number_format($item['available_qty']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="py-16 px-6 text-center">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-50 mb-4">
                            <i class="fa-solid fa-inbox text-4xl text-slate-300"></i>
                        </div>
                        <h4 class="text-lg font-semibold text-slate-700 mb-1">ยังไม่มีข้อมูลอุปกรณ์</h4>
                        <p class="text-slate-500 text-sm max-w-sm mx-auto">เริ่มต้นระบบของคุณโดยการเพิ่มอุปกรณ์กีฬาชิ้นแรกเข้าสู่ฐานข้อมูล</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <script>
        $(document).ready(function() {
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('th-TH', { hour: '2-digit', minute: '2-digit' });
                $('#currentTime').text(timeString + ' น.');
            }
            setInterval(updateTime, 1000);
            updateTime();

            $('#btnLogout').on('click', function(e) {
                e.preventDefault();
                $.confirm({
                    title: '<span class="text-xl font-bold"><i class="fa-solid fa-circle-exclamation text-red-500 mr-2"></i>ยืนยันการออกจากระบบ</span>',
                    content: 'คุณต้องการออกจากระบบยืม-คืนอุปกรณ์กีฬาใช่หรือไม่?',
                    type: 'red',
                    theme: 'modern',
                    animation: 'scale',
                    closeAnimation: 'scale',
                    animateFromElement: false,
                    buttons: {
                        confirm: {
                            text: 'ออกจากระบบ',
                            btnClass: 'btn-red text-white font-medium rounded-lg',
                            action: function () {
                                window.location.href = './controllers/logout.php';
                            }
                        },
                        cancel: {
                            text: 'ยกเลิก',
                            btnClass: 'btn-default font-medium rounded-lg'
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>