<?php
// Menyimpan biodata dalam array
$biodata = [
    'nama' => 'Laili Romadona',
    'hobi' => 'Nonton Drakor',
    'nomor_hp' => '0812-3456-7890',
    'alamat' => 'Jl. Kangenan Gg2',
    'tanggal_lahir' => '10-10-2006',
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #333;
        }
        .biodata {
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 5px;
            background-color: #f9f9f9;
            max-width: 400px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h1>Biodata Sederhana</h1>
<div class="biodata">
    <img src="page/abang.jpg" alt="Gambar Profil" width="150" height="150">
    <table>
        <tr>
            <th>Informasi</th>
            <th>Detail</th>
        </tr>
        <tr>
            <td>Nama</td>
            <td><?php echo $biodata['nama']; ?></td>
        </tr>
        <tr>
            <td>Hobi</td>
            <td><?php echo $biodata['hobi']; ?></td>
        </tr>
        <tr>
            <td>Nomor HP</td>
            <td><?php echo $biodata['nomor_hp']; ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?php echo $biodata['alamat']; ?></td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td><?php echo $biodata['tanggal_lahir']; ?></td>
        </tr>
    </table>
</div>

</body>
</html>