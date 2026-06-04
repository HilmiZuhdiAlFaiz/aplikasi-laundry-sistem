<?php
include('config.php');

$success_message = "";
$error_message = "";

// Menangani form pemesanan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $service_id = $_POST['service_id'];
    $weight = $_POST['weight'];
    $payment_method = $_POST['payment_method'];

    // Query untuk mengambil harga per KG
    $sql_service = "SELECT price_per_kg FROM services WHERE service_id = $service_id";
    $result_service = $conn->query($sql_service);
    $row_service = $result_service->fetch_assoc();
    $price_per_kg = $row_service['price_per_kg'];

    // Menghitung total harga
    $total_price = $price_per_kg * $weight;

    // Insert pemesanan baru ke dalam database
    $sql = "INSERT INTO orders (customer_id, service_id, total_price, payment_method, status) 
            VALUES ('$customer_id', '$service_id', '$total_price', '$payment_method', 'Diproses')";
    if ($conn->query($sql) === TRUE) {
        $success_message = "Pemesanan berhasil dibuat dengan total Rp " . number_format($total_price, 0, ',', '.');
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Query untuk menampilkan data pelanggan dan layanan
$query_customers = "SELECT * FROM customers";
$result_customers = $conn->query($query_customers);

$query_services = "SELECT * FROM services";
$result_services = $conn->query($query_services);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-laundry {
            background-image: url('https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-laundry min-h-screen">

    <!-- Overlay -->
    <div class="fixed inset-0 bg-gradient-to-br from-indigo-900/40 to-blue-900/40 pointer-events-none"></div>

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
                    <a href="pemesanan.php" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium transition-all hover:shadow-lg">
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
    <div class="container mx-auto px-6 py-8 relative">
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <h2 class="text-5xl font-bold text-white mb-2 drop-shadow-2xl">
                <i class="fas fa-shopping-cart text-indigo-400 mr-3"></i>
                Buat Pemesanan Baru
            </h2>
            <p class="text-xl text-white/90 drop-shadow-lg">Isi formulir pemesanan laundry</p>
        </div>

        <?php if($success_message): ?>
        <div class="mb-6 glass-effect border-l-4 border-green-500 p-4 rounded-xl shadow-2xl animate-pulse">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-3xl mr-3"></i>
                <div>
                    <p class="text-green-700 font-bold text-lg"><?php echo $success_message; ?></p>
                    <p class="text-green-600 text-sm mt-1">Status: Menunggu Proses</p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if($error_message): ?>
        <div class="mb-6 glass-effect border-l-4 border-red-500 p-4 rounded-xl shadow-2xl">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 text-2xl mr-3"></i>
                <p class="text-red-700 font-medium"><?php echo $error_message; ?></p>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Card -->
            <div class="lg:col-span-2 glass-effect rounded-2xl shadow-2xl p-8 border border-white/30">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <i class="fas fa-file-alt text-blue-600 mr-3"></i>
                    Form Pemesanan
                </h3>
                
                <form action="pemesanan.php" method="POST" class="space-y-6">
                    
                    <!-- Pilih Pelanggan -->
                    <div>
                        <label for="customer_id" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-user text-blue-600 mr-2"></i>Pilih Pelanggan
                        </label>
                        <select id="customer_id" name="customer_id" required
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all outline-none bg-white">
                            <option value="">- Pilih Pelanggan -</option>
                            <?php while ($row = $result_customers->fetch_assoc()): ?>
                                <option value="<?php echo $row['customer_id']; ?>">
                                    <?php echo $row['name']; ?> (<?php echo $row['email']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Pilih Layanan -->
                    <div>
                        <label for="service_id" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-tshirt text-purple-600 mr-2"></i>Pilih Layanan
                        </label>
                        <select id="service_id" name="service_id" required
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition-all outline-none bg-white">
                            <option value="">- Pilih Layanan -</option>
                            <?php while ($row = $result_services->fetch_assoc()): ?>
                                <option value="<?php echo $row['service_id']; ?>" data-price="<?php echo $row['price_per_kg']; ?>">
                                    <?php echo $row['service_name']; ?> - Rp <?php echo number_format($row['price_per_kg'], 0, ',', '.'); ?>/kg
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Berat Barang -->
                    <div>
                        <label for="weight" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-weight text-green-600 mr-2"></i>Berat Barang (KG)
                        </label>
                        <input type="number" id="weight" name="weight" min="1" step="0.5" required
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all outline-none bg-white"
                            placeholder="">
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label for="payment_method" class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-credit-card text-orange-600 mr-2"></i>Metode Pembayaran
                        </label>
                        <select id="payment_method" name="payment_method" required
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-200 transition-all outline-none bg-white">
                            <option value="">- Pilih Metode Pembayaran -</option>
                            <option value="Cash">💵 Cash / Tunai</option>
                            <option value="Transfer Bank">🏦 Transfer Bank (BCA, Mandiri)</option>
                        </select>
                    </div>

                    <!-- Estimasi Harga -->
                    <div id="price-estimate" class="hidden bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-300 p-4 rounded-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700 font-semibold">Estimasi Total:</span>
                            <span id="total-price" class="text-3xl font-bold text-green-600">Rp 0</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4 pt-4">
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white py-4 rounded-xl font-bold text-lg shadow-2xl hover:shadow-3xl transform hover:scale-[1.02] transition-all duration-300">
                            <i class="fas fa-check-circle mr-2"></i>Buat Pemesanan
                        </button>
                        <a href="history.php"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-4 rounded-xl font-bold text-lg shadow-md hover:shadow-lg text-center transition-all">
                            <i class="fas fa-history mr-2"></i>Lihat Riwayat
                        </a>
                    </div>
                </form>
            </div>

            <!-- Info Sidebar -->
            <div class="space-y-6">
                <!-- Panduan -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 border border-white/30">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-info-circle text-3xl text-blue-600 mr-3"></i>
                        <h3 class="text-xl font-bold text-gray-800">Panduan Pemesanan</h3>
                    </div>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Pilih pelanggan yang akan memesan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Tentukan jenis layanan laundry</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Input berat pakaian dalam kilogram</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mr-2 mt-1"></i>
                            <span>Pilih metode pembayaran</span>
                        </li>
                    </ul>
                </div>

                <!-- Payment Methods -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 border border-white/30">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-wallet text-3xl text-green-600 mr-3"></i>
                        <h3 class="text-xl font-bold text-gray-800">Metode Pembayaran</h3>
                    </div>
                    <div class="space-y-2 text-sm text-gray-700">
                        <p class="font-semibold">✓ Tunai (Cash)</p>
                        <p class="font-semibold">✓ Transfer Bank ( BCA = 8615488719 Mandiri = 1480021712677 )
                        </p>
                    </div>
                </div>

                <!-- Status Info -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 border border-white/30">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-clock text-3xl text-orange-600 mr-3"></i>
                        <h3 class="text-xl font-bold text-gray-800">Status Pesanan</h3>
                    </div>
                    <div class="space-y-2 text-sm text-gray-700">
                        <p><span class="font-bold text-orange-600">Diproses:</span> Pesanan baru dibuat</p>
                        <p><span class="font-bold text-green-600">Lunas:</span> Pembayaran dikonfirmasi</p>
                        <p><span class="font-bold text-red-600">Dibatalkan:</span> Pesanan dibatalkan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="glass-effect shadow-2xl mt-12 border-t border-white/20 relative">
        <div class="container mx-auto px-6 py-6">
            <div class="text-center">
                <p class="text-gray-700 font-medium">
                    &copy; 2025 <span class="font-bold text-blue-600">LaundryKu</span>. All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Calculate price estimate
        const serviceSelect = document.getElementById('service_id');
        const weightInput = document.getElementById('weight');
        const priceEstimate = document.getElementById('price-estimate');
        const totalPrice = document.getElementById('total-price');

        function calculatePrice() {
            const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
            const pricePerKg = selectedOption.getAttribute('data-price');
            const weight = parseFloat(weightInput.value) || 0;

            if (pricePerKg && weight > 0) {
                const total = pricePerKg * weight;
                totalPrice.textContent = 'Rp ' + total.toLocaleString('id-ID');
                priceEstimate.classList.remove('hidden');
            } else {
                priceEstimate.classList.add('hidden');
            }
        }

        serviceSelect.addEventListener('change', calculatePrice);
        weightInput.addEventListener('input', calculatePrice);
    </script>
</body>
</html>