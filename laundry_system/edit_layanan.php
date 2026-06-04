<?php
include('config.php');

// Ambil ID layanan dari URL
$service_id = $_GET['id'];
$update_message = "";
$error_update_message = "";

// Query untuk mengambil data layanan berdasarkan ID
$query = "SELECT * FROM services WHERE service_id = " . $service_id;
$result = $conn->query($query);

// Pastikan data ditemukan sebelum pemrosesan form POST
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Simpan data awal untuk ditampilkan di form
    $service_name_initial = $row['service_name'];
    $price_per_kg_initial = $row['price_per_kg'];
} else {
    // Jika layanan tidak ditemukan, tampilkan pesan dan hentikan eksekusi
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Error</title><script src='https://cdn.tailwindcss.com'></script></head><body class='bg-gray-50 flex items-center justify-center min-h-screen'><div class='p-6 bg-white rounded-lg shadow-xl'><p class='text-red-600 font-bold text-lg'>Layanan tidak ditemukan!</p><a href='layanan.php' class='mt-4 inline-block text-blue-500 hover:text-blue-700'>Kembali ke Daftar Layanan</a></div></body></html>";
    exit;
}

// Menangani form pengeditan layanan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data POST
    $service_name = $_POST['service_name'];
    $price_per_kg = $_POST['price_per_kg'];

    // Update data layanan di database
    $sql = "UPDATE services SET service_name='$service_name', price_per_kg='$price_per_kg' WHERE service_id = $service_id";
    if ($conn->query($sql) === TRUE) {
        $update_message = "Layanan berhasil diperbarui!";
        
        // Perbarui variabel $row agar form menampilkan data terbaru
        $service_name_initial = $service_name;
        $price_per_kg_initial = $price_per_kg;

    } else {
        $error_update_message = "Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan - LaundryKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-laundry {
            /* Menggunakan gambar latar belakang yang sama dengan layanan.php */
            background-image: url('https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .glass-effect {
            /* Efek glassmorphism yang sama dengan layanan.php */
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="bg-laundry min-h-screen">

    <div class="fixed inset-0 bg-gradient-to-br from-purple-900/40 to-pink-900/40 pointer-events-none"></div>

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
                    <a href="layanan.php" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium transition-all hover:shadow-lg">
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
    <div class="container mx-auto px-6 py-8 relative">
        
        <div class="mb-8 text-center">
            <h2 class="text-5xl font-bold text-white mb-2 drop-shadow-2xl">
                <i class="fas fa-edit text-yellow-400 mr-3"></i>
                Edit Layanan(ID: <?php echo $service_id; ?>)
            </h2>
        </div>

        <?php if($update_message): ?>
        <div class="mb-6 glass-effect border-l-4 border-green-500 p-4 rounded-xl shadow-2xl">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-2xl mr-3"></i>
                <p class="text-green-700 font-medium"><?php echo $update_message; ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if($error_update_message): ?>
        <div class="mb-6 glass-effect border-l-4 border-red-500 p-4 rounded-xl shadow-2xl">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 text-2xl mr-3"></i>
                <p class="text-red-700 font-medium"><?php echo $error_update_message; ?></p>
            </div>
        </div>
        <?php endif; ?>

        <div class="glass-effect rounded-2xl shadow-2xl p-8 mb-8 border border-white/30 max-w-2xl mx-auto">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-pen-fancy text-orange-600 mr-3"></i>
                Form Edit Layanan
            </h3>
            <form action="edit_layanan.php?id=<?php echo $service_id; ?>" method="POST" class="space-y-6">
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-tag text-purple-600 mr-2"></i>Nama Layanan
                    </label>
                    <input type="text" name="service_name" value="<?php echo htmlspecialchars($service_name_initial); ?>" placeholder="Nama Layanan" required
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition-all outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-dollar-sign text-green-600 mr-2"></i>Harga per KG (Rp)
                    </label>
                    <input type="number" name="price_per_kg" value="<?php echo htmlspecialchars($price_per_kg_initial); ?>" placeholder="Harga per KG" required min="0" step="500"
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all outline-none">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white py-4 rounded-xl font-bold text-lg shadow-2xl hover:shadow-3xl transform hover:scale-[1.02] transition-all duration-300">
                    <i class="fas fa-sync-alt mr-2"></i>Perbarui Layanan
                </button>
                
                <a href="layanan.php" class="block w-full text-center text-gray-600 hover:text-blue-600 font-medium py-2 transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Layanan
                </a>
            </form>
        </div>

    </div>
    <footer class="glass-effect shadow-2xl mt-12 border-t border-white/20 relative">
        <div class="container mx-auto px-6 py-6">
            <div class="text-center">
                <p class="text-gray-700 font-medium">
                    &copy; 2025 <span class="font-bold text-blue-600">LaundryKu</span>. All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>




