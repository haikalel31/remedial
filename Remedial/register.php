<!DOCTYPE html>
<html lang="id">
    <style>
        /* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Body */
body {
    background: #f4f7fb;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* Navbar */
.navbar {
    width: 100%;
    padding: 18px 50px;
    background: #0d6efd;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo-text {
    color: white;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
}

.nav-links a {
    margin-left: 20px;
    text-decoration: none;
    color: white;
    font-weight: 500;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #dbe9ff;
}

/* Container */
.container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
}

/* Card */
.card {
    width: 900px;
    max-width: 100%;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Left Side */
.card-content {
    flex: 1;
    padding: 50px;
}

.title {
    font-size: 36px;
    margin-bottom: 30px;
    color: #222;
}

/* Form */
.input-field {
    margin-bottom: 20px;
}

.input-field label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #444;
}

.input-field input {
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 10px;
    outline: none;
    transition: 0.3s;
}

.input-field input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 5px rgba(13,110,253,0.4);
}

/* Checkbox */
.checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
    font-size: 14px;
    color: #555;
}

/* Button */
.btn-signup {
    width: 100%;
    padding: 14px;
    background: #0d6efd;
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.btn-signup:hover {
    background: #0b5ed7;
}

/* Footer Link */
.footer-link {
    margin-top: 20px;
    text-align: center;
    color: #555;
}

.footer-link a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: bold;
}

.footer-link a:hover {
    text-decoration: underline;
}

/* Right Side Image */
.card-image {
    flex: 1;
    background: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1200&auto=format&fit=crop')
        center/cover no-repeat;
}

/* Responsive */
@media (max-width: 768px) {
    .card {
        flex-direction: column;
    }

    .card-image {
        height: 250px;
    }

    .card-content {
        padding: 30px;
    }

    .navbar {
        padding: 15px 20px;
    }
}
    </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kolaborasa - Sign Up</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
          <a href="1. Landing Page.html" class="logo-text">SmartFlood Sensor</a>
        </div>
        <div class="nav-links">
            <a href="2. Login Page.html">Login</a>
            <a href="3.Signup Page.html">Sign Up</a>
        </div>
    </nav>

    <main class="container">
        <div class="card">
            <div class="card-content">
                <h1 class="title">Get Started</h1>
                <form id="signupForm" action="proses_signup.php" method="POST">
                    <div class="input-field">
                        <label>Nama</label>
                        <input type="text" name="nama" placeholder="Enter your name" required>
                    </div>
                    <div class="input-field">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter your Email" required>
                    </div>
                    <div class="input-field">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter Password" required>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">I agree to the terms & policy</label>
                    </div>
                    <button type="submit" class="btn-signup">Sign Up</button>
                </form>
                <p class="footer-link">Have an Account? <a href="login.php">Sign In</a></p>
            </div>
            
            <div class="card-image"></div>
        </div>
    </main>
