<?php
include 'koneksi.php';

// 1. Ambil ID & Data Lama
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM games WHERE id=$id");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ada, kembalikan ke home
if (!$data) { header("Location: index.php"); exit; }

// Pecah genre lama menjadi array agar bisa dicek satu-satu
$genre_lama = explode(", ", $data['genre']);

// 2. Logika Update Data
if (isset($_POST['update'])) {
    $nama = $_POST['nama_game'];
    $deskripsi = $_POST['deskripsi'];
    $rilis = $_POST['tanggal_rilis'];
    $gambar = $_POST['gambar_url'];
    
    // Gabungkan genre baru menjadi string
    $genre_baru = isset($_POST['genre']) ? implode(", ", $_POST['genre']) : "";
    
    // Jika gambar kosong, isi string kosong saja
    if(empty($gambar)) { $gambar = ""; }

    $q_update = "UPDATE games SET 
                 nama_game = '$nama',
                 genre = '$genre_baru',
                 deskripsi = '$deskripsi',
                 tanggal_rilis = '$rilis',
                 gambar_url = '$gambar'
                 WHERE id = $id";
    
    if (mysqli_query($conn, $q_update)) {
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='detail.php?id=$id';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <h2 style="text-align:center; color: var(--accent); margin-bottom: 20px;">EDIT DATA GAME</h2>
        
        <div style="background: var(--bg-card); padding: 30px; border: 1px solid #333; border-radius: 8px;">
            <form method="POST">
                
                <label>Nama Game:</label>
                <input type="text" name="nama_game" value="<?= $data['nama_game'] ?>" required>

                <label>Genre:</label>
                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 15px;">
                    <?php 
                    $list_genre = ["Action", "Adventure", "RPG", "Fighting", "Strategy", "Shooter", "Puzzle", "Horror", "Sports", "Simulation", "Open World", "Fps", "PVP", "Racing", "Cooking", "Battle Royale", "Multi-Player"];
                    foreach($list_genre as $g) : 
                        // Cek apakah genre ini ada di data lama? Kalau ya, tambah 'checked'
                        $cek = in_array($g, $genre_lama) ? "checked" : "";
                    ?>
                        <label style="background: #222; padding: 5px 10px; border: 1px solid #444; border-radius: 4px; display: flex; align-items: center; gap: 5px; cursor: pointer;">
                            <input type="checkbox" name="genre[]" value="<?= $g ?>" style="width: auto; margin: 0;" <?= $cek ?>> 
                            <?= $g ?>
                        </label>
                    <?php endforeach; ?>
                </div>

                <label>Tanggal Rilis:</label>
                <input type="date" name="tanggal_rilis" value="<?= $data['tanggal_rilis'] ?>">

                <label>URL Gambar:</label>
                <input type="text" name="gambar_url" value="<?= $data['gambar_url'] ?>">

                <label>Deskripsi:</label>
                <textarea name="deskripsi" rows="5"><?= $data['deskripsi'] ?></textarea>

                <button type="submit" name="update" class="btn btn-full" style="background: var(--accent); color: black;">SIMPAN PERUBAHAN</button>
                <br><br>
                <a href="detail.php?id=<?= $id ?>" class="btn btn-full" style="text-align: center; border-color: #555; color: #aaa;">BATAL</a>
            
            </form>
        </div>
    </div>
</body>
</html>