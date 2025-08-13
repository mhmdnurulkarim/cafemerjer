<?php

include_once '../includes/db.php';
function getPesanan()
{
    global $conn;
    $sql = "SELECT p.id AS pesanan_id, pl.id AS pelanggan_id, pl.nama AS nama_pelanggan, p.kasir_id, p.meja_id, p.tgl_pesanan, p.total_harga, p.status AS status_pesanan, pb.status
        FROM pesanan p
        LEFT JOIN pelanggan pl ON p.pelanggan_id = pl.id
        LEFT JOIN pembayaran pb ON p.id = pb.pesanan_id
        WHERE pb.status IN ('Berhasil', 'Pending')
        ORDER BY p.pelanggan_id ASC;
        -- ORDER BY p.status ASC, pb.status DESC, p.tgl_pesanan ASC, p.id DESC";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        return $result;
    } else {
        return false;
    }
}

function getMejaItems()
{
    global $conn;
    $sql = "SELECT * FROM meja";
    $result = $conn->query($sql);

    if (!$result) {
        die("Query failed: " . $conn->error);
    }

    return $result;
}

function getMenuItems()
{

    global $conn;
    $sql = "SELECT * FROM Menu";
    $result = $conn->query($sql);

    if (!$result) {
        die("Query failed: " . $conn->error);
    }
    return $result;
}