<?php
include('config.php');

$success_message = "";
$error_message = "";

// Menangani form pengisian pelanggan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO customers (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";
    if ($conn->query($sql) === TRUE) {
        $success_message = "Pelanggan baru berhasil ditambahkan!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

// Query untuk menampilkan data pelanggan
$query = "SELECT * FROM customers";
$result = $conn->query($query);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelanggan - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-laundry {
            background-image: url('https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?w=1920&q=80');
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
                    </div>
                </div>
                
                <div class="hidden md:flex items-center space-x-2">
                    <a href="index.php" class="px-4 py-2 rounded-xl text-gray-700 hover:bg-white/50 font-medium transition-all">
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                    <a href="pelanggan.php" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium transition-all hover:shadow-lg">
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
    <div class="container mx-auto px-6 py-8 relative">
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <h2 class="text-5xl font-bold text-white mb-2 drop-shadow-2xl">
                <i class="fas fa-users text-blue-400 mr-3"></i>
                Manajemen Pelanggan
            </h2>
            <p class="text-xl text-white/90 drop-shadow-lg">Kelola data pelanggan</p>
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

        <!-- Form Tambah Pelanggan -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8 mb-8 border border-white/30">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-user-plus text-blue-600 mr-3"></i>
                Tambah Pelanggan Baru
            </h3>
            <form action="pelanggan.php" method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-user text-blue-600 mr-2"></i>Nama Lengkap
                        </label>
                        <input type="text" name="name" required
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all outline-none"
                            placeholder="">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope text-purple-600 mr-2"></i>Email
                        </label>
                        <input type="email" name="email" required
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition-all outline-none"
                            placeholder="">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-phone text-green-600 mr-2"></i>Nomor Telepon
                        </label>
                        <input type="text" name="phone"
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all outline-none"
                            placeholder="">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-map-marker-alt text-orange-600 mr-2"></i>Alamat
                        </label>
                        <textarea name="address" rows="1"
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-200 transition-all outline-none"
                            placeholder=""></textarea>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white py-4 rounded-xl font-bold text-lg shadow-2xl hover:shadow-3xl transform hover:scale-[1.02] transition-all duration-300">
                    <i class="fas fa-save mr-2"></i>Simpan Pelanggan
                </button>
            </form>
        </div>

        <!-- Tabel Data Pelanggan -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8 border border-white/30">
            <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-list text-purple-600 mr-3"></i>
                Daftar Pelanggan
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                            <th class="px-6 py-4 text-left rounded-tl-xl">ID</th>
                            <th class="px-6 py-4 text-left">Nama</th>
                            <th class="px-6 py-4 text-left">Email</th>
                            <th class="px-6 py-4 text-left">Telepon</th>
                            <th class="px-6 py-4 text-left">Alamat</th>
                            <th class="px-6 py-4 text-center rounded-tr-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/50">
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="border-b border-gray-200 hover:bg-white/80 transition-colors">
                            <td class="px-6 py-4 font-semibold text-gray-800"><?php echo $row['customer_id']; ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <span class="font-medium text-gray-800"><?php echo $row['name']; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-700"><?php echo $row['email']; ?></td>
                            <td class="px-6 py-4 text-gray-700"><?php echo $row['phone']; ?></td>
                            <td class="px-6 py-4 text-gray-700"><?php echo $row['address']; ?></td>
                            <td class="px-6 py-4 text-center">
                                <a href="edit_pelanggan.php?id=<?php echo $row['customer_id']; ?>" 
                                   class="inline-block bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white px-4 py-2 rounded-lg font-medium transition-all transform hover:scale-105">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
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