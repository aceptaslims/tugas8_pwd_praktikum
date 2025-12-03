<?php
require_once "Tiket.php";
$tiket = new Tiket();
$dataTiket = $tiket->getSemuaTiket();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Tiket Wisata</title>

<style>

    body {
        margin: 0;
        padding: 30px;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #dff1ff, #ffffff);
    }

    h1 {
        text-align: center;
        color: #123;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }

    .container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 25px;
    }

    .card {
        width: 340px;
        background: #fff;
        padding: 20px;
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        transition: .3s;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .kode {
        font-size: 14px;
        color: #666;
        margin-bottom: 5px;
    }

    .nama-tempat {
        font-size: 22px;
        font-weight: bold;
        color: #003366;
        margin-bottom: 10px;
    }

    .jenis {
        background: #eef4ff;
        padding: 6px 12px;
        display: inline-block;
        border-radius: 12px;
        font-size: 14px;
        color: #456;
        margin-bottom: 10px;
    }

    .harga {
        font-size: 18px;
        font-weight: bold;
        color: #2f5;
        margin-bottom: 8px;
    }

    .info {
        color: #444;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .deskripsi {
        font-size: 14px;
        text-align: justify;
        margin-top: 10px;
        color: #333;
        line-height: 1.4;
    }

</style>
</head>
<body>

<h1>🎟 Daftar Tiket Wisata</h1>

<div class="container">

<?php foreach ($dataTiket as $t): ?>
    <div class="card">

        <div class="kode">Kode Tiket: <?= $t['kode_tiket']; ?></div>

        <div class="nama-tempat"><?= $t['nama_tempat']; ?></div>

        <div class="jenis"><?= $t['jenis_tiket']; ?></div>

        <div class="harga">Rp <?= number_format($t['harga'], 0, ',', '.'); ?></div>

        <div class="info">📅 Tanggal: <?= $t['tanggal_kunjungan']; ?></div>
        <div class="info">⏰ Jam Masuk: <?= $t['jam_masuk']; ?></div>
        <div class="info">📍 Lokasi: <?= $t['lokasi']; ?></div>

        <div class="deskripsi">
            <?= $t['deskripsi']; ?>
        </div>
    </div>
<?php endforeach; ?>

</div>

</body>
</html>
