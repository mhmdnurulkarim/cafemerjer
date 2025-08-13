<?php
include 'db.php';

function getPelanggan()
{
    global $conn;
    $sql = "SELECT * FROM pelanggan";
    $result = $conn->query($sql);
    $num_rows = $result->num_rows;
    if (!$result) {
        die("Query failed: " . $conn->error);
    }
    return $num_rows;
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

function placeOrder($pelanggan_id, $meja_id, $items)
{
    global $conn;
    $total_harga = 0;
    $sql = "INSERT INTO Pesanan (pelanggan_id, kasir_id, meja_id, tgl_pesanan, total_harga) VALUES ('$pelanggan_id', 1, '$meja_id', NOW(), 0)";
    if ($conn->query($sql) === TRUE) {
        $pesanan_id = $conn->insert_id;
        foreach ($items as $item) {
            $menu_id = $item['menu_id'];
            $jumlah = $item['jumlah'];
            $subtotal = $item['subtotal'];
            $total_harga += $subtotal;
            $sql = "INSERT INTO SubPesanan (pesanan_id, menu_id, jumlah, subtotal) VALUES ('$pesanan_id', '$menu_id', '$jumlah', '$subtotal')";
            if (!$conn->query($sql)) {
                die("Error inserting sub order: " . $conn->error);
            }
        }
        $sql = "UPDATE Pesanan SET total_harga = '$total_harga' WHERE id = '$pesanan_id'";
        if (!$conn->query($sql)) {
            die("Error updating total price: " . $conn->error);
        }
        return $pesanan_id;
    } else {
        die("Error placing order: " . $conn->error);
    }
}
