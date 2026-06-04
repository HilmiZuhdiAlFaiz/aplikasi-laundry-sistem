<?php
include('config.php');

// Ambil Order ID dari URL
$order_id = $_GET['order_id'];

// Update status menjadi 'Dibatalkan'
$sql = "UPDATE orders SET status = 'Dibatalkan' WHERE order_id = $order_id";
if ($conn->query($sql) === TRUE) {
    echo "<p class='text-red-500'>Pemesanan berhasil dibatalkan!</p>";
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
