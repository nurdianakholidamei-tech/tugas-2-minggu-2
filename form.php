<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data Tamu</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<style>

body {
    background-color: #fff0f6;
}

.card {
    border-radius: 18px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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


<div class="container mt-5">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="tabel.php">Data Tamu</a></li>
            <li class="breadcrumb-item active" aria-current="page">Input</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">
                    <h3 class="card-title mb-0">
                        Form Input Data Tamu
                    </h3>
                </div>

                <div class="card-body">

                    <form method="POST" action="">

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" 
                                   class="form-control" 
                                   name="nama" 
                                   placeholder="Masukkan nama"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" 
                                   class="form-control" 
                                   name="hp" 
                                   placeholder="Masukkan nomor HP"
                                   required>
                        </div>
                        <div class="form-group">
                            <label>Kota</label>
                            <textarea class="form-control" 
                                      name="alamat" 
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap"
                                      required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            Simpan Data
                        </button>

                        <button type="reset" class="btn btn-secondary btn-block">
                            Reset
                        </button>

                    </form>
                </div>
            </div>

            <div class="mt-3">
                <a href="belajar.php" class="btn btn-outline-dark">
                    Kembali ke Home
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>