<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username          = $_POST['username'];
    $email             = $_POST['email'];
    $password          = $_POST['password'];
    $confirm_password  = $_POST['confirm_password'];

    if ($password == $confirm_password) {
        $query  = "SELECT * FROM admin WHERE username = '$username'";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $error = "Username sudah terdaftar. Silakan pilih username lain.";
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $query = "INSERT INTO admin (username, password, email) 
                      VALUES ('$username', '$password_hash', '$email')";

            if ($conn->query($query)) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Gagal mendaftar. Coba lagi.";
            }
        }
    } else {
        $error = "Password dan konfirmasi password tidak cocok.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Animasi gelembung sabun */
        .bubble {
            position: absolute;
            bottom: -50px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            backdrop-filter: blur(4px);
            animation: floatUp linear infinite;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0.7;
            }
            100% {
                transform: translateY(-120vh) scale(1.4);
                opacity: 0;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-[#1a2340] flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Background gelembung -->
    <div class="absolute inset-0">
        <img src="gelembung.jpg"
             class="w-full h-full object-cover opacity-20 blur-[1px]"
             alt="">
    </div>

    <!-- Overlay (cerah) -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#0a0f1f]/40 via-[#0f1b33]/30 to-[#14254a]/40"></div>

    <!-- Animasi gelembung sabun -->
    <?php for ($i = 0; $i < 10; $i++): ?>
        <div class="bubble"
             style="
                left: <?= rand(0, 100) ?>%;
                width: <?= rand(20, 60) ?>px;
                height: <?= rand(20, 60) ?>px;
                animation-duration: <?= rand(6, 14) ?>s;
                animation-delay: <?= rand(0, 5) ?>s;
             ">
        </div>
    <?php endfor; ?>

    <!-- Kotak Form Regis -->
    <div class="relative z-10 w-full max-w-md bg-white/10 backdrop-blur-lg border border-white/20 shadow-lg rounded-xl p-6 text-white">
        <h2 class="text-2xl font-bold text-center mb-4">Registrasi Admin</h2>

        <!-- Pesan Eror -->
        <?php if (!empty($error)): ?>
            <div class="bg-red-500 text-white p-2 rounded mb-3 text-center">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <!-- Form registrasi -->
        <form action="" method="POST" class="space-y-4">

            <div>
                <label class="block mb-1">Username</label>
                <input 
                    type="text" 
                    name="username" 
                    required
                    class="w-full p-2 rounded bg-white/20 border border-white/30 focus:outline-none"
                    placeholder="Masukkan username"
                >
            </div>

            <div>
                <label class="block mb-1">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    required
                    class="w-full p-2 rounded bg-white/20 border border-white/30 focus:outline-none"
                    placeholder="Masukkan email"
                >
            </div>

            <div>
                <label class="block mb-1">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    required
                    class="w-full p-2 rounded bg-white/20 border border-white/30 focus:outline-none"
                    placeholder="Masukkan password"
                >
            </div>

            <div>
                <label class="block mb-1">Konfirmasi Password</label>
                <input 
                    type="password" 
                    name="confirm_password" 
                    required
                    class="w-full p-2 rounded bg-white/20 border border-white/30 focus:outline-none"
                    placeholder="Ulangi password"
                >
            </div>

            <!-- Tombol Submit -->
            <button 
                type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg transition"
            >
                Daftar
            </button>

            <!-- Link Halaman Login -->
            <p class="text-center mt-3">
                Sudah punya akun? 
                <a href="login.php" class="text-blue-300 underline">Login</a>
            </p>

        </form>
    </div>

</body>
</html>
