<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Buku Tamu</title>
</head>
<body>

<style>
/
body {
    background-color: #fff0f6;
}

.card {
    border-radius: 18px;
    box-shadow: 0 4px 15px rgba(227, 79, 217, 0.36);
}

.card-header {
    background-color: #f3c1e6;
    font-weight: bold;
}

.btn-primary {
    background-color: #c44392;
    border-color: #c44392;
}

.btn-primary:hover {
    background-color: #e052a0;
    border-color: #e052a0;
}

.btn-primary:focus,
.btn-primary:active {
    background-color: #8a2d66 !important;
    border-color: #8a2d66 !important;
    box-shadow: 0 0 0 0.2rem rgba(196,67,146,0.4);
}

.table thead {
    background-color: #f3c1e6;
}

.breadcrumb {
    background-color: #f8d7ef;
}

</style>


<?php include 'navbar.php'; ?>

<div class="container mt-3">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Home</li>
        </ol>
    </nav>
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header text-center">
                    <h2 class="card-title">Selamat Datang di Web Buku Tamu</h2>
                </div>

                <div class="card-body text-center">

                    <p class="card-text">
                        Website ini digunakan untuk mencatat data tamu yang berkunjung.
                    </p>
                    <a href="form.php" class="btn btn-primary">
                        Isi Data
                    </a>
                    <a href="tabel.php" class="btn btn-outline-dark ml-2">
                        Lihat Data Tamu
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- JS Bootstrap -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>
