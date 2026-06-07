<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>

<style>
body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: #c51212;
    font-family: Arial;
}

.login-box {
    width: 350px;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h2 { text-align: center; }

input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
}

button {
    width: 100%;
    padding: 12px;
    background: #b91c1c;
    color: white;
    border: none;
    border-radius: 6px;
}

/* KHUSUS HALAMAN LOGIN */
.login-page {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* FULL layar */
    margin: 0;
    background: linear-gradient(135deg, #b50f0f, #bf1b1b);
}

/* CARD LOGIN */
.login-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    width: 350px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    text-align: center;
}

</style>

<body>

<div class="login-box">
    <h2>🔐 Dashboard Risk Analysis</h2>

    <?php if(isset($_GET['error'])): ?>
        <p style="color:red;">Username / Password salah!</p>
    <?php endif; ?>

    <form method="POST" action="login_process.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>