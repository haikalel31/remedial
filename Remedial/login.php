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
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px 20px;
}

/* Login Card */
.login-card {
    width: 900px;
    max-width: 100%;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Form Section */
.login-form {
    flex: 1;
    padding: 50px;
}

.login-form h1 {
    font-size: 36px;
    margin-bottom: 30px;
    color: #222;
}

/* Input */
.input-group {
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #444;
}

.input-group input {
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 10px;
    outline: none;
    transition: 0.3s;
}

.input-group input:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 5px rgba(13,110,253,0.4);
}

/* Options */
.options {
    margin-bottom: 20px;
    color: #555;
    font-size: 14px;
}

/* Buttons */
.btn-login,
.btn-google {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

/* Login Button */
.btn-login {
    background: #0d6efd;
    color: white;
    margin-bottom: 15px;
}

.btn-login:hover {
    background: #0b5ed7;
}

/* Google Button */
.btn-google {
    background: white;
    border: 1px solid #ccc;
    color: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
}

.btn-google img {
    width: 20px;
    height: 20px;
}

.btn-google:hover {
    background: #f1f1f1;
}

/* Signup Text */
.signup-text {
    text-align: center;
    color: #555;
}

.signup-text a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: bold;
}

.signup-text a:hover {
    text-decoration: underline;
}

/* Image Section */
.login-image {
    flex: 1;
    background: url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop')
        center/cover no-repeat;
}

/* Responsive */
@media (max-width: 768px) {
    .login-card {
        flex-direction: column;
    }

    .login-image {
        height: 250px;
    }

    .login-form {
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
        <title>Smartflood Sensor - Login</title>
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

    <div class="container">
        <div class="login-card">
            <div class="login-form">
                <h1>Welcome Back!</h1>
                <form id="loginForm" action="proses_login.php" method="POST">
                    <div class="input-group">
                        <label>Nama</label>
                        <input type="text" name="nama" placeholder="Enter your name" required>
                    </div>
                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                    <div class="options">
                        <label><input type="checkbox"> Remember Me</label>
                    </div>
                    <button type="submit" class="btn-login">Login</button>
                    <button type="button" class="btn-google">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="G">Sign in with Google
                    </button>
                </form>
                <p class="signup-text">Don't have an Account? <a href="register.php">Sign up</a></p>
            </div>
            
            <div class="login-image"></div>
        </div>
    </div>
