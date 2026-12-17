<?php
include "koneksi.php";

$result = mysqli_query(
    $koneksi,
    "SELECT * FROM mahasiswa ORDER BY id DESC"
);

$pesan = [
    "sukses" => "Data berhasil disimpan",
    "diubah" => "Data berhasil diubah"
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>

    <style>
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
        }

        th {
            background-color: #ddd;
        }
    </style>
</head>

<body>

<h2>Daftar Mahasiswa</h2>

<?php
if (isset($_GET["status"]) &&
    isset($pesan[$_GET["status"]])) {
    echo "<p>" . $pesan[$_GET["status"]] . "</p>";
}
?>

<table>
<tr>
    <th>No</th>
    <th>NIM</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <th>Angkatan</th>
    <th>Email</th>
    <th>Tanggal Lahir</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo $no++; ?></td>

    <td><?php echo htmlspecialchars($row["nim"]); ?></td>

    <td><?php echo htmlspecialchars($row["nama"]); ?></td>

    <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>

    <td><?php echo $row["angkatan"]; ?></td>

    <td><?php echo htmlspecialchars($row["email"]); ?></td>

    <td><?php echo htmlspecialchars($row["tanggal_lahir"]); ?></td>

    <td>
        <a href="form_ubah.php?id=<?php echo $row["id"]; ?>">
            Edit
        </a>
    </td>
</tr>

<?php } ?>

</table>

<p>
    <a href="form_tambah.php">Tambah Data</a>
</p>

</body>
</html>