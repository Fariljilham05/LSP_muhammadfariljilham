<?php


function readData()
{
    // nama file untuk menyimpan data
    $file = "inventory.json";
    // jika file tidak ada, buat file baru dengan isi array kosong
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }
    // membaca data dari file
    $data = file_get_contents($file);
    // mengubah data dari format json ke array asosiatif
    return json_decode($data, true);
}

function savedata($data)
{
    // menyimpan data ke file dgn format json
    file_put_contents("inventory.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

$errors = [];
if (isset($_POST['tambah'])) {
    // mengambil data dari form
    $nama = $_POST['nama'];
    $foto = $_POST['foto'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    if ($nama == "") {
        $errors[] = "Nama Proyek tidak boleh kosong.";
    }

    if ($foto == "") {
        $errors[] = "Link Foto tidak boleh kosong.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Link Foto tidak valid.";
    } else {
        // memeriksa ekstensi file dari link foto, hanya memperbolehkan ekstensi jpg
        $allowed_extensions = ['jpg'];
        $file_extension = pathinfo($foto, PATHINFO_EXTENSION);
        if (!in_array(strtolower($file_extension), $allowed_extensions)) {
            $errors[] = "Link Foto harus berformat gambar (jpg).";
        }
    }
    if ($kategori == "") {
        $errors[] = "Kategori Proyek tidak boleh kosong.";
    }
    if ($deskripsi == "") {
        $errors[] = "Deskripsi Proyek tidak boleh kosong.";
    }

   
    // jika tidak ada error, simpan data
    if (empty($errors)) {

        $data = readData();
        // menambahkan data baru ke array data dengan id unik menggunakan time() untuk memastikan setiap data memiliki id yang berbeda
        $data[] = [
            "id" => time(),
            "nama" => $nama,
            "foto" => $foto,
            "kategori" => $kategori,
            "deskripsi" => $deskripsi
        ];
        savedata($data);
        header("Location: index.php");
        exit;
    }
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">My Portfolio</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#blog">Portfolio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">Admin Dashboard</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
    <div class="container mb-5 py-5" id="admin">
        <div class="card mb-4">
            <div class="card-body">
                <!-- ngecek apakh variabel eror ada isi nya  -->
                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <!-- melakukan perulangan di setiap eror misal ada eror akan ditampilkan satu satu -->
                            <?php foreach ($errors as $error) : ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <h4 class="fw-bold">Manage Portopolio</h4>
                <p class="text-muted small">Tambahkan Data Proyek Baru untuk ditampilkan di galeri Publik.</p>

                <!-- form ngrim data kehalaman sm degn metode post -->
                <form action="" method="post">
                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Proyek">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="foto" class="form-control"
                            placeholder="contoh link: https://picsum/faril/cover.jpg">
                    </div>

                    <!-- membuat dropdown kategori ngirim k php -->
                    <div class="row">
                        <div class="col md-3">
                            <select name="kategori" class="form-select">
                                <option value="">Kategori </option>
                                <option value="Web">Web</option>
                                <option value="Mobile">Mobile</option>
                                <option value="Lo T">Lo T</option>
                                <option value="Android">Android</option>
                            </select>
                        </div>
                    </div><br>
                    <!-- deskripsi -->
                    <div class=" mb-3">
                        <textarea type="text" name="deskripsi" class="form-control"
                            placeholder="Deskripsi Singkat"></textarea>
                    </div>


                    <!-- tombol simpan -->
                 
                   <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
                    
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>