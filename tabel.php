<?php
$data = [
    ["Ahmad Hidayat", "ahmad@email.com", "Jakarta"],
    ["Siti Nurhaliza", "siti@email.com", "Bandung"],
    ["Budi Santoso", "budi@email.com", "Surabaya"],
    ["Rina Wijaya", "rina@email.com", "Semarang"],
    ["Aldi Kurniawan","aldi@email.com", "Malang"],
    ["Shinta Aprilia", "shinta@email.com", "Surabaya"],
    ["Andika Putra", "andika@email.com", "Malang"],
    ["Citra Maharani", "rani@email.com", "Bandung"]
];

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$total = count($data);
$total_pages = ceil($total / $limit);

$paginated_data = array_slice($data, $start, $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Data Buku Tamu</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background-color: #f8f9fa;
}

/* Judul */
.judul{
    font-weight:bold;
    margin-bottom:20px;
}

/* Card tabel */
.card{
    border-radius:15px;
}

/* Header tabel */
.table thead{
    background:linear-gradient(45deg, #c44392, #e042f8);
    color:white;
    text-align:center;
}

/* Isi tabel */
.table tbody td{
    text-align:center;
    vertical-align:middle;
}

/* Hover */
.table-hover tbody tr:hover{
    background-color: #f3e5f5;
}

/* Pagination tengah */
.pagination{
    justify-content:center;
}

/* Tombol custom */
.btn-custom{
    background: #c44392;
    color:white;
}
.btn-custom:hover{
    background: #a83279;
    color:white;
}

</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="belajar.php">Home</a>
            </li>
            <li class="breadcrumb-item active">
                Data Tamu
            </li>
        </ol>
    </nav>
    <h2 class="text-center judul">
        Data Buku Tamu
    </h2>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped">

                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kota</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = $start + 1; ?>
                    <?php foreach ($paginated_data as $row) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row[0] ?></td>
                            <td><?= $row[1] ?></td>
                            <td><?= $row[2] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
            <nav>
                <ul class="pagination">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link"
                           href="?page=<?= $page - 1 ?>">
                           Previous
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link"
                               href="?page=<?= $i ?>">
                               <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link"
                           href="?page=<?= $page + 1 ?>">
                           Next
                        </a>
                    </li>

                </ul>
            </nav>
            <div class="text-center mt-3">

                <a href="form.php"class="btn btn-custom">
                   Input Form
                </a>

                <a href="belajar.php"class="btn btn-secondary">
                   Kembali
                </a>

            </div>

        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
              <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
              <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</body>
</html>
