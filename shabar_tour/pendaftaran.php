<?php
include "dbst.php";

// Tambah data
if (isset($_POST['tambah'])) {
    $jamaahID = $_POST['jamaahID'];
    $paketID = $_POST['paketID'];
    $tglDaftar = $_POST['tglDaftar'];
    $statusPendaftaran = $_POST['statusPendaftaran'];

    $sql = "INSERT INTO pendaftaran (jamaahID, paketID, tglDaftar, statusPendaftaran)
            VALUES ('$jamaahID', '$paketID', '$tglDaftar', '$statusPendaftaran')";
    
    $conn->query($sql);
    header("Location: pendaftaran.php");
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM pendaftaran WHERE pendaftaranID='$id'");
    header("Location: pendaftaran.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftaran</title>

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
    <h2>Tambah Pendaftaran</h2>

    <form method="POST">
        <label>Jamaah ID:</label>
        <input type="number" name="jamaahID" required>

        <label>Paket ID:</label>
        <input type="number" name="paketID" required>

        <label>Tanggal Daftar:</label>
        <input type="date" name="tglDaftar" required>

        <label>Status Pendaftaran:</label>
        <select name="statusPendaftaran" required>
            <option value="Menunggu">Menunggu</option>
            <option value="Diterima">Diterima</option>
            <option value="Dibatalkan">Dibatalkan</option>
        </select>

        <button type="submit" name="tambah">Tambah</button>
    </form>
</div>

<div class="card">
    <h2>Data Pendaftaran</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Jamaah ID</th>
            <th>Paket ID</th>
            <th>Tanggal Daftar</th>
            <th>Status Pendaftaran</th>
            <th>Aksi</th>
        </tr>

    <?php
    $data = $conn->query("SELECT * FROM pendaftaran ORDER BY pendaftaranID ASC");

    while ($row = $data->fetch_assoc()) {
    ?>
        <tr>
            <td><?= $row['pendaftaranID'] ?></td>
            <td><?= $row['jamaahID'] ?></td>
            <td><?= $row['paketID'] ?></td>
            <td><?= $row['tglDaftar'] ?></td>
            <td><?= $row['statusPendaftaran'] ?></td>
            <td>
                <a href="pendaftaran_edit.php?id=<?= $row['pendaftaranID'] ?>">Edit</a> |
                <a href="pendaftaran.php?hapus=<?= $row['pendaftaranID'] ?>" onclick="return confirm('Hapus data ini?');">Hapus</a>
            </td>
        </tr>
    <?php } ?>
    </table>
</div>

</body>
</html>
