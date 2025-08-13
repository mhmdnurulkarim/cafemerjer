<?php
include_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pelanggan_nama = $_POST['pelanggan_nama'];
    $meja_id = $_POST['meja_id'];
    $order_items = json_decode($_POST['order_items'], true);

    // Insert new pelanggan
    $stmt = $conn->prepare("INSERT INTO Pelanggan (nama) VALUES (?)");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit();
    }
    $stmt->bind_param("s", $pelanggan_nama);
    if (!$stmt->execute()) {
        echo json_encode(['status' => 'error', 'message' => 'Error inserting pelanggan: ' . $stmt->error]);
        exit();
    }
    $pelanggan_id = $stmt->insert_id;
    $stmt->close();

    // Calculate total harga
    $total_harga = 0;
    foreach ($order_items as $item) {
        $total_harga += $item['subtotal'];
    }

    // Insert new pesanan
    $stmt = $conn->prepare("INSERT INTO Pesanan (pelanggan_id, kasir_id, meja_id, tgl_pesanan, total_harga, status) VALUES (?, NULL, ?, NOW(), ?,'0')");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit();
    }
    $stmt->bind_param("iid", $pelanggan_id, $meja_id, $total_harga);
    if (!$stmt->execute()) {
        echo json_encode(['status' => 'error', 'message' => 'Error inserting pesanan: ' . $stmt->error]);
        exit();
    }
    $pesanan_id = $stmt->insert_id;
    $stmt->close();

    // Insert sub pesanan
    foreach ($order_items as $item) {
        $stmt = $conn->prepare("INSERT INTO SubPesanan (pesanan_id, menu_id, jumlah, subtotal) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
            exit();
        }
        $stmt->bind_param("iiid", $pesanan_id, $item['menu_id'], $item['jumlah'], $item['subtotal']);
        if (!$stmt->execute()) {
            echo json_encode(['status' => 'error', 'message' => 'Error inserting sub pesanan: ' . $stmt->error]);
            exit();
        }
        $stmt->close();
    }

    // Update meja status
    $stmt = $conn->prepare("UPDATE Meja SET status = 'ditempati' WHERE id = ?");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
        exit();
    }
    $stmt->bind_param("i", $meja_id);
    if (!$stmt->execute()) {
        echo json_encode(['status' => 'error', 'message' => 'Error updating meja status: ' . $stmt->error]);
        exit();
    }
    $stmt->close();

    // Send JSON response
    echo json_encode(['status' => 'success', 'pesanan_id' => $pesanan_id]);
    exit();
}