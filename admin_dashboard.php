<?php
include 'config.php';
session_start();

// Proteksi: Hanya Admin yang boleh masuk
if ($_SESSION['role'] !== 'admin') { header("Location: login.php"); exit; }

// Logika Delete User (CRUD - Delete)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: admin_dashboard.php");
}

$users = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <title>Admin - Kelola User DigiTour</title>
</head>
<body class="bg-slate-100 font-sans">
    <div class="flex">
        <div class="w-64 h-screen bg-slate-900 p-6 text-white fixed">
            <h1 class="text-2xl font-bold mb-10">DigiTour Admin</h1>
            <nav class="space-y-4">
                <a href="#" class="flex items-center gap-3 text-blue-400 bg-slate-800 p-3 rounded-xl"><i data-lucide="users"></i> Kelola User</a>
                <a href="logout.php" class="flex items-center gap-3 text-red-400 p-3 hover:bg-slate-800 rounded-xl mt-20"><i data-lucide="log-out"></i> Keluar</a>
            </nav>
        </div>

        <div class="ml-64 p-10 w-full">
            <h2 class="text-3xl font-black text-slate-800 mb-8">Daftar Pengguna Website</h2>
            
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-slate-200">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="p-5 font-bold text-slate-600">Nama</th>
                            <th class="p-5 font-bold text-slate-600">Email</th>
                            <th class="p-5 font-bold text-slate-600">Role</th>
                            <th class="p-5 font-bold text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($users)): ?>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-5 font-medium"><?= $row['nama']; ?></td>
                            <td class="p-5 text-slate-500"><?= $row['email']; ?></td>
                            <td class="p-5">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $row['role'] == 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' ?>">
                                    <?= strtoupper($row['role']); ?>
                                </span>
                            </td>
                            <td class="p-5">
                                <?php if($row['role'] !== 'admin'): ?>
                                <a href="?hapus=<?= $row['id']; ?>" onclick="return confirm('Hapus user ini?')" class="text-red-500 hover:text-red-700 font-bold">Hapus</a>
                                <?php else: ?>
                                <span class="text-slate-300 italic text-sm">Tidak bisa hapus admin</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>