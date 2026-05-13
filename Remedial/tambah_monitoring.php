<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Monitoring - SmartFlood</title>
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
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* Form Container */
form {
    width: 100%;
    max-width: 500px;
    background: #fff;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* Title */
form::before {
    content: "Tambah Data Monitoring";
    display: block;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #0d6efd;
    margin-bottom: 25px;
}

/* Label Text */
form {
    color: #333;
    font-size: 15px;
    font-weight: 500;
}

/* Input & Textarea */
input[type="text"],
textarea,
input[type="file"] {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
    font-size: 15px;
    transition: 0.3s;
}

/* Focus Effect */
input[type="text"]:focus,
textarea:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 5px rgba(13,110,253,0.3);
}

/* Textarea */
textarea {
    min-height: 120px;
    resize: none;
}

/* File Upload */
input[type="file"] {
    background: #fff;
    cursor: pointer;
}

/* Button */
button {
    width: 100%;
    padding: 14px;
    background: #0d6efd;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #0b5ed7;
}

/* Responsive */
@media (max-width: 600px) {
    form {
        padding: 25px;
    }

    form::before {
        font-size: 24px;
    }
}
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-header">
        <h2>Input Data Baru</h2>
        <p>Silakan isi detail lokasi monitoring banjir</p>
    </div>

    <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" placeholder="Masukkan nama lokasi/wilayah" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Tuliskan keterangan detail kondisi air..."></textarea>
        </div>

        <div class="form-group">
            <label>Unggah Foto</label>
            <input type="file" name="foto" required>
        </div>

        <button type="submit">Simpan Data</button>
        
        <a href="index.php" class="btn-back">← Batal dan Kembali</a>
    </form>
</div>

</body>
</html>