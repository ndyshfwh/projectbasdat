<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu Utama - Shabar Tour</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: url('omer-f-arslan-W0FhhtnMd8k-unsplash.jpg') center/cover no-repeat fixed;
        height: 100vh;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .overlay {
        background: rgba(0,75,0,0.55);
        position: absolute;
        top:0; left:0;
        width:100%; height:100%;
        z-index: 1;
    }

    .menu-container {
        position: relative;
        z-index: 2;
        text-align: center;
        width: 90%;
        max-width: 900px;
    }

    .title {
        font-size: 2.2rem;
        margin-bottom: 25px;
        font-weight: bold;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .card {
        background: rgba(255,255,255,0.15);
        padding: 18px;
        border-radius: 10px;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255,255,255,0.3);
        transition: 0.3s;
    }

    .card:hover {
        background: rgba(0,120,0,0.35);
        transform: translateY(-3px);
    }

    .card a {
        color: white;
        font-size: 1.2rem;
        text-decoration: none;
        font-weight: bold;
        display: block;
    }

    .back-btn {
        margin-top: 30px;
        display: inline-block;
        padding: 12px 28px;
        background: #1f7a1f;
        border-radius: 6px;
        text-decoration: none;
        color: white;
        font-size: 1.1rem;
    }

    .back-btn:hover {
        background: #289482;
    }
</style>
</head>

<body>

<div class="overlay"></div>

<div class="menu-container">
    <div class="title">Menu Sistem Manajemen Shabar Tour</div>

    <div class="grid">

        <div class="card"><a href="jamaah.php">Data Jamaah</a></div>
        <div class="card"><a href="paket.php">Paket Perjalanan</a></div>
        <div class="card"><a href="pendaftaran.php">Pendaftaran</a></div>

        <div class="card"><a href="pembayaran.php">Pembayaran</a></div>
        <div class="card"><a href="pengurusanvisa.php">Pengurusan Visa</a></div>
        <div class="card"><a href="promosi.php">Promosi</a></div>

        <div class="card"><a href="staff.php">Data Staff</a></div>
        <div class="card"><a href="transportasi.php">Transportasi</a></div>
        <div class="card"><a href="akomodasi.php">Akomodasi</a></div>

    </div>

    <a href="layardepan.php" class="back-btn">Kembali ke Halaman Depan</a>
</div>

</body>
</html>
