<?php
include('config.php');

// Ambil ID pelanggan dari URL
$customer_id = $_GET['id'];

// Query untuk mengambil data pelanggan berdasarkan ID
$query = "SELECT * FROM customers WHERE customer_id = $customer_id";
$result = $conn->query($query);

// Pastikan data ditemukan
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "<p class='text-red-500'>Pelanggan tidak ditemukan!</p>";
    exit;
}

// Menangani form pengeditan pelanggan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Update data pelanggan di database
    $sql = "UPDATE customers SET name='$name', email='$email', phone='$phone', address='$address' WHERE customer_id = $customer_id";
    if ($conn->query($sql) === TRUE) {
        $success_message = "Pelanggan berhasil diperbarui!";
    } else {
        $error_message = "Error: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Sistem Laundry</title>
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
                    <a href="pelanggan.php" class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium transition-all">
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
                    <a href="logout.php" class="px-4 py-2 rounded-xl text-red-600 hover:bg-red-100 font-medium transition-all">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-10 relative">

        <h2 class="text-4xl font-bold text-white text-center drop-shadow-2xl mb-8">
            <i class="fas fa-user-edit text-blue-400 mr-3"></i>
            Edit Data Pelanggan
        </h2>

        <?php if (!empty($success_message)): ?>
        <div class="glass-effect p-4 mb-6 border-l-4 border-green-500 rounded-xl shadow-xl">
            <p class="text-green-700 font-semibold">
                <i class="fas fa-check-circle mr-2 text-green-600"></i><?php echo $success_message; ?>
            </p>
        </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
        <div class="glass-effect p-4 mb-6 border-l-4 border-red-500 rounded-xl shadow-xl">
            <p class="text-red-700 font-semibold">
                <i class="fas fa-exclamation-circle mr-2 text-red-600"></i><?php echo $error_message; ?>
            </p>
        </div>
        <?php endif; ?>

        <!-- FORM EDIT -->
        <div class="glass-effect rounded-2xl shadow-2xl p-8 border border-white/30 max-w-2xl mx-auto">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">
                <i class="fas fa-edit text-purple-600 mr-3"></i>
                Form Edit Pelanggan
            </h3>

            <form action="edit_pelanggan.php?id=<?php echo $customer_id; ?>" method="POST" class="space-y-6">

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user text-blue-600 mr-2"></i>Nama Lengkap
                    </label>
                    <input type="text" name="name" value="<?php echo $row['name']; ?>" required
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-envelope text-purple-600 mr-2"></i>Email
                    </label>
                    <input type="email" name="email" value="<?php echo $row['email']; ?>" required
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition-all outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-phone text-green-600 mr-2"></i>Nomor Telepon
                    </label>
                    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-map-marker-alt text-orange-600 mr-2"></i>Alamat
                    </label>
                    <textarea name="address" rows="3"
                        class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-orange-500 focus:ring-4 focus:ring-orange-200 transition-all outline-none"><?php echo $row['address']; ?></textarea>
                </div>

                <button type="submit"
                    class="w-full py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-xl shadow-xl hover:shadow-2xl hover:from-blue-700 hover:to-indigo-700 transform hover:scale-[1.02] transition-all">
                    <i class="fas fa-save mr-2"></i>Perbarui Pelanggan
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="glass-effect shadow-2xl mt-12 border-t border-white/20 relative">
        <div class="container mx-auto px-6 py-6 text-center">
            <p class="text-gray-700 font-medium">
                &copy; 2025 <span class="font-bold text-blue-600">LaundryKu</span>. All Rights Reserved.
            </p>
        </div>
    </footer>

</body>
</html>
