<?php
session_start();
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Nature Guide - DigiTour</title>
</head>
<body class="bg-slate-50 font-sans">
    <div class="flex flex-col md:flex-row min-h-screen">
        <nav class="w-full md:w-72 bg-white border-r border-slate-200 p-6 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="text-3xl font-black text-blue-600 mb-10 tracking-tighter italic">DigiTour<span class="text-orange-500">.</span></div>
                <a href="dashboard.php" class="flex items-center gap-4 p-4 text-slate-500 hover:bg-blue-50 rounded-2xl transition-all">
                    <span class="text-xl">🏠</span> <span class="font-bold">Dashboard</span>
                </a>
                <a href="tour.php" class="flex items-center gap-4 p-4 bg-blue-600 text-white rounded-2xl shadow-lg transition-all">
                    <span class="text-xl">🎥</span> <span class="font-bold">Guide Library</span>
                </a>
                <a href="map_real.php" class="flex items-center gap-4 p-4 text-slate-500 hover:bg-blue-50 rounded-2xl transition-all">
                    <span class="text-xl">📍</span> <span class="font-bold">Peta Real-Time</span>
                </a>
            </div>
            <div class="pb-6">
                <a href="logout.php" class="flex items-center gap-4 p-4 text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                    <span class="text-xl">🚪</span> <span class="font-bold">Keluar</span>
                </a>
            </div>
        </nav>

        <main class="flex-1 p-6 md:p-12 overflow-y-auto">
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Wisata Alam</h1>
                    <p class="text-slate-500 mt-1">Dengarkan harmoni alam dan cerita di baliknya.</p>
                </div>
                <div class="flex gap-2">
                    <a href="tour.php" class="px-5 py-2 bg-white border border-slate-200 rounded-full text-sm font-bold text-slate-600">Semua</a>
                    <a href="#" class="px-5 py-2 bg-white border border-slate-200 rounded-full text-sm font-bold text-slate-600">Candi</a>
                    <a href="tour_alam.php" class="px-5 py-2 bg-blue-600 text-white rounded-full text-sm font-bold shadow-md">Alam</a>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                <div class="bg-white rounded-[40px] overflow-hidden shadow-sm border border-slate-100 hover:shadow-2xl transition-all group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1588339444919-246e45f956c1?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute top-6 left-6 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-black text-green-600 uppercase tracking-widest">Pegunungan</div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-black text-slate-800 mb-2">Gunung Bromo</h3>
                        <p class="text-slate-500 text-sm mb-8 leading-relaxed">Nikmati narasi tentang legenda Suku Tengger dan keindahan pasir berbisik.</p>
                        
                        <div class="bg-slate-50 rounded-[24px] p-5 flex items-center gap-4 border border-slate-100">
                            <button class="w-12 h-12 bg-green-600 text-white rounded-full flex items-center justify-center hover:bg-orange-500 shadow-lg">▶</button>
                            <div class="flex-1">
                                <div class="flex justify-between mb-2">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Audio Guide</span>
                                    <span class="text-[10px] font-bold text-green-600">08:45</span>
                                </div>
                                <div class="h-1.5 bg-slate-200 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                </div>
        </main>
    </div>
</body>
</html>