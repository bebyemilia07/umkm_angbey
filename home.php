<?php
session_start();
include 'config.php'; // Menghubungkan ke database

// Inisialisasi jika ada yang belum login atau bukan user
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}


// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Menambahkan produk ke keranjang
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['username'])) {
        echo json_encode(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu untuk melakukan pembelian.']);
        exit;
    }

    $id_produk = $_POST['id_produk'];
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1; // Default ke 1 jika tidak ada

    // Tambahkan produk ke keranjang
    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += $jumlah; // Tambahkan jumlah
    } else {
        $_SESSION['keranjang'][$id_produk] = $jumlah; // Tambah produk baru
    }
}

// Ambil kategori dari URL jika ada
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'all';

// Ambil kata kunci dari input pencarian
$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';

// Mengambil produk dari database berdasarkan kategori dan keyword
if ($kategori == 'all') {
    if (!empty($keyword)) {
        $sql = "SELECT * FROM tb_produk WHERE nama_produk LIKE '%$keyword%'";
    } else {
        $sql = "SELECT * FROM tb_produk";
    }
} else {
    if (!empty($keyword)) {
        $sql = "SELECT * FROM tb_produk WHERE jenis = '$kategori' AND nama_produk LIKE '%$keyword%'";
    } else {
        $sql = "SELECT * FROM tb_produk WHERE jenis = '$kategori'";
    }
}
$result = $conn->query($sql);

// Hitung total produk dalam keranjang
$total_produk = array_sum($_SESSION['keranjang']);

// Cek apakah ada produk yang ditemukan
$produk_ditemukan = $result->num_rows > 0;
?>

<html lang="id">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Dompet Store</title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&amp;display=swap" rel="stylesheet"/>
  <style>
   body {
      font-family: 'Montserrat', sans-serif;
    }
  </style>
 </head>
 <body class="bg-gray-50 min-h-screen flex flex-col">
  <!-- Navbar -->
  <nav class="bg-white shadow-md">
   <div class="container mx-auto px-4 py-4 flex items-center justify-between">
    <a class="text-2xl font-bold text-gray-800 flex items-center" href="#">
     <img alt="Logo Dompet Store, huruf D berwarna putih di latar ungu" class="mr-2 rounded" height="40" src="https://storage.googleapis.com/a1aa/image/89eecbfe-01eb-4024-9c00-779672e1e656.jpg" width="40"/>
     Dompet Store
    </a>
    <div class="hidden md:flex space-x-6 text-gray-700 font-semibold">
     <a class="hover:text-indigo-600 transition" href="home.php">
      Beranda
     </a>
     <a class="hover:text-indigo-600 transition" href="produk.php">
      Produk
     </a>
     <a class="hover:text-indigo-600 transition" href="sosial_media.php">
      Kontak
     </a>
    </div>
    <div class="flex items-center space-x-4">
     <button aria-label="Keranjang belanja" class="text-gray-600 hover:text-indigo-600 transition relative" id="cartIcon">
      <i class="fas fa-shopping-cart fa-lg">
      </i>
      <?php if ($total_produk > 0): ?>
          <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full px-1.5 jumlah-produk"><?php echo $total_produk; ?></span>
      <?php endif; ?>
     </button>
     <button aria-label="Menu" class="text-gray-600 hover:text-indigo-600 transition md:hidden focus:outline-none" id="mobile-menu-button">
      <i class="fas fa-bars fa-lg">
      </i>
     </button>
    </div>
   </div>
   <div class="hidden md:hidden bg-white border-t border-gray-200" id="mobile-menu">
    <a class="block px-4 py-3 text-gray-700 font-semibold hover:bg-indigo-50" href="#">
     Beranda
    </a>
    <a class="block px-4 py-3 text-gray-700 font-semibold hover:bg-indigo-50" href="produk.php">
     Produk
    </a>
    <a class="block px-4 py-3 text-gray-700 font-semibold hover:bg-indigo-50" href="#">
     Tentang Kami
    </a>
    <a class="block px-4 py-3 text-gray-700 font-semibold hover:bg-indigo-50" href="#">
     Kontak
    </a>
   </div>
  </nav>
  <!-- Hero Section -->
  <section class="bg-indigo-600 text-white py-16 px-6 md:px-12 text-center">
   <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
    Temukan Dompet Impianmu
   </h1>
   <p class="text-lg md:text-xl max-w-3xl mx-auto mb-8">
    Koleksi dompet berkualitas dengan desain elegan dan harga terjangkau.
      Pilih dompet yang cocok untuk gaya hidupmu.
   </p>
   <a class="inline-block bg-white text-indigo-600 font-bold px-8 py-3 rounded-md shadow-md hover:bg-gray-100 transition" href="#produk">
    Lihat Produk
   </a>
  </section>
  <!-- Produk Section -->
  <section class="container mx-auto px-4 py-12" id="produk">
   <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">
    Produk Dompet Terbaru
   </h2>
   <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8" role="list">
    
   <?php 
    while ($row = $result->fetch_assoc()): ?>
   <article class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col" role="listitem">
     <img alt="<?php echo htmlspecialchars($row['nama_produk']); ?>" class="w-full h-48 object-cover" height="300" src="<?php echo htmlspecialchars($row['gambar']); ?>" width="400"/>
     <div class="p-4 flex flex-col flex-grow">
      <h3 class="text-lg font-semibold text-gray-800 mb-2">
       <?php echo htmlspecialchars($row['nama_produk']); ?>
      </h3>
      <p class="text-gray-600 flex-grow"><?php echo htmlspecialchars($row['deskripsi']); ?></p>
      <div class="mt-4 flex items-center justify-between">
       <span class="text-indigo-600 font-bold text-xl">Rp. <?php echo number_format($row['harga'], 0, ',', '.'); ?></span>
        <form action="" method="post">
          <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($row['id_produk']); ?>">
          <input type="hidden" name="jumlah" value="1" id="hidden-jumlah-<?php echo htmlspecialchars($row['id_produk']); ?>">
          <button class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition flex items-center" type="submit" name="add_to_cart" onclick="setJumlah(<?php echo htmlspecialchars($row['id_produk']); ?>)">Beli</button>
        </form>
      </div>
     </div>
    </article>
    <?php endwhile; ?>
    </div>
  </section>

<script>
function setJumlah(id_produk) {
    var jumlah = document.getElementById('jumlah-' + id_produk).value;
    document.getElementById('hidden-jumlah-' + id_produk).value = jumlah;
}

document.getElementById('cartIcon').addEventListener('click', function(event) {
    <?php if ($total_produk == 0): ?>
        event.preventDefault(); // Mencegah navigasi ke halaman keranjang
        alert('Keranjang Anda masih kosong!'); // Menampilkan notifikasi
    <?php endif; ?>
});
</script>

<!-- Footer -->
<footer class="bg-white border-t border-gray-200 mt-auto">
<div class="container mx-auto px-4 py-8 text-center text-gray-600 text-sm">
    © 2025 Dompet Store. Semua hak cipta dilindungi.
</div>
</footer>

  </body>
</html>