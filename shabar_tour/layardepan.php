<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shabar Tour & Travel</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: url('omer-f-arslan-W0FhhtnMd8k-unsplash.jpg') center/cover no-repeat fixed; 
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        color: #fff;
    }

    .overlay {
        background: rgba(0,75,0,0.5);
        position: absolute;
        top:0; left:0;
        width:100%; height:100%;
    }

    .container {
        position: relative;
        text-align: center;
        padding: 20px;
        max-width: 600px;
    }

    h1 {
        font-size: 2.4rem;
        margin-bottom: 15px;
        letter-spacing: 1px;
    }

    p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        line-height: 1.4;
    }

    .btn {
        padding: 14px 30px;
        background: #28941c;
        border: none;
        border-radius: 6px;
        color: #fbfbfc;
        font-size: 1.1rem;
        cursor: pointer;
        text-decoration: none;
        transition: 0.3s ease-in-out;
    }

    .btn:hover {
        background: #289482;
        transform: translateY(-2px);
    }

    /* Responsif */
    @media(max-width: 600px) {
        h1 { font-size: 1.8rem; }
        p { font-size: 1rem; }
    }
</style>
</head>
<body>

<div class="overlay"></div>

<div class="container">
    <h1>Selamat Datang di Shabar Tour & Travel</h1>
    <p>
        Melayani perjalanan Haji & Umrah terpercaya, nyaman, dan amanah.  
        Klik tombol di bawah untuk masuk ke sistem manajemen travel Anda.
    </p>

    <a href="menu.php" class="btn">Masuk ke Halaman Utama</a>
</div>

</body>
</html>
