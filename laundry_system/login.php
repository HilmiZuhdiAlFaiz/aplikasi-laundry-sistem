<?php
session_start();
require "config.php";

$error_message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $data = $stmt->get_result()->fetch_assoc();

    if ($data) {
        if (password_verify($password, $data['password'])) {
            $_SESSION['admin_id'] = $data['admin_id'];
            $_SESSION['username'] = $data['username'];
            header("Location: index.php");
            exit;
        } else {
            $error_message = "Password salah!";
        }
    } else {
        $error_message = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-laundry {
            background-image: url('https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-laundry min-h-screen flex items-center justify-center p-4">
    
    <!-- Overlay -->
    <div class="fixed inset-0 bg-gradient-to-br from-blue-900/60 to-indigo-900/60"></div>
    
    <div class="w-full max-w-md relative z-10">
        <!-- Logo Section -->
        <div class="text-center mb-8 float-animation">
            <div class="inline-block glass-effect p-6 rounded-3xl shadow-2xl mb-4 border-4 border-white/30">
                <i class="fas fa-soap text-6xl bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent"></i>
            </div>
            <h1 class="text-5xl font-bold text-white mb-2 drop-shadow-2xl">LaundryKu</h1>
        </div>

        <!-- Login Card -->
        <div class="glass-effect shadow-2xl rounded-3xl p-8 transform hover:scale-[1.02] transition-all duration-300 border-2 border-white/30">
            
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent mb-2">
                    Selamat Datang Kembali
                </h2>
                <p class="text-gray-600">Silakan login untuk melanjutkan</p>
            </div>

            <?php if($error_message): ?>
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-xl shadow-md">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 text-2xl mr-3"></i>
                    <p class="text-red-700 font-medium"><?php echo $error_message; ?></p>
                </div>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">

                <div class="relative">
                    <label class="block text-gray-700 font-bold mb-2 ml-1">
                        <i class="fas fa-user mr-2 text-blue-600"></i>Username
                    </label>
                    <div class="relative">
                        <input type="text" name="username" required
                            class="w-full px-4 py-4 pl-12 rounded-xl border-2 border-gray-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all outline-none bg-white"
                            placeholder="Masukkan username">
                        <i class="fas fa-user absolute left-4 top-5 text-gray-400"></i>
                    </div>
                </div>

                <div class="relative">
                    <label class="block text-gray-700 font-bold mb-2 ml-1">
                        <i class="fas fa-lock mr-2 text-indigo-600"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password" required
                            class="w-full px-4 py-4 pl-12 rounded-xl border-2 border-gray-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all outline-none bg-white"
                            placeholder="Masukkan password">
                        <i class="fas fa-lock absolute left-4 top-5 text-gray-400"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 font-medium">Ingat saya</span>
                    </label>
                    <a href="reset_password.php" class="text-sm text-blue-600 hover:text-blue-700 font-bold hover:underline">
                        Lupa password?
                    </a>
                </div>

                <button name="login" type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white py-4 rounded-xl font-bold text-lg shadow-2xl hover:shadow-3xl transform hover:scale-[1.02] transition-all duration-300">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang
                </button>

                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t-2 border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-600 font-medium">Belum punya akun?</span>
                    </div>
                </div>

                <a href="register.php"
                    class="block text-center bg-gradient-to-r from-gray-100 to-gray-200 hover:from-gray-200 hover:to-gray-300 text-gray-800 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-[1.02]">
                    <i class="fas fa-user-plus mr-2"></i>Buat Akun Baru
                </a>

            </form>
        </div>

        <!-- Footer -->
        <p class="text-center text-white mt-8 text-sm drop-shadow-lg">
            &copy; 2025 <span class="font-bold">LaundryKu</span>. All Rights Reserved.
        </p>
    </div>

</body>
</html>