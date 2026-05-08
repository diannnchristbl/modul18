<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Admin Panel</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.login-card {
    background: white;
    padding: 40px 36px;
    border-radius: 12px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.10);
    width: 340px;
}
.login-card h2 {
    text-align: center;
    margin-bottom: 6px;
    color: #2c3e50;
    font-size: 22px;
}
.login-card p {
    text-align: center;
    color: #888;
    font-size: 13px;
    margin-bottom: 28px;
}
label {
    display: block;
    font-size: 13px;
    color: #444;
    margin-bottom: 6px;
    font-weight: bold;
}
input[type="text"], input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    font-size: 14px;
    margin-bottom: 18px;
    outline: none;
    transition: border 0.2s;
}
input:focus { border-color: #1abc9c; }
button {
    width: 100%;
    padding: 11px;
    background: #1abc9c;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.2s;
}
button:hover { background: #16a085; }
.error {
    background: #fdecea;
    color: #c0392b;
    padding: 9px 12px;
    border-radius: 7px;
    font-size: 13px;
    margin-bottom: 16px;
    text-align: center;
}
</style>
</head>
<body>
<div class="login-card">
    <h2>&#128274; Masuk</h2>
    <p>Silakan login untuk melanjutkan</p>

    <?php if (isset($_GET['error'])): ?>
        <div class="error">Username atau password salah!</div>
    <?php endif; ?>

    <form method="POST" action="proses_login.php">
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required autofocus>
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
