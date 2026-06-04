<?php
require "config.php";

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $new_password = $_POST['new_password'];

    if (empty($username) || empty($new_password)) {
        $error = "Semua field harus diisi!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $hashed = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE admin SET password=? WHERE username=?");
            $update->bind_param("ss", $hashed, $username);

            if ($update->execute()) {
                header("Location: login.php?reset=success");
                exit();
            } else {
                $error = "Gagal memperbarui password!";
            }

        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-blue-100">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">

        <h2 class="text-3xl font-bold text-center text-blue-600 mb-6">
            Reset Password
        </h2>

        <?php if ($error): ?>
            <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-5">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Username</label>
                <input type="text" name="username" required
                    class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-blue-300"
                    placeholder="Masukkan username">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Password Baru</label>
                <input type="password" name="new_password" required
                    class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-blue-300"
                    placeholder="Masukkan password baru">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition">
                Reset Password
            </button>
        </form>

        <div class="text-center mt-5">
            <a href="login.php" class="text-blue-600 hover:underline">
                Kembali ke Login
            </a>
        </div>

    </div>

</body>
</html>
