<?php
include_once 'includes/header.php';
include_once 'includes/functions.php';

$menuItems = getMenuItems();
$mejaItems = getMejaItems();
$jmlPelanggan = getPelanggan();

?>

<div class="container mt-5">
    <!-- Nama Pelanggan -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="form-group">
                <label class="mb-2 fw-semibold">Pelanggan ke - <?= $jmlPelanggan + 1 ?></label>
                <input type="text" class="form-control" id="pelanggan_nama" name="pelanggan_nama" placeholder="Nama Pelanggan" required>
            </div>
        </div>
    </div>

    <!-- Menu Items -->
    <div class="row mb-4">
        <?php while ($item = $menuItems->fetch_assoc()) { ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-image">
                        <img src="assets/images/<?php echo $item['image']; ?>" class="card-img-top" alt="Menu Item">
                    </div>
                    <div class="card-body d-flex">
                        <div>
                            <h5 class="card-title"><?php echo $item['nama']; ?></h5>
                            <p class="card-text">Rp. <?php echo number_format($item['harga'], 0, ",", "."); ?></p>
                        </div>
                        <div class="d-flex gap-2 align-items-center ms-auto">
                            <span class="order-quantity fs-4" data-id="<?php echo $item['id']; ?>">0</span>
                            <div class="d-flex gap-1 flex-column">
                                <button class="btn btn-sm btn-outline-secondary increase-quantity" data-id="<?php echo $item['id']; ?>">+</button>
                                <button class="btn btn-sm btn-outline-secondary decrease-quantity" data-id="<?php echo $item['id']; ?>">-</button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Pilihan Meja -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Pilih Meja</h2>
            <div class="d-flex flex-wrap">
                <?php while ($meja = $mejaItems->fetch_assoc()) {
                    $buttonClass = $meja['status'] === 'kosong' ? 'btn-outline-primary' : 'btn-danger';
                    $buttonDisabled = $meja['status'] === 'kosong' ? '' : 'disabled';
                ?>
                    <button class="btn <?php echo $buttonClass; ?> m-2 meja-button" data-id="<?php echo $meja['id']; ?>" <?php echo $buttonDisabled; ?>>
                        Meja <?php echo $meja['nomor_meja']; ?>
                    </button>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Divider -->
    <hr>

    <!-- Total Harga dan Tombol Payment -->
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div class="inline">
                <h3>Total</h3>
                <p>Rp. <span id="total-harga">0</span></p>
            </div>

            <form id="order-form" method="post" action="public/process_order.php">
                <input type="hidden" id="order_items" name="order_items">
                <input type="hidden" id="pelanggan_nama" name="pelanggan_nama">
                <input type="hidden" id="meja_id" name="meja_id">
            </form>

            <form id="payment-form" method="post" action="public/process_payment.php">
                <input type="hidden" id="pesanan_id" name="pesanan_id">
                <input type="hidden" id="total_uang" name="total_uang">
                <input type="hidden" id="metode" name="metode">
            </form>


            <button id="submit-order" class="btn btn-primary">Submit Pesanan</button>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        let totalHarga = 0;
        let orderQuantities = {};
        let selectedMejaId = null;

        // Menu Button Tambah
        $('.increase-quantity').click(function() {
            var menuId = $(this).data('id');
            var harga = parseFloat($(this).closest('.card').find('.card-text').text().replace('Rp. ', '')
                .replace('.', ''));
            if (!orderQuantities[menuId]) {
                orderQuantities[menuId] = 0;
            }
            orderQuantities[menuId]++;
            totalHarga += harga;
            $('#total-harga').text(totalHarga.toLocaleString('id-ID'));
            $('.order-quantity[data-id="' + menuId + '"]').text(orderQuantities[menuId]);
        });

        // Menu Button Kurang
        $('.decrease-quantity').click(function() {
            var menuId = $(this).data('id');
            var harga = parseFloat($(this).closest('.card').find('.card-text').text().replace('Rp. ', '')
                .replace('.', ''));
            if (orderQuantities[menuId] && orderQuantities[menuId] > 0) {
                orderQuantities[menuId]--;
                totalHarga -= harga;
                $('#total-harga').text(totalHarga.toLocaleString('id-ID'));
                $('.order-quantity[data-id="' + menuId + '"]').text(orderQuantities[menuId]);
            }
        });

        // Meja selection
        $('.meja-button').click(function() {
            if (!$(this).prop('disabled')) {
                $('.meja-button.btn-primary').removeClass('btn-primary').addClass('btn-outline-primary');
                $(this).removeClass('btn-outline-primary').addClass('btn-primary');
                selectedMejaId = $(this).data('id');
            }
        });

        // Submit Order
        $('#submit-order').click(function() {
            const pelanggan_nama = $('#pelanggan_nama').val();

            // Validasi Nama Pelanggan
            if (pelanggan_nama == '') {
                Swal.fire({
                    title: "Gagal!",
                    text: "Nama pelanggan tidak boleh kosong.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
                return;
            }

            orderItems = [];
            for (let menuId in orderQuantities) {
                if (orderQuantities[menuId] > 0) {
                    let item = {
                        menu_id: menuId,
                        jumlah: orderQuantities[menuId],
                        subtotal: orderQuantities[menuId] * parseFloat($(
                            `.order-quantity[data-id="${menuId}"]`).closest('.card').find(
                            '.card-text').text().replace('Rp. ', '').replace('.', ''))
                    };
                    orderItems.push(item);
                } else {
                    // Validasi Menu
                    Swal.fire({
                        title: "Gagal!",
                        text: "Pilih menu terlebih dahulu.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                    return;
                }
            }

            // Validasi Meja
            if (selectedMejaId == null) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pilih meja terlebih dahulu.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
                return;
            }


            $.post('public/process_order.php', {
                pelanggan_nama: $('#pelanggan_nama').val(),
                meja_id: selectedMejaId,
                order_items: JSON.stringify(orderItems)
            }, function(response) {
                if (response.status === 'success') {
                    window.location.href = 'public/payment.php?pesanan_id=' + response.pesanan_id +
                        '&pelanggan_nama=' + encodeURIComponent($('#pelanggan_nama').val());
                } else {
                    alert('Terjadi kesalahan saat memproses pesanan.');
                }
            }, 'json');
        });
    });
</script>