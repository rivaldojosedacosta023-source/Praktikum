<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_praktikum"
);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$query = mysqli_query($koneksi,
    "SELECT * FROM matakuliah
     ORDER BY semester ASC, kode_mk ASC"
);

$nomor = 1;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: lightblue;
        }
    </style>
</head>
<body>

<h2>Data Mata Kuliah</h2>

<table>
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Jenis</th>
        <th>Dosen Pengampu</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?= $nomor++; ?></td>
        <td><?= $data['kode_mk']; ?></td>
        <td><?= $data['nama_mk']; ?></td>
        <td><?= $data['sks']; ?></td>
        <td><?= $data['semester']; ?></td>
        <td><?= $data['jenis']; ?></td>
        <td><?= $data['dosen_pengamp']; ?></td>
    </tr>
    <?php } ?>
</table>

<?php
$total = mysqli_query($koneksi,
    "SELECT SUM(sks) AS total_sks FROM matakuliah"
);

$hasil = mysqli_fetch_assoc($total);
?>

<h3>Total SKS:
<?= $hasil['total_sks']; ?> SKS
</h3>

</body>
</html>