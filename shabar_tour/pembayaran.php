<?php
include "dbst.php";

// Tambah data
if (isset($_POST['tambah'])) {
    $jamaahID = $_POST['jamaahID'];
    $paketID = $_POST['paketID'];
    $tglBayar = $_POST['tglBayar'];
    $jumlahBayar = $_POST['jumlahBayar'];
    $metodeBayar = $_POST['metodeBayar'];
    $statusBayar = $_POST['statusBayar'];

    $sql = "INSERT INTO pembayaran (jamaahID, paketID, tglBayar, jumlahBayar, metodeBayar, statusBayar)
            VALUES ('$jamaahID', '$paketID', '$tglBayar', '$jumlahBayar', '$metodeBayar', '$statusBayar')";
    
    $conn->query($sql);
    header("Location: pembayaran.php");
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM pembayaran WHERE pembayaranID='$id'");
    header("Location: pembayaran.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pembayaran</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        h2 { margin-top: 0; }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 6px 0 15px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }
        th {
            background: #2563eb;
            color: white;
            padding: 12px;
        }
        td {
            background: white;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover td {
            background: #f1f5f9;
        }
        a {
            color: #2563eb;
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
    </style>

</head>
<body>

<div class="card">
    <h2>Tambah Pembayaran</h2>

    <form method="POST">
        <label>Jamaah ID:</label>
        <input type="number" name="jamaahID" required>

        <label>Paket ID:</label>
        <input type="number" name="paketID" required>

        <label>Tanggal Bayar:</label>
        <input type="date" name="tglBayar" required>

        <label>Jumlah Bayar:</label>
        <input type="number" name="jumlahBayar" required>

        <label>Metode Bayar:</label>
        <select name="metodeBayar" required>
            <option value="Transfer">Transfer</option>
            <option value="Tunai">Tunai</option>
            <option value="Kartu Kredit">Kartu Kredit</option>
            <option value="E-Wallet">E-Wallet</option>
        </select>

        <label>Status Bayar:</label>
        <select name="statusBayar" required>
            <option value="Belum Lunas">Belum Lunas</option>
            <option value="Lunas">Lunas</option>
        </select>

        <button type="submit" name="tambah">Tambah</button>
    </form>
</div>

<div class="card">
    <h2>Data Pembayaran</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Jamaah ID</th>
            <th>Paket ID</th>
            <th>Tanggal Bayar</th>
            <th>Jumlah Bayar</th>
            <th>Metode Bayar</th>
            <th>Status Bayar</th>
            <th>Aksi</th>
        </tr>

    <?php
    $data = $conn->query("SELECT * FROM pembayaran ORDER BY pembayaranID ASC");

    while ($row = $data->fetch_assoc()) {
    ?>
        <tr>
            <td><?= $row['pembayaranID'] ?></td>
            <td><?= $row['jamaahID'] ?></td>
            <td><?= $row['paketID'] ?></td>
            <td><?= $row['tglBayar'] ?></td>
            <td><?= $row['jumlahBayar'] ?></td>
            <td><?= $row['metodeBayar'] ?></td>
            <td><?= $row['statusBayar'] ?></td>
            <td>
                <a href="pembayaran_edit.php?id=<?= $row['pembayaranID'] ?>">Edit</a> |
                <a href="pembayaran.php?hapus=<?= $row['pembayaranID'] ?>" onclick="return confirm('Hapus data ini?');">Hapus</a>
            </td>
        </tr>
    <?php } ?>
    </table>
</div>

</body>
</html>
