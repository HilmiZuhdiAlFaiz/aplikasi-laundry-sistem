<?php
session_start();
include('config.php');

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Query untuk total pelanggan
$result_pelanggan = $conn->query("SELECT COUNT(*) AS total_pelanggan FROM customers");
$row_pelanggan = $result_pelanggan->fetch_assoc();
$total_pelanggan = $row_pelanggan['total_pelanggan'];

// Query untuk total pemesanan
$result_pemesanan = $conn->query("SELECT COUNT(*) AS total_pemesanan FROM orders");
$row_pemesanan = $result_pemesanan->fetch_assoc();
$total_pemesanan = $row_pemesanan['total_pemesanan'];

// Query untuk total pendapatan
$result_pendapatan = $conn->query("SELECT SUM(total_price) AS total_pendapatan FROM orders WHERE status = 'Lunas'");
$row_pendapatan = $result_pendapatan->fetch_assoc();
$total_pendapatan = $row_pendapatan['total_pendapatan'];

// Query untuk pemesanan pending
$result_pending = $conn->query("SELECT COUNT(*) AS total_pending FROM orders WHERE status = 'Diproses'");
$row_pending = $result_pending->fetch_assoc();
$total_pending = $row_pending['total_pending'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-laundry {
            background-image: url('https://images.unsplash.com/photo-1582735689369-4fe89db7114c?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-laundry min-h-screen">
    
    <!-- Overlay -->
    <div class="fixed inset-0 bg-gradient-to-br from-blue-900/40 to-purple-900/40 pointer-events-none"></div>

    <!-- Navbar -->
    <nav class="glass-effect shadow-2xl sticky top-0 z-50 border-b border-white/20 relative">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-3 rounded-xl shadow-lg">
                        <i class="fas fa-soap text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                            LaundryKu
                        </h1>
                        <p class="text-xs text-gray-600">Sistem Manajemen</p>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center space-x-2">
                    <a href="index.php" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium transition-all hover:shadow-lg transform hover:scale-105">
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                    <a href="pelanggan.php" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-white/50 font-medium transition-all">
                        <i class="fas fa-users mr-2"></i>Pelanggan
                    </a>
                    <a href="layanan.php" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-white/50 font-medium transition-all">
                        <i class="fas fa-tshirt mr-2"></i>Layanan
                    </a>
                    <a href="pemesanan.php" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-white/50 font-medium transition-all">
                        <i class="fas fa-shopping-cart mr-2"></i>Pemesanan
                    </a>
                    <a href="history.php" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-white/50 font-medium transition-all">
                        <i class="fas fa-history mr-2"></i>Riwayat
                    </a>
                    <a href="logout.php" class="px-4 py-2 rounded-xl text-red-600 hover:bg-red-50 font-medium transition-all">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="relative">
        <div class="container mx-auto px-6 py-12">
            <!-- Hero Section -->
            <div class="text-center mb-12">
                <h2 class="text-5xl md:text-6xl font-bold text-white mb-4 drop-shadow-2xl">
                    Selamat Datang di Sistem Kasir 
                </h2>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- Total Pelanggan -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 transform hover:scale-105 transition-all duration-300 border border-white/30">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl shadow-lg">
                            <i class="fas fa-users text-white text-3xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
                            Total
                        </span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-2">Total Pelanggan</h3>
                    <p class="text-5xl font-bold text-gray-800"><?php echo $total_pelanggan; ?></p>
                    <div class="mt-4 flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>Pelanggan Aktif</span>
                    </div>
                </div>

                <!-- Total Pemesanan -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 transform hover:scale-105 transition-all duration-300 border border-white/30">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-4 rounded-xl shadow-lg">
                            <i class="fas fa-shopping-cart text-white text-3xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">
                            Total
                        </span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-2">Total Pemesanan</h3>
                    <p class="text-5xl font-bold text-gray-800"><?php echo $total_pemesanan; ?></p>
                    <div class="mt-4 flex items-center text-sm text-green-600">
                        <i class="fas fa-check-circle mr-1"></i>
                        <span>Semua Status</span>
                    </div>
                </div>

                <!-- Pemesanan Pending -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 transform hover:scale-105 transition-all duration-300 border border-white/30">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-orange-500 to-orange-600 p-4 rounded-xl shadow-lg">
                            <i class="fas fa-clock text-white text-3xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-orange-600 bg-orange-100 px-3 py-1 rounded-full">
                            Pending
                        </span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-2">Menunggu Proses</h3>
                    <p class="text-5xl font-bold text-gray-800"><?php echo $total_pending; ?></p>
                    <div class="mt-4 flex items-center text-sm text-orange-600">
                        <i class="fas fa-hourglass-half mr-1"></i>
                        <span>Perlu Diproses</span>
                    </div>
                </div>

                <!-- Total Pendapatan -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 transform hover:scale-105 transition-all duration-300 border border-white/30">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-gradient-to-br from-green-500 to-green-600 p-4 rounded-xl shadow-lg">
                            <i class="fas fa-dollar-sign text-white text-3xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                            Lunas
                        </span>
                    </div>
                    <h3 class="text-gray-600 text-sm font-medium mb-2">Total Pendapatan</h3>
                    <p class="text-3xl font-bold text-gray-800">Rp <?php echo number_format($total_pendapatan ?? 0, 0, ',', '.'); ?></p>
                    <div class="mt-4 flex items-center text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span>Pembayaran Lunas</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="glass-effect rounded-2xl shadow-2xl p-8 border border-white/30 mb-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-3 text-3xl"></i>
                    Aksi Cepat
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="pelanggan.php" class="group bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-user-plus text-5xl mb-4 group-hover:scale-110 transition-transform"></i>
                        <h4 class="font-bold text-xl mb-2">Tambah Pelanggan</h4>
                        <p class="text-sm text-blue-100">Daftarkan pelanggan baru dengan cepat</p>
                    </a>
                    
                    <a href="pemesanan.php" class="group bg-gradient-to-br from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-plus-circle text-5xl mb-4 group-hover:scale-110 transition-transform"></i>
                        <h4 class="font-bold text-xl mb-2">Buat Pesanan</h4>
                        <p class="text-sm text-purple-100">Tambah pesanan laundry baru</p>
                    </a>
                    
                    <a href="history.php" class="group bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-8 rounded-2xl shadow-2xl transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-list-alt text-5xl mb-4 group-hover:scale-110 transition-transform"></i>
                        <h4 class="font-bold text-xl mb-2">Lihat Riwayat</h4>
                        <p class="text-sm text-green-100">Cek semua transaksi laundry</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="glass-effect shadow-2xl border-t border-white/20 relative">
        <div class="container mx-auto px-6 py-6">
            <div class="text-center">
                <p class="text-gray-700 font-medium">
                    &copy; 2025 <span class="font-bold text-blue-600">LaundryKu</span>. All Rights Reserved.
                </p>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>