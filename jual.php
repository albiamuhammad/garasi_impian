<?php
// Mulai session
session_start();

// Koneksi Database
$koneksi = new mysqli("localhost", "root", "", "garasi_impian");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari form
    $brand        = $_POST['brand'];
    $model        = $_POST['model'];
    $year         = $_POST['year'];
    $price        = $_POST['price'];
    $transmission = $_POST['transmission'];
    $fuel         = $_POST['fuel'];
    $mileage      = $_POST['mileage'];
    $color        = $_POST['color'];
    $description  = $_POST['description'];
    $seller_name  = $_POST['seller_name'];
    $phone        = $_POST['phone'];

    // *************** UPLOAD FOTO *************** //
    $foto_names = [];

    if (!empty($_FILES['photos']['name'][0])) {
        $total_files = count($_FILES['photos']['name']);

        // Loop semua file yang diupload
        for ($i = 0; $i < $total_files; $i++) {

            $file_name = $_FILES['photos']['name'][$i];
            $tmp_name  = $_FILES['photos']['tmp_name'][$i];

            // Buat nama unik
            $new_file_name = time() . "_" . $file_name;

            // Path upload
            $upload_path = "uploads/" . $new_file_name;

            // Upload file
            if (move_uploaded_file($tmp_name, $upload_path)) {
                $foto_names[] = $new_file_name;
            }
        }

    }

    // Convert array foto ke string (dipisah koma)
    $foto_final = implode(",", $foto_names);

    // *************** SIMPAN KE DATABASE *************** //
    $query = "INSERT INTO jual_mobil 
            (brand, model, year, price, transmission, fuel, mileage, color, description, photos, seller_name, phone) 
            VALUES 
            ('$brand', '$model', '$year', '$price', '$transmission', '$fuel', '$mileage', '$color', '$description', '$foto_final', '$seller_name', '$phone')";

    if ($koneksi->query($query) === TRUE) {
        echo "<script>alert('Data mobil berhasil diposting!'); window.location='menu.php';</script>";
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
}
?>
