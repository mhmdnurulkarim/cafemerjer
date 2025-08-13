<?php
session_start();
include_once '../includes/db.php';
include_once 'function.php';

$pesanan = getPesanan();
$mejaItems = getMejaItems();
$menuItems = getMenuItems();


if (!isset($_SESSION['login'])) {
    header('Location: ../index.php');
    exit;
}

// Get Kasir
$username = $_SESSION['username'];
$sql = "SELECT * FROM Kasir WHERE username = '$username'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src='https://code.jquery.com/jquery-3.7.0.min.js'
        integrity='sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=' crossorigin='anonymous'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid px-3">
            <a class="navbar-brand d-none d-sm-block" href="../index.php">Website Kasir</a>
            <form action="process_login.php" method="post" class="my-auto ms-auto">
                <button class="btn btn-info me-2" type="button" data-bs-toggle="modal"
                    data-bs-target="#modalMenu">Tambah Menu</button>
                <button class="btn btn-danger" type="submit" name="logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container my-4">
        <h3>Kasir : <?= $user['nama']; ?></h3>
        <div class="pesanan d-flex gap-3 flex-wrap mt-3 justify-content-center justify-content-lg-start">
            <?php
            // $no = 1;
            if ($pesanan) {
                foreach ($pesanan as $item) {
                    $pesanan_id = $item['pesanan_id'];
                    $stmt = $conn->prepare("SELECT m.nama AS nama_menu , sp.jumlah, sp.subtotal 
                                FROM SubPesanan sp 
                                JOIN Menu m ON sp.menu_id = m.id 
                                WHERE sp.pesanan_id = ?");
                    $stmt->bind_param("i", $pesanan_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $subpesanan = $result->fetch_all(MYSQLI_ASSOC);
                    $stmt->close();

            ?>
            <div class="card bg-body-tertiary h-100" style="width: 16.5rem;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">No. <?= $item['pelanggan_id'] ?></h5>
                        <?php
                                if ($item['status_pesanan'] == 0) {
                                ?>
                        <span>
                            <a href="invoice/invoice_process.php?pesanan_success&pesanan_id=<?= $item['pesanan_id']; ?>&meja_id=<?= $item['meja_id']; ?>"
                                class="badge bg-success border-0 p-1 px-2 fs-6"><i class="bx bx-check"></i></a>
                        </span>
                        <?php } ?>
                    </div>
                    <h6 class="card-subtitle mb-2 text-body-secondary">Nama : <?= $item['nama_pelanggan']; ?></h6>
                    <h6 class="card-subtitle mb-2 text-body-secondary">Meja : <?= $item['meja_id']; ?></h6>
                    <div class="menu overflow-auto" style="max-height: 150px;height: 100%">
                        <?php foreach ($subpesanan as $order_item) { ?>
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <span><?= $order_item['nama_menu']; ?>, Rp.
                                <?php echo number_format($order_item['subtotal'] / $order_item['jumlah'], 0, ",", ".") ?>
                            </span>
                            <span>x <?= $order_item['jumlah']; ?></span>
                        </div>
                        <?php } ?>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Total Harga</span>
                        <span>Rp. <?php echo number_format($item['total_harga'], 0, ",", "."); ?></span>
                    </div>
                    <div class="d-flex justify-content-end align-items-center gap-2 mt-3 flex-wrap">
                        <?php if ($item['status'] == 'Pending') { ?>
                        <form action="invoice/invoice_process.php" id="payment-form" method="post">
                            <input type="hidden" name="pesanan_id" value="<?= $item['pesanan_id']; ?>">
                            <input type="hidden" name="kasir_id" value="<?= $user['id']; ?>">
                            <button type="submit" class="btn btn-success" name="payment">Bayar</button>
                        </form>
                        <form action="invoice/invoice_process.php" method="post">
                            <input type="hidden" name="pesanan_id" value="<?= $item['pesanan_id']; ?>">
                            <input type="hidden" name="kasir_id" value="<?= $user['id']; ?>">
                            <button type="submit" class="btn btn-primary" name="pending-payment">Proses</button>
                        </form>
                        <?php } else if ($item['status'] == 'Berhasil') { ?>
                        <a href="#" class="btn btn-warning disabled">Sudah Bayar</a>

                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#paymentModal" data-pesanan-id="<?= $item['pesanan_id']; ?>"
                            data-kasir-id="<?= $user['id']; ?>"
                            data-total-uang="<?= $item['total_harga']; ?>">Proses</button>

                        <!-- Modal Payment -->
                        <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="paymentModalLabel">Input Total Uang Pelanggan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="invoice/invoice_process.php" method="post">
                                            <input type="hidden" name="pesanan_id" id="pesanan_id">
                                            <input type="hidden" name="kasir_id" id="kasir_id">
                                            <div class="form-group mb-3">
                                                <label for="total_uang">Total Uang</label>
                                                <input type="number" inputmode="numeric" class="form-control mt-1"
                                                    id="total_uang" name="total_uang" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary"
                                                name="success-payment">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                        $(document).ready(function() {
                            $('#paymentModal').on('show.bs.modal', function(event) {
                                const button = $(event.relatedTarget);
                                const pesananId = button.data('pesanan-id');
                                const kasirId = button.data('kasir-id');
                                const totalUang = button.data('total-uang');
                                $('#total_uang').val(totalUang);
                                $('#pesanan_id').val(pesananId);
                                $('#kasir_id').val(kasirId);
                            });
                        });
                        </script>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php } else { ?>
            <span class="d-block w-100 text-center fs-5">Tidak ada pesanan</span>
            <?php } ?>
        </div>
        <hr>
        <div class="meja d-flex gap-3 flex-wrap justify-content-center justify-content-lg-start">
            <?php while ($meja = $mejaItems->fetch_assoc()) { ?>
            <div class="card bg-body-tertiary" style="width: 16.5rem;">
                <div class="card-body">
                    <h5 class="card-title text-center mb-3">Meja <?= $meja['nomor_meja']; ?></h5>
                    <?php if ($meja['status'] == 'kosong') { ?>
                    <span class="bg-primary text-white text-center d-block py-1 w-100 rounded-0">Kosong</span>
                    <?php } else { ?>
                    <span class="bg-danger text-white text-center d-block py-1 w-100 rounded-0">Ditempati</span>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <!-- Modal Menu -->
    <div class="modal fade" id="modalMenu" tabindex="-1" aria-labelledby="modalMenuLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Menu</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="manage_menu.php" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="addMenu">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Menu</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    placeholder="Masukkan Nama Menu" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga Menu</label>
                                <input type="number" class="form-control" id="harga" name="harga"
                                    placeholder="Masukkan Harga Menu" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori Menu</label>
                                <select class="form-select" name="kategori" required>
                                    <option selected>Pilih Kategori</option>
                                    <option value="Makanan">Makanan</option>
                                    <option value="Minuman">Minuman</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="formFile" class="form-label">Gambar</label>
                                <input class="form-control" type="file" name="image" id="formFile" required>
                            </div>
                        </div>
                        <hr>
                        <span class="d-block mb-2 fs-5 fw-semibold">Hapus Menu</span>
                        <div class="list-menu overflow-auto" style="max-height: 90px;">
                            <?php foreach ($menuItems as $menu) { ?>
                            <span><a href="manage_menu.php?menu_id=<?= $menu['id'] ?>"
                                    class="btn btn-outline-danger m-1"
                                    onclick="confirmDeleteMenu(event)"><?= $menu['nama'] ?></a></span>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="addMenu">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] == 'true') : ?>
    <script>
    Swal.fire({
        title: "Berhasil!",
        text: "Pesanan telah dicetak.",
        icon: "success",
        confirmButtonText: "OK"
    });
    </script>
    <?php endif; ?>

    <?php if (isset($_GET['successAddMenu']) && $_GET['successAddMenu'] == 'true') : ?>
    <script>
    Swal.fire({
        title: "Berhasil!",
        text: "Menu telah ditambahkan.",
        icon: "success",
        confirmButtonText: "OK"
    });
    </script>
    <?php endif; ?>

    <?php if (isset($_GET['successDeleteMenu']) && $_GET['successDeleteMenu'] == 'true') : ?>
    <script>
    Swal.fire({
        title: "Berhasil!",
        text: "Menu telah Dihapus.",
        icon: "success",
        confirmButtonText: "OK"
    });
    </script>
    <?php endif; ?>

    <?php if (isset($_GET['payment_success']) && $_GET['payment_success'] == 'true') : ?>
    <script>
    Swal.fire({
        title: "Berhasil!",
        text: "Pesanan telah dibayar.",
        icon: "success",
        confirmButtonText: "OK"
    });
    </script>
    <?php endif; ?>
    <?php if (isset($_GET['pesanan_success']) && $_GET['pesanan_success'] == 'false') : ?>
    <script>
    Swal.fire({
        title: "Gagal!",
        text: "Pesanan belum dibayar.",
        icon: "error",
        confirmButtonText: "OK"
    });
    </script>
    <?php endif; ?>
    <?php if (isset($_GET['pesanan_success']) && $_GET['pesanan_success'] == 'true') : ?>
    <script>
    Swal.fire({
        title: "Berhasil!",
        text: "Meja telah dikosongkan.",
        icon: "success",
        confirmButtonText: "OK"
    });
    </script>
    <?php endif; ?>

    <?php include_once '../includes/footer.php'; ?>

    <script>
    function confirmDeleteMenu(event) {
        event.preventDefault();
        const url = event.target.href;
        Swal.fire({
            title: "Konfirmasi",
            text: "Apakah Anda yakin ingin menghapus menu ini?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Hapus",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
    </script>

    <script src="../assets/js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>