<?php
session_start();
include "../db.php";

// Solo admins logueados pueden registrar otro admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($password !== $confirm) {
        $mensaje = "❌ Las contraseñas no coinciden.";
    } else {
        // Verificar si usuario ya existe
        $stmt = $conn->prepare("SELECT id FROM admin_users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $mensaje = "❌ El usuario '$username' ya existe.";
        } else {
            // Insertar nuevo admin
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
            $stmt2->bind_param("ss", $username, $hash);
            $stmt2->execute();
            $stmt2->close();
            $mensaje = "✅ Usuario '$username' registrado correctamente.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Administrador</title>
<style>
body { font-family: Arial; background:#f4f4f4; display:flex; justify-content:center; align-items:center; height:100vh; }
form { background:white; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:350px; }
input { width:100%; padding:8px; margin:10px 0; }
button { width:100%; padding:10px; background:#28a745; color:white; border:none; border-radius:4px; cursor:pointer; }
button:hover { background:#218838; }
.mensaje { font-weight:bold; margin:10px 0; }
.mensaje.error { color:red; }
.mensaje.exito { color:green; }
</style>
</head>
<body>
<form method="post">
<h2 style="text-align:center;">➕ Registrar Administrador</h2>
<?php if ($mensaje): ?>
<p class="mensaje <?= strpos($mensaje,'❌')!==false?'error':'exito' ?>"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>
<input type="text" name="username" placeholder="Usuario" required>
<input type="password" name="password" placeholder="Contraseña" required>
<input type="password" name="confirm" placeholder="Confirmar contraseña" required>
<button type="submit">Registrar</button>
</form>
</body>
</html>
