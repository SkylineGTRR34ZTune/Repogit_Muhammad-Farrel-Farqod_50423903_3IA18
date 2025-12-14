<?php
include 'koneksi.php';
// Logika Simpan (Masih Sama)
if (isset($_POST['submit'])) {
    $nama = $_POST['nama_game'];
    $deskripsi = $_POST['deskripsi'];
    $rilis = $_POST['tanggal_rilis'];
    $gambar = $_POST['gambar_url'];
    $genre = isset($_POST['genre']) ? implode(", ", $_POST['genre']) : "";
    
    // Kalau gambar kosong, pakai gambar placeholder lokal (kalau ada) atau biarkan text
    if(empty($gambar)) { $gambar = ""; } 
    
    $query = "INSERT INTO games (nama_game, genre, deskripsi, tanggal_rilis, gambar_url) VALUES ('$nama', '$genre', '$deskripsi', '$rilis', '$gambar')";
    if (mysqli_query($conn, $query)) { echo "<script>alert('Berhasil!'); window.location='index.php';</script>"; }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <h2 style="text-align:center; color: var(--accent); margin-bottom: 20px;">TAMBAH GAME BARU</h2>
        
        <div style="background: var(--bg-card); padding: 30px; border: 1px solid #333; border-radius: 8px;">
            <form method="POST">
                <label>Nama Game:</label>
                <input type="text" name="nama_game" required>

                <label>Genre:</label>
                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px;">
                    <?php 
                    $list = ["Action", "Adventure", "RPG", "Fighting", "Strategy", "Shooter", "Puzzle", "Horror", "Sports", "Simulation", "Open World", "Fps", "PVP", "Racing", "Cooking", "Battle Royale", "Multi-Player"];
                    foreach($list as $g) : ?>
                        <label style="background: #222; padding: 5px 10px; border: 1px solid #444; border-radius: 4px; display: flex; align-items: center; gap: 5px; cursor: pointer;">
                            <input type="checkbox" name="genre[]" value="<?= $g ?>" style="width: auto; margin: 0;"> <?= $g ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <label>Tanggal Rilis:</label>
                <input type="date" name="tanggal_rilis">

                <label>URL Gambar (Link):</label>
                <input type="text" name="gambar_url" placeholder="Contoh: https://...">

                <label>Deskripsi:</label>
                <textarea name="deskripsi" rows="5"></textarea>

                <button type="submit" name="submit" class="btn btn-full" style="background: var(--accent); color: black;">SIMPAN DATABASE</button>
                <br><br>
                <a href="index.php" class="btn btn-full" style="text-align: center; border-color: #555; color: #aaa;">BATAL</a>
            </form>
        </div>
    </div>
</body>
</html>