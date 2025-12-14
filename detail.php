<?php
include 'koneksi.php';
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM games WHERE id=$id");
$game = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <nav>
            <a href="index.php" class="brand">KEMBALI KE HOME</a>
        </nav>

        <div class="detail-layout">
            <div class="detail-left">
                <img src="<?= $game['gambar_url']; ?>" class="detail-img-full" alt="Cover">
                <br><br>
                <a href="edit.php?id=<?= $id ?>" class="btn btn-full">EDIT GAME</a>
                <br>
                <a href="hapus.php?id=<?= $id ?>" class="btn btn-full btn-danger" onclick="return confirm('Hapus permanen?')">HAPUS GAME</a>
            </div>

            <div class="detail-right">
                <h1 style="font-size: 40px; color: var(--accent); margin-bottom: 10px;"><?= $game['nama_game']; ?></h1>
                <hr style="border: 0; border-top: 1px solid #333; margin: 20px 0;">
                
                <p><strong>GENRE:</strong></p>
                <p>
                    <?php foreach(explode(", ", $game['genre']) as $g) echo "<span class='badge' style='font-size:14px; padding: 5px 10px;'>$g</span>"; ?>
                </p>
                <br>
                
                <p><strong>TANGGAL RILIS:</strong></p>
                <p><?= $game['tanggal_rilis']; ?></p>
                <br>

                <p><strong>SINOPSIS / DESKRIPSI:</strong></p>
                <div style="background: #0f0f0f; padding: 20px; border-radius: 5px; border-left: 4px solid var(--accent); line-height: 1.6;">
                    <?= nl2br($game['deskripsi']); ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>