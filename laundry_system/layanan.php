<?php
include('config.php');

$success_message = "";
$error_message = "";

// Menangani form pengisian layanan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_name = $_POST['service_name'];
    $price_per_kg = $_POST['price_per_kg'];

    $sql = "INSERT INTO services (service_name, price_per_kg) VALUES ('$service_name', '$price_per_kg')";
    if ($conn->query($sql) === TRUE) {
        $success_message = "Layanan baru berhasil ditambahkan!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Query untuk menampilkan data layanan
$query = "SELECT * FROM services";
$result = $conn->query($query);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-laundry {
            background-image: url('https://images.unsplash.com/photo-1545173168-9f1947eebb7f?w=1920&q=80');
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
    <div class="fixed inset-0 bg-gradient-to-br from-purple-900/40 to-pink-900/40 pointer-events-none"></div>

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

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-8 relative">
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <h2 class="text-5xl font-bold text-white mb-2 drop-shadow-2xl">
                <i class="fas fa-tshirt text-purple-400 mr-3"></i>
                Manajemen Layanan
            </h2>
            <p class="text-xl text-white/90 drop-shadow-lg">Atur paket layanan laundry</p>
        </div>

        <?php if($success_message): ?>
        <div class="mb-6 glass-effect border-l-4 border-green-500 p-4 rounded-xl shadow-2xl">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-2xl mr-3"></i>
                <p class="text-green-700 font-medium"><?php echo $success_message; ?></p>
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

        <!-- Form Tambah Layanan -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8 mb-8 border border-white/30">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-plus-circle text-purple-600 mr-3"></i>
                Tambah Layanan 
            </h3>
            <form action="layanan.php" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-tag text-purple-600 mr-2"></i>Nama Layanan
                        </label>
                        <input type="text" name="service_name" required
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition-all outline-none"
                            placeholder="">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-dollar-sign text-green-600 mr-2"></i>Harga per KG (Rp)
                        </label>
                        <input type="number" name="price_per_kg" required min="0" step="500"
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all outline-none"
                            placeholder="">
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white py-4 rounded-xl font-bold text-lg shadow-2xl hover:shadow-3xl transform hover:scale-[1.02] transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Layanan
                </button>
            </form>
        </div>

        <!-- Daftar Layanan -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8 border border-white/30">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-list text-blue-600 mr-3"></i>
                Daftar Layanan
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($row = $result->fetch_assoc()): ?>
                <div class="bg-white rounded-xl shadow-lg p-6 border-2 border-gray-200 hover:border-purple-500 transition-all transform hover:scale-105">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-tshirt text-white text-2xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-3 py-1 rounded-full">
                            ID: <?php echo $row['service_id']; ?>
                        </span>
                    </div>
                    
                    <h4 class="text-xl font-bold text-gray-800 mb-2">
                        <?php echo $row['service_name']; ?>
                    </h4>
                    
                    <div class="flex items-center mb-4">
                        <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>
                        <p class="text-2xl font-bold text-green-600">
                            Rp <?php echo number_format($row['price_per_kg'], 0, ',', '.'); ?>
                        </p>
                        <span class="text-gray-600 ml-2">/ kg</span>
                    </div>
                    
                    <a href="edit_layanan.php?id=<?php echo $row['service_id']; ?>" 
                       class="block w-full text-center bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white px-4 py-3 rounded-lg font-bold transition-all transform hover:scale-105 shadow-md">
                        <i class="fas fa-edit mr-2"></i>Edit Layanan
                    </a>
                </div>
                <?php endwhile; ?>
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
</body>
</html>