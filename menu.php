<?php
session_start();

// Koneksi ke database
$koneksi = new mysqli("localhost", "root", "", "garasi_impian");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil data mobil
$query = "SELECT * FROM jual_mobil ORDER BY id DESC";
$result = $koneksi->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css.css">
    <title>Garasi Impian - Dealer Mobil Baru & Bekas Terpercaya</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Poppins & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Menggunakan font Inter sebagai default dan Poppins untuk judul */
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-heading {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">
<header>
    <nav class="container">
        <a href="index.html" class="logo">Garasi Impian🚗</a>

        <ul class="nav-links">
            <li><a href="beli 2.html">Beli Mobil</a></li>
            <li><a href="jual.html">Jual Mobil</a></li>
            <li><a href="tentang.html">Tentang Kami</a></li>
            <li><a href="kontak.html">Kontak</a></li>
        </ul>

        <?php if (isset($_SESSION['username'])): ?>
            <!-- Jika user sudah login -->
            <div class="flex gap-4 items-center">
                <span class="font-bold text-yellow-600">
                    <?= $_SESSION['username']; ?>
                </span>

                <!-- Tombol Logout muncul HANYA ketika sudah login -->
                <button class="btn btn-primary" onclick="window.location.href='logout.php'">
                    Logout
                </button>
            </div>

        <?php else: ?>
            <!-- Jika user belum login -->
            <a href="login.html" class="btn btn-primary">Login / Daftar</a>
        <?php endif; ?>
    </nav>
</header>


    <main>
        <section class="hero">
            <div class="hero-content container">
                <h1>Temukan Mobil Impian Anda</h1>
                <p>Jual beli mobil baru dan bekas berkualitas dengan proses yang mudah, cepat, dan aman.</p>
                <form class="search-form car-details">
                   <input type="text" id="searchInput" placeholder="Cari mobil (cth: Toyota Avanza)">

                    <!-- Form Pencarian -->
        <form id="car-search-form" class="space-y-6">

            <!-- Baris Filter 1: Merek & Model -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Filter Merek Mobil -->
                <div>
                    <label for="merek-mobil" class="block text-sm font-semibold text-gray-700 mb-1">Merek</label>
                    <select name="merek" id="merek-mobil" class="car-details rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        <option value="">-- Pilih Merek --</option>
                        <option value="toyota">Toyota</option>
                        <option value="honda">Honda</option>
                        <option value="suzuki">Suzuki</option>
                        <option value="bmw">BMW</option>
                    </select>
                </div>

                <!-- Filter Model Mobil (Dependen) -->
                <div>
                    <label for="model-mobil" class=" car-details mb-1">Model</label>
                    <!-- Awalnya disabled, akan diaktifkan oleh JavaScript -->
                    <select name="model" id="model-mobil" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all disabled:opacity-50" disabled>
                        <option value="">-- Pilih Merek Terlebih Dahulu --</option>
                    </select>
                </div>
            </div>

            <!-- Baris Filter 2: Tipe Bodi, Transmisi, Harga -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Filter Tipe Bodi -->
                <div>
                     <label for="tipe-bodi" class="block text-sm font-semibold text-gray-700 mb-1">Tipe Bodi</label>
                     <select name="tipe" id="tipe-bodi" class="car-details rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        <option value="">Semua Tipe</option>
                        <option value="suv">SUV</option>
                        <option value="mpv">MPV</option>
                        <option value="sedan">Sedan</option>
                        <option value="hatchback">Hatchback</option>
                     </select>
                </div>

                <!-- Filter Transmisi -->
                <div>
                     <label for="transmisi" class="block text-sm font-semibold text-gray-700 mb-1">Transmisi</label>
                     <select name="transmisi" id="transmisi" class="car-details rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        <option value="">Semua Transmisi</option>
                        <option value="otomatis">Otomatis</option>
                        <option value="manual">Manual</option>
                     </select>
                </div>

                <!-- Filter Harga -->
                <div>
                    <label for="harga" class="block text-sm font-semibold text-gray-700 mb-1">Rentang Harga</label>
                     <select name="harga" id="harga" class="car-details rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        <option value="">Semua Harga</option>
                        <option value="0-100"> &lt; Rp 100 Juta</option>
                        <option value="100-300">Rp 100 - 300 Juta</option>
                        <option value="300-500">Rp 300 - 500 Juta</option>
                        <option value="500+"> &gt; Rp 500 Juta</option>
                     </select>
                </div>
            </div>

            <!-- Tombol Cari -->
            <div class="pt-4">
                <button type="submit" class="w-full flex items-center justify-center bg-blue-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-300 transform hover:scale-105">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                    Cari Mobil Lainnya
                </button>
            </div>
        </form>
            </div>
        </section>
        <section class="featured-cars container">
            <h2>Pilihan Populer Untuk Anda</h2>
           
            <div class="car-grid">
                <div class="car-card">
                    <img src="raize.jpeg" alt="Toyota Raize">
                    <div class="card-content">
                        <h3>Toyota Raize GR Sport</h3>
                        <p class="car-details">2023 | 15.000 km | Otomatis</p>
                        <div class="card-footer">
                            <p class="price">Rp 245.000.000</p>
                          <a href="detail.raize.html" class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Lihat Detail</a>
                        </div>
                    </div>
                </div>

                <div class="car-card">
                    <img src="brio.jpeg" alt="Honda Brio">
                    <div class="card-content">
                        <h3>Honda Brio Satya E</h3>
                        <p class="car-details">2022 | 25.000 km | Manual</p>
                        <div class="card-footer">
                            <p class="price">Rp 160.000.000</p>
                      <a href="Honda brio.html" class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Lihat Detail</a>
                        </div>
                    </div>
                </div>

                <div class="car-card">
                    <img src="pajero.jpeg" alt="Mitsubishi Pajero">
                    <div class="card-content">
                        <h3>Mitsubishi Pajero Sport</h3>
                        <p class="car-details">2021 | 40.000 km | Otomatis</p>
                        <div class="card-footer">
                            <p class="price">Rp 480.000.000</p>
                          <a href="pajero.html" class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                 <div class="car-card">
                    <img src="ertiga.jpeg" alt="Suzuki Ertiga">
                    <div class="card-content">
                        <h3>Suzuki Ertiga GL</h3>
                        <p class="car-details">2020 | 55.000 km | Manual</p>
                        <div class="card-footer">
                            <p class="price">Rp 195.000.000</p>
                         <a href="Ertiga.html" class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Lihat Detail</a>
                        </div>
                    
                    </div>
                    </div>
                    </div>

                    <div class="car-container"> 
<?php  
if ($result->num_rows > 0) {     
    while ($row = $result->fetch_assoc()) {   
        $photos = explode(",", $row['photos']);
        $foto_pertama = $photos[0];
?>
    <div class="car-card">

        <img src="uploads/<?php echo $foto_pertama; ?>" alt="Foto Mobil" style="width:100%; border-radius:10px;">

        <h3><?php echo $row['brand'] . " " . $row['model']; ?></h3>
        <p>Tahun: <?php echo $row['year']; ?></p>
        <p class="price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
<p class="car-details"><?php echo $row['mileage']; ?> km | <?php echo $row['transmission']; ?></p>
        <a href="https://wa.me/6288289865793?text=Halo,apakah%20%20Mobil%20<?php echo $row['brand'] . " " . $row['model']; ?>%20masih%20tersedia?"  class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Lihat Detail</a>
    </div>
<?php 
    } 
} else {     
    echo "<p style='text-align:center;'>Belum ada mobil yang dijual.</p>"; 
} 
?>
</div>
                </div>
            </div>

   

        <!-- Featured Cars Section -->
        <section id="stok" class="py-16 sm:py-20">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-heading mb-2">Stok Terbaru Kami</h2>
                    <p class="text-gray-600">Unit pilihan yang baru saja tiba di showroom kami.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Car Card 1 -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden group border border-gray-200">
                        <div class="overflow-hidden">
                            <img src="toyota raize.jpeg" alt="SUV biru tosca" class="w-full h-56 object-cover transform group-hover:scale-110 transition-transform duration-500 ease-in-out">
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-xl mb-1">Toyota Raize GR Sport</h3>
                            <p class="text-gray-600 text-sm mb-4">2023 | 15.000 km | Otomatis</p>
                            <p class="text-2xl font-bold text-blue-600 mb-4">Rp 285.000.000</p>
                            <a href="#" class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Coming Soon</a>
                        </div>
                    </div>
                    <!-- Car Card 2 -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden group border border-gray-200">
                         <div class="overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=2070&auto=format&fit=crop" alt="Sedan Hitam" class="w-full h-56 object-cover transform group-hover:scale-110 transition-transform duration-500 ease-in-out">
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-xl mb-1">Mercedes - AMG GT</h3>
                            <p class="text-gray-600 text-sm mb-4">2022 | 21.000 km | Manual</p>
                            <p class="text-2xl font-bold text-blue-600 mb-4">Rp 1.150.000.000</p>
                            <a href="#" class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Coming Soon</a>
                        </div>
                    </div>
                    <!-- Car Card 3 -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden group border border-gray-200">
                         <div class="overflow-hidden">
                           <img src="https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=2070&auto=format&fit=crop" alt="Mobil Sport Merah" class="w-full h-56 object-cover transform group-hover:scale-110 transition-transform duration-500 ease-in-out">
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-xl mb-1">Ferrari F8 Tributo</h3>
                            <p class="text-gray-600 text-sm mb-4">2021 | 8.000 km | Otomatis</p>
                            <p class="text-2xl font-bold text-blue-600 mb-4">Rp 8.500.000.000</p>
                            <a href="#" class="w-full block text-center bg-gray-800 text-white font-semibold py-2 rounded-lg hover:bg-gray-900 transition-colors">Coming Soon</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Us Section -->
        <section class="bg-white py-16 sm:py-20">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-heading mb-2">Mengapa Memilih Platfrom Garasi Impian</h2>
                    <p class="text-gray-600">Kami memberikan lebih dari sekedar mobil.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
                    <div>
                        <div class="bg-blue-100 text-blue-600 rounded-full h-20 w-20 flex items-center justify-center mx-auto mb-4">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <h3 class="font-heading text-xl mb-2">Kualitas Terinspeksi</h3>
                        <p class="text-gray-600">Semua mobil bekas kami telah melewati 170+ titik inspeksi untuk menjamin kualitas terbaik.</p>
                    </div>
                     <div>
                        <div class="bg-blue-100 text-blue-600 rounded-full h-20 w-20 flex items-center justify-center mx-auto mb-4">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01" /></svg>
                        </div>
                        <h3 class="font-heading text-xl mb-2">Harga Transparan</h3>
                        <p class="text-gray-600">Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah harga yang Anda bayar.</p>
                    </div>
                     <div>
                        <div class="bg-blue-100 text-blue-600 rounded-full h-20 w-20 flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>
                        </div>
                        <h3 class="font-heading text-xl mb-2">Proses Cepat & Mudah</h3>
                        <p class="text-gray-600">Tim kami siap membantu Anda melalui setiap langkah, dari pemilihan hingga serah terima.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Test Drive Section -->
        <section id="test-drive" class="bg-blue-600">
            <div class="container mx-auto px-6 py-16 sm:py-20 text-center">
                 <h2 class="text-3xl md:text-4xl font-heading text-white mb-4">Rasakan Langsung Pengalamannya</h2>
                 <p class="text-blue-200 max-w-2xl mx-auto mb-8">Jadwalkan sesi test drive untuk mobil yang Anda minati. Cukup pilih mobilnya, dan biarkan kami yang mengatur sisanya.</p>
                 <a href="testdrive.php" class="bg-white text-blue-600 font-bold px-8 py-3 rounded-full hover:bg-gray-200 transition-transform hover:scale-105 inline-block text-lg shadow-lg">
                    Jadwalkan Test Drive
                </a>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer id="kontak" class="bg-gray-900 text-white">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <h3 class="font-heading text-align mb-4">Garasi Impian</h3>
                    <p class="text-gray-400 max-w-sm">Dealer mobil terpercaya yang menyediakan mobil berkualitas dengan layanan purna jual terbaik. Kunjungi showroom kami untuk pengalaman membeli mobil yang tak terlupakan.</p>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Home</a></li>
                        <li><a href="#stok" class="text-gray-400 hover:text-white">Stok Mobil</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Lokasi Showroom</a></li>
                    </ul>
                </div>
                 <div>
                    <h3 class="font-semibold mb-4">Hubungi Kami</h3>
                    <p class="text-gray-400">Jl. Otomotif Raya No. 1<br>Jakarta Selatan, 12345</p>
                    <p class="text-gray-400 mt-2">Email: <a href="mailto:sales@autoprime.com" class="hover:text-white">sales@autoprime.com</a></p>
                    <p class="text-gray-400">Telepon: <a href="tel:0211234567" class="hover:text-white">(021) 123-4567</a></p>
                </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-500 text-sm">
                <p>&copy; 2025 Garasi Impian. All Rights Reserved.</p>
        <div class="container">
            <p>&copy; 2025 Garasi Impian. Hak Cipta Dilindungi.</p>
        </div>
            </div>
    <script>
// SEARCH FEATURE UNTUK FILTER CARD MOBIL
const searchInput = document.getElementById("searchInput");
const carCards = document.querySelectorAll(".car-card"); // Semua card mobil

searchInput.addEventListener("keyup", function () {
    const keyword = searchInput.value.toLowerCase();

    carCards.forEach(card => {
        const title = card.querySelector("h3").innerText.toLowerCase(); // Nama mobil
        const details = card.querySelector(".car-details").innerText.toLowerCase(); // Tahun, km, transmisi

        // Cek apakah keyword ada di title atau details
        if (title.includes(keyword) || details.includes(keyword)) {
            card.style.display = "block"; // tampilkan
        } else {
            card.style.display = "none"; // sembunyikan
        }
    });
});
</script>

</footer>
</body>
</html>