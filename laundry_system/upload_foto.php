<?php
include('config.php');

$success = false;
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $target_dir = "uploads/";
    
    // Buat folder uploads jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . basename($_FILES["foto"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $check = getimagesize($_FILES["foto"]["tmp_name"]);
    if ($check !== false) {
        if (file_exists($target_file)) {
            $error_msg = "Maaf, file sudah ada.";
        } elseif ($_FILES["foto"]["size"] > 5000000) {
            $error_msg = "Maaf, ukuran file terlalu besar (maks 5MB).";
        } elseif ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $error_msg = "Maaf, hanya file JPG, JPEG, PNG & GIF yang diperbolehkan.";
        } else {
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                $foto_path = $target_file;
                $sql = "INSERT INTO damaged_items (foto_path) VALUES ('$foto_path')";
                if ($conn->query($sql) === TRUE) {
                    $success = true;
                } else {
                    $error_msg = "Terjadi kesalahan saat menyimpan data: " . $conn->error;
                }
            } else {
                $error_msg = "Maaf, terjadi kesalahan saat mengupload file.";
            }
        }
    } else {
        $error_msg = "File yang diupload bukan gambar.";
    }
} else {
    $error_msg = "Tidak ada file yang diupload atau terjadi kesalahan.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto - Sistem Kasir Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes upload {
            0% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        .upload-animation {
            animation: upload 1s ease-in-out 0.3s;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center fade-in">
        <?php if ($success): ?>
            <!-- Upload Icon -->
            <div class="mb-6">
                <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center upload-animation">
                    <i class="fas fa-cloud-upload-alt text-green-600 text-4xl"></i>
                </div>
            </div>
            
            <!-- Success Message -->
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Upload Berhasil!</h2>
            <p class="text-gray-600 mb-6">Foto baju bersih berhasil diupload ke sistem.</p>
            
            <!-- Success Icon -->
            <div class="mb-6">
                <i class="fas fa-check-circle text-green-500 text-6xl"></i>
            </div>
            
            <!-- File Info -->
            <div class="bg-green-50 rounded-lg p-4 mb-6">
                <p class="text-sm text-green-800 flex items-center justify-center">
                    <i class="fas fa-image mr-2"></i>
                    File tersimpan di galeri baju bersih
                </p>
            </div>
        <?php else: ?>
            <!-- Error Icon -->
            <div class="mb-6">
                <div class="mx-auto w-20 h-20 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-4xl"></i>
                </div>
            </div>
            
            <!-- Error Message -->
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Upload Gagal!</h2>
            <p class="text-gray-600 mb-6"><?php echo $error_msg; ?></p>
            
            <!-- Error Details -->
            <div class="bg-red-50 rounded-lg p-4 mb-6">
                <p class="text-sm text-red-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    Pastikan file yang diupload adalah gambar (JPG, PNG, GIF) dan ukurannya tidak lebih dari 5MB.
                </p>
            </div>
        <?php endif; ?>
        
        <!-- Redirect Info -->
        <div class="bg-blue-50 rounded-lg p-4 mb-6">
            <p class="text-sm text-blue-800">
                <i class="fas fa-redo mr-1"></i>
                Anda akan diarahkan kembali dalam <span id="countdown">2</span> detik...
            </p>
        </div>
        
        <!-- Manual Redirect Button -->
        <a 
            href="history.php" 
            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:shadow-xl transition font-semibold"
        >
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Riwayat
        </a>
    </div>

    <script>
        let seconds = 2;
        const countdownElement = document.getElementById('countdown');
        
        const interval = setInterval(() => {
            seconds--;
            countdownElement.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(interval);
                window.location.href = 'history.php';
            }
        }, 1000);
    </script>

</body>
</html>
