<?php

include_once '../../includes/db.php';

if (isset($_GET['pesanan_id']) && isset($_GET['kasir_id'])) {
    $pesanan_id = $_GET['pesanan_id'];
    $kasir_id = $_GET['kasir_id'];
    if (isset($_GET['total_uang'])) {
        $total_bayar = $_GET['total_uang'];
    }

    $getKasir = "SELECT * from kasir WHERE id = $kasir_id";
    $kasir = $conn->query($getKasir)->fetch_assoc();

    $getPembayaran =  "SELECT * FROM pembayaran WHERE pesanan_id = $pesanan_id";
    $pembayaran = $conn->query($getPembayaran)->fetch_assoc();

    $getSubPesanan =  $conn->prepare("SELECT m.nama, sp.jumlah, sp.subtotal FROM subpesanan sp JOIN menu m ON sp.menu_id = m.id WHERE sp.pesanan_id = ?");
    $getSubPesanan->bind_param("i", $pesanan_id);
    $getSubPesanan->execute();
    $result = $getSubPesanan->get_result();
    $order_item = $result->fetch_all(MYSQLI_ASSOC);
    $getSubPesanan->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur Belanja</title>
    <style>
    body {
        display: grid;
        place-items: center;
        font-family: 'Open Sans', sans-serif;
    }

    .faktur {
        width: 300px;
    }

    .faktur-head {
        text-align: center;
        line-height: 0.5;
    }

    .faktur-head h1 {
        font-size: 24px;
    }

    .faktur-head h3 {
        font-size: 20px;
        font-weight: 500;
    }

    .faktur-body {
        padding: 0 5px;
    }

    .faktur-body .faktur-body-content {
        line-height: 0.7;
        padding: 5px 0;
    }

    .faktur-body .faktur-body-content .content-price {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-left: 5px;
        margin-top: 10px;
        font-size: 15px;
        font-weight: 500;
    }

    .faktur-footer div {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px;
        font-size: 15px;
        font-weight: 500;
    }

    .faktur-footer h3 {
        margin-top: 1rem;
        text-align: center;
        font-weight: 600;
    }
    </style>
</head>

<body>
    <div class="faktur">
        <div class="faktur-head">
            <h1>Website Kasir</h1>
            <h3>Jl. Jendral Sudirman No. 1</h3>
            <h3>Telp. 08123456</h3>
            <h3>Sabtu, 12 Maret 2023</h3>
        </div>
        <hr>
        <div class="faktur-body">
            <?php foreach ($order_item as $item) { ?>
            <div class="faktur-body-content">
                <p><?= $item['nama'] ?></p>
                <div class="content-price">
                    <div style="display: flex; width: 40%; justify-content: space-between;">
                        <span><?= number_format($item['subtotal'] / $item['jumlah'], 0, ",", ".") ?></span>
                        <span>x<?= $item['jumlah']; ?></span>
                    </div>
                    <span><?= number_format($item['subtotal'], 0, ",", "."); ?></span>
                </div>
            </div>
            <?php } ?>
        </div>
        <hr>
        <div class="faktur-footer">
            <div>
                <span>Kasir</span>
                <span><?= $kasir['nama'] ?></span>
            </div>
            <div>
                <span>Total Belanja</span>
                <span>Rp. <?= number_format($pembayaran['total_harga'], 0, ",", "."); ?></span>
            </div>
            <?php if (isset($_GET['total_uang'])) { ?>
            <div>
                <span>Total Bayar</span>
                <span>Rp. <?= number_format($total_bayar, 0, ",", "."); ?></span>
            </div>
            <div>
                <span>Uang Kembali</span>
                <span>Rp. <?= number_format($total_bayar - $pembayaran['total_harga'], 0, ",", "."); ?></span>
            </div>
            <?php } else { ?>
            <div>
                <span>Total Bayar</span>
                <span>Belum Bayar</span>
            </div>
            <?php } ?>
            <h3>Terima Kasih</h3>
        </div>
    </div>
    <script>
    window.onload = function() {
        window.print();
        setTimeout(function() {
            window.location.href = '../dashboard.php?success=true';
        }, 1000);
    }
    </script>
</body>

</html>