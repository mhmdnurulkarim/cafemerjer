<?php
include_once '../includes/header.php';
?>

<div class="container d-flex justify-content-center mt-5">
    <form action="process_login.php" method="post" class="col-md-6">
        <h2 class="text-center fw-bold">LOGIN</h2>
        <p class="text-center">Please enter your username and password.</p>
        <div class="form-group mt-4">
            <label for="username" class="mb-1">Username</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username" required>
        </div>
        <div class="form-group mt-3">
            <label for="password" class="mb-1">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
        </div>
        <button type="submit" class="btn btn-primary mt-3 d-block w-100 text-center fw-semibold" name="login">SIGN IN</button>
    </form>
</div>



<?php
// include '../includes/footer.php';
?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'true') : ?>
    <script>
        Swal.fire({
            title: "Gagal!",
            text: "Username atau password anda salah.",
            icon: "error",
            confirmButtonText: "OK"
        });
    </script>
<?php endif; ?>