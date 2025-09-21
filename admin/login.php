<?php
session_start();
include "../db.php";

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM admin_users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
   $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    if ($admin && password_verify($password, $admin['password'])) {
        // Guardamos ID y usuario en sesión
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "❌ Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Administrador</title>
<style>
body{font-family:Arial;background:#f4f4f9;display:flex;justify-content:center;align-items:center;height:100vh;}
.login{background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.2);width:300px;}
input,button{width:100%;padding:10px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
button{background:#27ae60;color:white;border:none;}
button:hover{background:#219150;}
.error{color:red;font-size:0.9em;}
</style>
</head>
<body>
<div class="login">
   <meta charset="UTF-8">
    <title>Login Administrador</title>
</head>
<body>
    <h2>👤 Login Administrador</h2>
    <form method="POST" action="login_process.php">
        <label>Usuario:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
