<?php

include_once '../includes/db.php';

if (isset($_POST['addMenu'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $image = $_FILES['image'];

    $image_name = $image['name'];
    $image_tmp = $image['tmp_name'];
    $image_folder = '../assets/images/';

    if (move_uploaded_file($image_tmp, $image_folder . $image_name)) {

        $query = "INSERT INTO menu (nama, harga, kategori, image) VALUES ('$nama', '$harga', '$kategori', '$image_name')";
        $result = $conn->query($query);

        if ($result) {
            header('Location: dashboard.php?successAddMenu=true');
        }
    }
}

if (isset($_GET['menu_id'])) {
    $menu_id = $_GET['menu_id'];

    $queryImage = "SELECT image FROM menu WHERE id = '$menu_id'";
    $resultImage = $conn->query($queryImage);
    if ($resultImage) {
        $menu = $resultImage->fetch_assoc();
        $image_filename = $menu['image'];

        $image_folder = '../assets/images/';
        $image_path = $image_folder . $image_filename;
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    $queryDelete = "DELETE FROM menu WHERE id = '$menu_id'";
    $resultDelete = $conn->query($queryDelete);

    if ($resultDelete) {
        header('Location: dashboard.php?successDeleteMenu=true');
    }
}
