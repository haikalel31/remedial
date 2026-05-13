<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM monitoring WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit monitoring - SmartFlood</title>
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
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* Heading */
form::before {
    content: "Edit Data Monitoring";
    display: block;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #0d6efd;
    margin-bottom: 25px;
}

/* Label Style */
label {
    font-weight: bold;
    margin-bottom: 8px;
    display: block;
    color: #333;
}

/* Input & Textarea */
input[type="text"],
input[type="file"],
textarea {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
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
    resize: none;
    min-height: 120px;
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
    
</body>
</html>