<?php
include_once '../../includes/db.php';

if (isset($_POST['success-payment'])) {

    $pesanan_id = $_POST['pesanan_id'];
    $kasir_id = $_POST['kasir_id'];
    $total_uang = $_POST['total_uang'];

    $query = "UPDATE pesanan SET kasir_id = $kasir_id WHERE id = $pesanan_id";
    $result = $conn->query($query);

    if ($result) {
        header('Location: faktur_cetak.php?pesanan_id=' . $pesanan_id . '&kasir_id=' . $kasir_id . '&total_uang=' . $total_uang);
    }
} else if (isset($_POST['pending-payment'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $kasir_id = $_POST['kasir_id'];


    $query = "UPDATE pesanan SET kasir_id = $kasir_id WHERE id = $pesanan_id";
    $result = $conn->query($query);

    if ($result) {
        header('Location: faktur_cetak.php?pesanan_id=' . $pesanan_id . '&kasir_id=' . $kasir_id);
    }
} else if (isset($_POST['payment'])) {

    $pesanan_id = $_POST['pesanan_id'];
    $kasir_id = $_POST['kasir_id'];

    $getPesanan =  "SELECT * FROM pesanan WHERE id = $pesanan_id";
    $pesanan = $conn->query($getPesanan)->fetch_assoc();
    $date = date('Y-m-d');

    echo 'ok';

    $updatePembayaran = "UPDATE pembayaran SET total_uang = $pesanan[total_harga], metode = 'Tunai', tgl_pembayaran = '$date', status = 'Berhasil' WHERE pesanan_id = $pesanan_id";
    $updatePesanan = "UPDATE pesanan SET kasir_id = $kasir_id WHERE id = $pesanan_id";
    $conn->query($updatePesanan);
    $conn->query($updatePembayaran);

    header('Location: ../dashboard.php?payment_success=true');
    exit;
} else if (isset($_GET['pesanan_success'])) {
    $pesanan_id = $_GET['pesanan_id'];
    $meja_id = $_GET['meja_id'];
    $getPembayaran =  "SELECT status FROM pembayaran WHERE pesanan_id = $pesanan_id";
    $pembayaran = $conn->query($getPembayaran)->fetch_assoc();
    if ($pembayaran['status'] == 'Pending') {
        header('Location: ../dashboard.php?pesanan_success=false');
    } else {
        $queryUpdatePesanan = "UPDATE pesanan SET status = 1 WHERE id = $pesanan_id";
        $conn->query($queryUpdatePesanan);
        $queryUpdateMeja = "UPDATE meja SET status = 'kosong' WHERE id = $meja_id";
        $conn->query($queryUpdateMeja);
        header('Location: ../dashboard.php?pesanan_success=true');
    }
}
