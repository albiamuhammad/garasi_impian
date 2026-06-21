<?php
// Koneksi Database
$koneksi = new mysqli("localhost", "root", "", "garasi_impian");

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $mobil = $_POST['mobil'];
    $tanggal = $_POST['tanggal'];
    $catatan = $_POST['catatan'];

    // Simpan ke database
    $stmt = $koneksi->prepare("INSERT INTO testdrive (nama, email, telepon, mobil, tanggal, catatan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nama, $email, $telepon, $mobil, $tanggal, $catatan);
    $stmt->execute();
    $stmt->close();

    // Buat pesan WA
    $pesan = "BOOKING TEST DRIVE%0A";
    $pesan .= "Nama: $nama%0A";
    $pesan .= "Email: $email%0A";
    $pesan .= "Telepon: $telepon%0A";
    $pesan .= "Mobil: $mobil%0A";
    $pesan .= "Tanggal: $tanggal%0A";
    $pesan .= "Catatan: $catatan";

    // Ganti nomor admin sesuai kebutuhan (format internasional tanpa +)
    $nomorAdmin = "6288289865793";

    // Redirect ke WhatsApp
    header("Location: https://wa.me/$nomorAdmin?text=$pesan");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Test Drive</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6f9;
            padding: 20px;
        }
        .box {
            width: 360px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #0077cc;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 6px;
        }
        button:hover { background: #005fa3; }
        .back-button { background: #555; }
        .back-button:hover { background: #333; }
    </style>
</head>
<body>

<div class="box">
    <h2>Booking Test Drive</h2>

    <form method="post">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>No. Telepon / WA</label>
        <input type="text" name="telepon" required>

        <label>Pilih Mobil</label>
        <select name="mobil">
            <option>Toyota Fortuner</option>
            <option>Honda Jazz</option>
            <option>Mitsubishi Xpander</option>
        </select>

        <label>Tanggal Test Drive</label>
        <input type="date" name="tanggal" required>

        <label>Catatan (Opsional)</label>
        <textarea name="catatan" rows="3"></textarea>

        <button type="submit">Kirim Booking</button>
        <button type="button" class="back-button" onclick="window.location.href='menu.php'">Kembali</button>
    </form>
</div>

</body>
</html>
