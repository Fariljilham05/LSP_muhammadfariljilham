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
// menghapus data jika ada parameter hapus di URL
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = readData();
    // mencari index data yang akan dihapus berdasarkan id
    $index = array_search($id, array_column($data, 'id'));
    if ($index !== false) {
        // menghapus data dari array
        array_splice($data, $index, 1);
        savedata($data);
    }
    header("Location: index.php");
    exit;
}

$data = readData();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DOCUMEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    .hero {
        background: url('OIP.jpg') no-repeat center center;
        background-size: cover;
        height: 90vh;
    }

    .filter-btn {
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        /* ini yang bikin jadi tombol */
        background-color: #e0e0e0;
        cursor: pointer;
    }

    .filter-btn.active {
        background-color: #0d6efd;
        color: white;
    }

    .filter-btn.active {
        background-color: #0d6efd;
        color: white;
    }
</style>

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
                        <a class="nav-link active" href="#home">Home</a>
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

    <section class="hero text-center text-white d-flex align-items-center">
        <div class="container">
            <h2 class="fw-bold">Halo, Nama Saya Muhammad Faril Jilham</h2>
            <p>Penulis Blog | SMK ISFI Banjarmasin</p><br>
            <em>Membangun Solusi Digital Melalui kode Yang Bersih Dan Efesien.</em>
        </div>
    </section>

    <div class="container py-5 " id="blog">
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="mb-4 text-center">My Recent Projects</h1>
               

                <div class="row mt-3 text-center mb-5">
                    <div class="d-flex justify-content-center align-items-center mb-3">
                        <div>
                            <button class="filter-btn" data-filters="Semua">Semua</button>
                            <button class="filter-btn" data-filters="Web">Web</button>
                            <button class="filter-btn" data-filters="Mobile">Mobile</button>
                            <button class=" filter-btn" data-filters="IoT">IoT</button>
                            <button class="filter-btn" data-filters="Android">Android</button>

                        </div>

                    </div>
                </div>
                <div class="row mb-5">
                    <!-- Mengambil semua $data disimpan ke variabel item -->
                    <?php foreach ($data as $item) : ?>
                        <!-- Menampilkan setiap item dalam kartu -->
                        <div class="col-md-4 mb-4 card-item " data-kategori="<?= $item['kategori'] ?>">
                            <div class="card h-100 shadow">
                                <!-- Menampilkan gambar dari $item-->
                                <img src="<?= $item["foto"] ?>" style="height:200px; object-fit:cover;"
                                    class="card-img-top">

                                <div class="card-body">
                                    <!-- nampilkan kategori -->
                                    <span class="btn btn-sm btn-primary mb-2">
                                        <?= $item["kategori"]  ?>
                                    </span><br>


                                    <h3 class="card-title"><?= $item["nama"] ?></h3>
                                    <!--  -->
                                    <p><?= $item["deskripsi"] ?></p>

                                    <!-- jika diklik dikirim id ke URL (?hapus=id) -->
                                    <a href="?hapus=<?= $item['id'] ?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        Hapus Artikel
                                    </a>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>

  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        // mengambil semua elemen tmbl yg ada class filter-btn 
        document.querySelectorAll(".filter-btn").forEach((button) => {
            // Kalau tombol diklik maka akn djlnkn
            button.addEventListener("click", function() {
                // hapus class active dari semua tombol
                document.querySelectorAll(".filter-btn").forEach(btn => btn.classList.remove("active"));

                // tambahkan class active ke tombol yg diklik
                this.classList.add("active");
                // ambil nilai data-filters dari tombol yang diklik
                let filter = this.dataset.filters;
                // melakukan perulangan untuk setiap elemen dengan class card-item
                document.querySelectorAll(".card-item").forEach((card) => {
                    let kategori = card.dataset.kategori;
                    // jika nilai filter adalah "Semua" atau kategori dari card sama dengan nilai filter, maka card akan ditampilkan, jika tidak maka card akan disembunyikan
                    if (filter === "Semua" || filter === kategori) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            });
        });
    </script>
</body>

</html>