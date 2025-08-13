<?php
include_once '../includes/db.php';

if ($_POST['pesanan_id']) {
    $pesanan_id = $_POST['pesanan_id'];

    // Get pesanan details
    $stmt = $conn->prepare("SELECT p.total_harga, pe.nama as pelanggan_nama FROM Pesanan p JOIN Pelanggan pe ON p.pelanggan_id = pe.id WHERE p.id = ?");
    $stmt->bind_param("i", $pesanan_id);
    $stmt->execute();
    $stmt->bind_result($total_harga, $pelanggan_nama);
    $stmt->fetch();
    $stmt->close();

    // Get sub pesanan details
    $stmt = $conn->prepare("SELECT m.nama, sp.jumlah, sp.subtotal FROM SubPesanan sp JOIN Menu m ON sp.menu_id = m.id WHERE sp.pesanan_id = ?");
    $stmt->bind_param("i", $pesanan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order_items = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Payment</h2>
        <h4>Nama Pelanggan: <?php echo $pelanggan_nama; ?></h4>
        <ul class="list-group mb-3">
            <?php foreach ($order_items as $item) : ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?php echo $item['nama']; ?>
                    <span><?php echo $item['jumlah']; ?> x <?php echo $item['subtotal'] / $item['jumlah']; ?> =
                        <?php echo $item['subtotal']; ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="d-flex justify-content-between align-items-center">
            <h4>Total Harga: <?php echo $total_harga; ?></h4>
            <button id="confirm-payment" class="btn btn-success">Konfirmasi Pembayaran</button>
        </div>
    </div>

    <form id="payment-form" method="post" action="process_payment.php" style="display: none;">
        <input type="hidden" name="pesanan_id" value="<?php echo $pesanan_id; ?>">
        <input type="hidden" name="total_uang" value="<?php echo $total_harga; ?>">
        <input type="hidden" name="metode" value="Tunai">
    </form>

    <script>
        document.getElementById('confirm-payment').addEventListener('click', function() {
            document.getElementById('payment-form').submit();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>