<?php
include('config.php');

// Ambil ID pemesanan dari URL
$order_id = $_GET['order_id'];

// Mulai transaksi
$conn->begin_transaction();

try {
    // Hapus riwayat pemesanan yang terkait dengan order_id
    $sql_delete_history = "DELETE FROM order_history WHERE order_id = ?";
    $stmt_delete_history = $conn->prepare($sql_delete_history);
    $stmt_delete_history->bind_param("i", $order_id);
    $stmt_delete_history->execute();

    // Hapus pemesanan
    $sql_delete_order = "DELETE FROM orders WHERE order_id = ?";
    $stmt_delete_order = $conn->prepare($sql_delete_order);
    $stmt_delete_order->bind_param("i", $order_id);
    $stmt_delete_order->execute();

    // Commit transaksi jika penghapusan berhasil
    $conn->commit();
    echo "<p class='text-green-500'>Pemesanan dan riwayat terkait berhasil dihapus!</p>";
} catch (Exception $e) {
    // Rollback jika ada error
    $conn->rollback();
    echo "<p class='text-red-500'>Error: " . $e->getMessage() . "</p>";
}

$stmt_delete_history->close();
$stmt_delete_order->close();
$conn->close();
?>

<!-- Redirect kembali ke halaman riwayat pemesanan setelah 2 detik -->
<script>
    setTimeout(function() {
        window.location.href = 'history.php';
    }, 2000);
</script>
