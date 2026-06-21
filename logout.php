<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login
echo "<script>alert('Anda berhasil logout!'); window.location='login.html';</script>";
exit;
?>
