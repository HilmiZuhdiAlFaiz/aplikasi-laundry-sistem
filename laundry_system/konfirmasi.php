<?php
include('config.php');

// Ambil Order ID dari URL
$order_id = $_GET['order_id'];

// Update status menjadi 'Lunas'
$sql = "UPDATE orders SET status = 'Lunas' WHERE order_id = $order_id";
if ($conn->query($sql) === TRUE) {
    echo "<p class='text-green-500'>Pembayaran berhasil dikonfirmasi!</p>";
} else {
    echo "<p class='text-red-500'>Error: " . $conn->error . "</p>";
}

$conn->close();
?>

<!-- Redirect kembali ke Riwayat Pemesanan -->
<script>
    setTimeout(function() {
        window.location.href = 'history.php';
    }, 2000);
</script>
