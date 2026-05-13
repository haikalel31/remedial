<?php
include 'koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM monitoring");
?>

<style>
        /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body */
body {
    font-family: Arial, sans-serif;
    background: #f4f7fb;
    padding: 30px;
    color: #333;
}

/* Container */
.container {
    max-width: 1100px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* Heading */
h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #0d6efd;
    font-size: 32px;
}

/* Button Tambah */
a {
    text-decoration: none;
}

a[href="tambah_monitoring.php"] {
    display: inline-block;
    margin-bottom: 20px;
    background: #0d6efd;
    color: white;
    padding: 12px 18px;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

a[href="tambah_monitoring.php"]:hover {
    background: #0b5ed7;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
    border-radius: 12px;
    background: white;
}

/* Table Header */
th {
    background: #0d6efd;
    color: white;
    padding: 15px;
    text-align: center;
    font-size: 15px;
}

/* Table Data */
td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    text-align: center;
    vertical-align: middle;
}

/* Hover Row */
tr:hover {
    background: #f8fbff;
}

/* Image */
td img {
    width: 100px;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #ddd;
}

/* Action Buttons */
td a {
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

/* Edit Button */
td a:first-child {
    background: #198754;
    color: white;
    margin-right: 5px;
}

td a:first-child:hover {
    background: #157347;
}

/* Delete Button */
td a:last-child {
    background: #dc3545;
    color: white;
}

td a:last-child:hover {
    background: #bb2d3b;
}

/* Responsive */
@media (max-width: 768px) {
    body {
        padding: 15px;
    }

    .container {
        padding: 20px;
    }

    table {
        font-size: 14px;
    }

    td img {
        width: 80px;
        height: 60px;
    }

    td a {
        display: block;
        margin: 5px 0;
    }
}
    </style>
</head>
<body>
<h2>Data Monitoring</h2>
<a href="tambah_monitoring.php">Tambah Data</a>
<table border="1">
<tr>
    <th>No</th>
    <th>Lokasi</th>
    <th>Deskripsi</th>
    <th>Foto</th>
    <th>Aksi</th>
</tr>
<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['lokasi'] ?></td>
    <td><?= $row['deskripsi'] ?></td>
    <td><img src="uploads/<?= $row['foto'] ?>" width="100"></td>
        <td>
        <a href="edit_monitoring.php?id=<?= $row['id'] ?>">Edit</a>
        <a href="hapus_monitoring.php?id=<?= $row['id'] ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>