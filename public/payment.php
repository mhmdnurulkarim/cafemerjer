<?php
include_once '../includes/db.php';
include_once '../includes/header.php';

if (isset($_GET['pesanan_id']) && isset($_GET['pelanggan_nama'])) {
    $pesanan_id = $_GET['pesanan_id'];
    $pelanggan_nama = $_GET['pelanggan_nama'];

    // Get pesanan details
    $stmt = $conn->prepare("SELECT p.total_harga FROM Pesanan p WHERE p.id = ?");
    $stmt->bind_param("i", $pesanan_id);
    $stmt->execute();
    $stmt->bind_result($total_harga);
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
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container my-5">
        <h2>Pembayaran</h2>
        <h4>Nama Pelanggan: <?php echo htmlspecialchars($pelanggan_nama); ?></h4>
        <ol class="list-group-numbered mb-3">
            <?php foreach ($order_items as $item) : ?>
                <li class="list-group-item d-flex align-items-center py-1 fw-semibold">
                    <div class="bg-body-tertiary w-100 d-flex ms-4 px-3 py-2 rounded-1">
                        <span class="justify-content-start">
                            <?php echo htmlspecialchars($item['nama']); ?>
                        </span>
                        <span class="ms-auto"><?php echo $item['jumlah']; ?> x <?php echo number_format($item['subtotal'] / $item['jumlah'], 0, ",", ".") ?> =
                            <?php echo number_format($item['subtotal'], 0, ",", "."); ?></span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
        <h3 class="border-bottom border-2 border-body-tertiary mb-4">Total : Rp. <?php echo number_format($total_harga, 0, ",", "."); ?></h3>
        <div class="d-flex justify-content-between">
            <form action="" method="post">
                <input type="hidden" name="pesanan_id" value="<?php echo $pesanan_id; ?>">
                <input type="hidden" name="pelanggan_nama" value="<?php echo $pelanggan_nama; ?>">
                <button id="update-payment" type="submit" class="btn btn-danger" name="cancel-payment">Hapus Pesanan</button>
            </form>
            <div class="d-flex gap-2">
                <form id="payment-form" method="post" action="">
                    <input type="hidden" name="pesanan_id" value="<?php echo $pesanan_id; ?>">
                    <input type="hidden" name="total_uang" value="<?php echo $total_harga; ?>">
                    <input type="hidden" name="pelanggan_nama" value="<?php echo $pelanggan_nama; ?>">
                    <button id="pending-payment" name="pending-payment" type="submit" class="btn btn-warning">Bayar Nanti</button>
                </form>
                <form id="payment-form" method="post" action="">
                    <input type="hidden" name="pesanan_id" value="<?php echo $pesanan_id; ?>">
                    <input type="hidden" name="total_uang" value="<?php echo $total_harga; ?>">
                    <input type="hidden" name="pelanggan_nama" value="<?php echo $pelanggan_nama; ?>">
                    <button id="confirm-payment" name="confirm-payment" type="submit" class="btn btn-primary">Bayar Sekarang</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>

<?php

if (isset($_POST['confirm-payment'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $total_harga = $_POST['total_uang'];
    $pelanggan_nama = $_POST['pelanggan_nama'];
    $date = date('Y-m-d');

    $sql = "INSERT INTO pembayaran (pesanan_id, total_harga, total_uang, metode, tgl_pembayaran, status) VALUES (?, ?, ?, 'Tunai', ?, 'Berhasil')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $pesanan_id, $total_harga, $total_harga, $date);
    $stmt->execute();
    $stmt->close();

    echo '<script>
    Swal.fire({
        title: "Pemesanan Berhasil!",
        text: "Terima kasih telah memesan.",
        icon: "success",
        confirmButtonText: "OK"
    }).then(function() {
        window.location.href = "../index.php";
    });
</script>';
    exit;
}

if (isset($_POST['pending-payment'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $total_harga = $_POST['total_uang'];
    $pelanggan_nama = $_POST['pelanggan_nama'];

    $sql = "INSERT INTO pembayaran (pesanan_id, total_harga, total_uang, metode, tgl_pembayaran, status) VALUES (?, ?, NULL, NULL, NULL, 'Pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $pesanan_id, $total_harga);
    $stmt->execute();
    $stmt->close();

    echo '<script>
        Swal.fire({
            title: "Pemesanan Berhasil!",
            text: "Terima kasih telah memesan.",
            icon: "success",
            confirmButtonText: "OK"
        }).then(function() {
            window.location.href = "../index.php";
        });
    </script>';
    exit;
}

if (isset($_POST['cancel-payment'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $pelanggan_nama = $_POST['pelanggan_nama'];

    $queryGetMeja = "SELECT meja_id FROM pesanan WHERE id = $pesanan_id";
    $resultGetMeja = $conn->query($queryGetMeja);
    $meja_id_row = $resultGetMeja->fetch_assoc();
    $meja_id = $meja_id_row['meja_id'];

    $queryUpdateMeja = "UPDATE meja SET status = 'kosong' WHERE id = $meja_id";
    $resultMeja = $conn->query($queryUpdateMeja);
    if ($resultMeja) {
        $queryDeleteSubPesanan = "DELETE FROM subpesanan where pesanan_id = $pesanan_id";
        $conn->query($queryDeleteSubPesanan);
        $queryDeletePesanan = "DELETE FROM pesanan WHERE id = $pesanan_id";
        $conn->query($queryDeletePesanan);
        $queryDeletePelanggan = "DELETE FROM pelanggan WHERE nama = '$pelanggan_nama'";
        $conn->query($queryDeletePelanggan);
    }

    echo '<script>
        Swal.fire({
            title: "Berhasil!",
            text: "Pesanan telah dihapus.",
            icon: "success",
            confirmButtonText: "OK"
        }).then(function() {
            window.location.href = "../index.php";
        });
    </script>';
    exit;
}
?>