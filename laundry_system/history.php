<?php
include('config.php');

// Query untuk menampilkan riwayat pemesanan
$query = "SELECT o.order_id, c.name AS customer_name, s.service_name, o.total_price, o.payment_method, o.status, o.order_date 
          FROM orders o
          JOIN customers c ON o.customer_id = c.customer_id
          JOIN services s ON o.service_id = s.service_id
          ORDER BY o.order_date DESC";
$result = $conn->query($query);

// Menjalankan query dan memeriksa apakah berhasil
if (!$result) {
    die("Query gagal: " . $conn->error); // Menampilkan error jika query gagal
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - Sistem Kasir Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-laundry {
            background-image: url('https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }
        @keyframes slideIn {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .slide-in { animation: slideIn 0.5s ease-out; }
        .fade-in { animation: fadeIn 0.6s ease-out; }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-laundry min-h-screen">

    <!-- Overlay -->
    <div class="fixed inset-0 bg-gradient-to-br from-green-900/40 to-teal-900/40 pointer-events-none"></div>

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
                    <a href="index.php" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-white/50 font-medium transition-all">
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
                    <a href="history.php" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium transition-all hover:shadow-lg">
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
    <div class="container mx-auto px-6 py-8 relative">
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <h2 class="text-5xl font-bold text-white mb-2 drop-shadow-2xl">
                <i class="fas fa-history text-green-400 mr-3"></i>
                Riwayat Pemesanan
            </h2>
            <p class="text-xl text-white/90 drop-shadow-lg">Lihat semua transaksi laundry</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <?php
            $result->data_seek(0);
            $total_orders = $result->num_rows;
            $pending = $lunas = $dibatalkan = 0;
            while ($row = $result->fetch_assoc()) {
                if ($row['status'] == 'Diproses') $pending++;
                if ($row['status'] == 'Lunas') $lunas++;
                if ($row['status'] == 'Dibatalkan') $dibatalkan++;
            }
            $result->data_seek(0);
            ?>
            
            <div class="glass-effect rounded-2xl shadow-2xl p-6 border border-white/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 font-medium mb-2">Menunggu Proses</p>
                        <p class="text-4xl font-bold text-orange-600"><?php echo $pending; ?></p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-white text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl shadow-2xl p-6 border border-white/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 font-medium mb-2">Sudah Lunas</p>
                        <p class="text-4xl font-bold text-green-600"><?php echo $lunas; ?></p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-white text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="glass-effect rounded-2xl shadow-2xl p-6 border border-white/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 font-medium mb-2">Dibatalkan</p>
                        <p class="text-4xl font-bold text-red-600"><?php echo $dibatalkan; ?></p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-times-circle text-white text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8 border border-white/30">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-list text-blue-600 mr-3"></i>
                    Semua Transaksi
                </h3>
                <a href="pemesanan.php" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                    <i class="fas fa-plus-circle mr-2"></i>Buat Pesanan Baru
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                            <th class="px-6 py-4 text-left rounded-tl-xl">Order ID</th>
                            <th class="px-6 py-4 text-left">Pelanggan</th>
                            <th class="px-6 py-4 text-left">Layanan</th>
                            <th class="px-6 py-4 text-left">Total</th>
                            <th class="px-6 py-4 text-left">Pembayaran</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-left">Tanggal</th>
                            <th class="px-6 py-4 text-center rounded-tr-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/50">
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="border-b border-gray-200 hover:bg-white/80 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-bold text-blue-600">#<?php echo str_pad($row['order_id'], 4, '0', STR_PAD_LEFT); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                        <?php echo strtoupper(substr($row['customer_name'], 0, 1)); ?>
                                    </div>
                                    <span class="font-medium text-gray-800"><?php echo $row['customer_name']; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">
                                    <i class="fas fa-tshirt mr-1"></i><?php echo $row['service_name']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-green-600 text-lg">
                                    Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-700 font-medium">
                                    <?php 
                                    $payment_icons = [
                                        'Cash' => '💵',
                                        'Transfer Bank' => '🏦',
                                    ];
                                    echo $payment_icons[$row['payment_method']] ?? '💰';
                                    echo ' ' . $row['payment_method']; 
                                    ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php
                                $status_class = [
                                    'Diproses' => 'bg-orange-100 text-orange-800 border-orange-300',
                                    'Lunas' => 'bg-green-100 text-green-800 border-green-300',
                                    'Dibatalkan' => 'bg-red-100 text-red-800 border-red-300'
                                ];
                                $status_icon = [
                                    'Diproses' => 'fa-clock',
                                    'Lunas' => 'fa-check-circle',
                                    'Dibatalkan' => 'fa-times-circle'
                                ];
                                ?>
                                <span class="px-3 py-2 rounded-full text-sm font-bold border-2 inline-flex items-center <?php echo $status_class[$row['status']]; ?>">
                                    <i class="fas <?php echo $status_icon[$row['status']]; ?> mr-1"></i>
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                <i class="fas fa-calendar mr-1 text-gray-500"></i>
                                <?php echo date('d/m/Y H:i', strtotime($row['order_date'])); ?>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <?php if ($row['status'] == 'Diproses'): ?>
                                    <div class="flex gap-2 justify-center">
                                        <a href="konfirmasi.php?order_id=<?php echo $row['order_id']; ?>" 
                                           class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-lg font-medium transition-all transform hover:scale-105 shadow-md">
                                            <i class="fas fa-check mr-1"></i>Konfirmasi
                                        </a>
                                        <a href="batal.php?order_id=<?php echo $row['order_id']; ?>" 
                                           onclick="return confirm('Yakin ingin membatalkan pesanan ini?');"
                                           class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-lg font-medium transition-all transform hover:scale-105 shadow-md">
                                            <i class="fas fa-times mr-1"></i>Batal
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-500 text-sm">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upload Foto Barang Rusak -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8 fade-in" style="animation-delay: 0.2s">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-camera mr-2 text-red-600"></i>
                Upload Foto 
            </h3>
            <form action="upload_foto.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label for="foto" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-image mr-1 text-red-600"></i> Pilih Foto
                    </label>
                    <input 
                        type="file" 
                        name="foto" 
                        id="foto" 
                        accept="image/*" 
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all outline-none"
                    >
                </div>
                <button 
                    type="submit" 
                    class="bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-3 rounded-lg hover:shadow-xl transition font-semibold"
                >
                    <i class="fas fa-upload mr-2"></i>
                    Upload Foto
                </button>
            </form>
        </div>

        <!-- Daftar Foto -->
        <div class="bg-white rounded-xl shadow-lg p-6 fade-in" style="animation-delay: 0.3s">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-images mr-2 text-orange-600"></i>
                Galeri baju bersih
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php
                $sql = "SELECT * FROM damaged_items ORDER BY item_id DESC";
                $result_foto = $conn->query($sql);

                if ($result_foto->num_rows > 0) {
                    while ($row = $result_foto->fetch_assoc()) {
                        echo '<div class="relative group overflow-hidden rounded-lg shadow-lg card-hover">';
                        echo '<img src="' . $row['foto_path'] . '" alt="Foto Barang Rusak" class="w-full h-48 object-cover">';
                        echo '<div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center">';
                        echo '<i class="fas fa-search-plus text-white text-2xl"></i>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="col-span-full text-center py-12 text-gray-500">';
                    echo '<i class="fas fa-image text-6xl mb-4 opacity-30"></i>';
                    echo '<p>Belum ada foto barang rusak yang diupload.</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

</body>
</html>

<?php
$conn->close();
?>