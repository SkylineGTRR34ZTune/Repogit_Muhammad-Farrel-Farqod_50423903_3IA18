<?php
include 'koneksi.php';

$query = "SELECT * FROM games WHERE 1=1";
$keyword = ""; $filter_genre = "";
if (isset($_GET['cari'])) {
    if (!empty($_GET['keyword'])) { $keyword = $_GET['keyword']; $query .= " AND nama_game LIKE '%$keyword%'"; }
    if (!empty($_GET['filter_genre'])) { $filter_genre = $_GET['filter_genre']; $query .= " AND genre LIKE '%$filter_genre%'"; }
}
$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Game Katalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <nav>
            <a href="index.php" class="brand">🎮 GAME KATALOG</a>
            <a href="tambah.php" class="btn">+ Tambah Game</a>
        </nav>

        <div style="background: #141414; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #333;">
            <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <div style="flex: 2;">
                    <input type="text" name="keyword" placeholder="Cari Nama Game..." value="<?= $keyword ?>" style="margin:0;">
                </div>
                <div style="flex: 1;">
                    <select name="filter_genre" style="margin:0;">
                        <option value="">-- Semua Genre --</option>
                        <?php 
                        $list = ["Action", "Adventure", "RPG", "Fighting", "Strategy", "Shooter", "Puzzle", "Horror", "Sports", "Simulation", "Open World", "Fps", "PVP", "Racing", "Cooking", "Battle Royale", "Multi-Player"];
                        foreach($list as $g) { echo "<option value='$g' ".($g==$filter_genre?'selected':'').">$g</option>"; } 
                        ?>
                    </select>
                </div>
                <button type="submit" name="cari" class="btn">Cari</button>
            </form>
        </div>

        <div class="grid-game">
            <?php while($row = mysqli_fetch_assoc($result)) : ?>
                <div class="card">
                    <img src="<?= $row['gambar_url']; ?>" alt="Cover Game">
                    <div class="card-body">
                        <h3><?= $row['nama_game']; ?></h3>
                        <div>
                            <?php 
                            $gs = explode(", ", $row['genre']);
                            $c=0; 
                            foreach($gs as $g){ 
                                if($c<2) echo "<span class='badge'>$g</span>"; 
                                $c++; 
                            } 
                            if(count($gs)>2) echo "<span class='badge'>+".(count($gs)-2)."</span>";
                            ?>
                        </div>
                        <br>
                        <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-full">Lihat Detail</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

</body>
</html>