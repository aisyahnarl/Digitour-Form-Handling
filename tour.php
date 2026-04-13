<?php
session_start();
// Proteksi halaman: Jika belum login, tendang ke login.php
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
    <title>Guide Library - DigiTour</title>
</head>
<body class="bg-slate-50 font-sans">
    <div class="flex flex-col md:flex-row min-h-screen">
        <nav class="w-full md:w-72 bg-white border-r border-slate-200 p-6 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="text-3xl font-black text-blue-600 mb-10 tracking-tighter italic">DigiTour<span class="text-orange-500">.</span></div>
                
                <a href="dashboard.php" class="flex items-center gap-4 p-4 text-slate-500 hover:bg-blue-50 hover:text-blue-600 rounded-2xl transition-all duration-300">
                    <span class="text-xl">🏠</span> <span class="font-bold">Dashboard</span>
                </a>
                
                <a href="tour.php" class="flex items-center gap-4 p-4 bg-blue-600 text-white rounded-2xl shadow-lg shadow-blue-200 transition-all">
                    <span class="text-xl">🎥</span> <span class="font-bold">Guide Library</span>
                </a>
                
                <a href="map_real.php" class="flex items-center gap-4 p-4 text-slate-500 hover:bg-blue-50 hover:text-blue-600 rounded-2xl transition-all">
                    <span class="text-xl">📍</span> <span class="font-bold">Peta Real-Time</span>
                </a>
            </div>

            <div class="pb-6">
                <a href="logout.php" class="flex items-center gap-4 p-4 text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                    <span class="text-xl">🚪</span> <span class="font-bold">Keluar Akun</span>
                </a>
            </div>
        </nav>

        <main class="flex-1 p-6 md:p-12 overflow-y-auto">
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Perpustakaan Panduan</h1>
                    <p class="text-slate-500 mt-1">Pilih destinasi dan dengarkan cerita sejarahnya.</p>
                </div>
                <div class="flex gap-2">
                    <button class="px-5 py-2 bg-white border border-slate-200 rounded-full text-sm font-bold text-slate-600 hover:border-blue-400 transition">Semua</button>
                    <button class="px-5 py-2 bg-blue-600 text-white rounded-full text-sm font-bold shadow-md shadow-blue-100">Candi</button>
                    <button class="px-5 py-2 bg-white border border-slate-200 rounded-full text-sm font-bold text-slate-600 hover:border-blue-400 transition">Alam</button>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                <div class="bg-white rounded-[40px] overflow-hidden shadow-sm border border-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="assets/candi.jpg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute top-6 left-6 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-black text-blue-600 uppercase tracking-widest">Terpopuler</div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-black text-slate-800 mb-2">Candi Borobudur</h3>
                        <p class="text-slate-500 text-sm mb-8 leading-relaxed">Jelajahi relief Kamadhatu melalui panduan audio spasial eksklusif kami.</p>
                        
                        <div class="bg-slate-50 rounded-[24px] p-5 flex items-center gap-4 border border-slate-100">
                            <button class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all shadow-lg transform active:scale-90">
                                <span class="ml-1 text-lg">▶</span>
                            </button>
                            <div class="flex-1">
                                <div class="flex justify-between mb-2">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Audio Guide</span>
                                    <span class="text-[10px] font-bold text-blue-600">04:20</span>
                                </div>
                                <div class="h-1.5 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="w-1/3 h-full bg-blue-600 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[40px] overflow-hidden shadow-sm border border-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 group">
                    <div class="relative h-64 overflow-hidden">
                        <img src="assets/prambanan.jpg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute top-6 left-6 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-black text-orange-600 uppercase tracking-widest">Terbaru</div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-black text-slate-800 mb-2">Candi Prambanan</h3>
                        <p class="text-slate-500 text-sm mb-8 leading-relaxed">Dengarkan kisah epik Roro Jonggrang dalam format narasi cinematic audio.</p>
                        
                        <div class="bg-slate-50 rounded-[24px] p-5 flex items-center gap-4 border border-slate-100">
                            <button class="w-12 h-12 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-orange-500 transition-all shadow-lg transform active:scale-90">
                                <span class="ml-1 text-lg">▶</span>
                            </button>
                            <div class="flex-1">
                                <div class="flex justify-between mb-2">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Audio Guide</span>
                                    <span class="text-[10px] font-bold text-blue-600">06:15</span>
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