<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data berdasarkan ID
    $query = "DELETE FROM games WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Game berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Jika orang iseng buka file ini tanpa ID, lempar ke index
    header("Location: index.php");
}
?>