<?php
include_once '../includes/header.php';
include_once '../includes/db.php';

$order_id = $_GET['order_id'];

$sql = "SELECT * FROM Pesanan WHERE id = '$order_id'";
$order_result = $conn->query($sql);
$order = $order_result->fetch_assoc();

$sql = "SELECT * FROM SubPesanan WHERE id = '" . $order['subpesanan_id'] . "'";
$items_result = $conn->query($sql);

?>

<div class="container">
    <h2>Invoice</h2>
    <div class="invoice">
        <p>ID Pesanan: <?php echo $order['id']; ?></p>
        <p>Tanggal: <?php echo $order['tgl_pesanan']; ?></p>
        <p>Total Harga: <?php echo $order['total_harga']; ?></p>
        <h3>Pesanan</h3>
        <ul>
            <?php while ($item = $items_result->fetch_assoc()) { ?>
            <li><?php echo $item['jumlah']; ?> x <?php echo $item['subtotal']; ?></li>
            <?php } ?>
        </ul>
    </div>
</div>

<?php
include_once '../includes/footer.php';
?>