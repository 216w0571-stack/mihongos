<?php
include "../db.php";
session_start();

// Verificar que el admin haya iniciado sesión
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$mensaje = "";

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['actual'] ?? '';
    $nueva = $_POST['nueva'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    $username = $_SESSION['admin'];

    // Traer contraseña actual de la BD
    $stmt = $conn->prepare("SELECT password FROM admin_users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($hashGuardado);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current, $hash_actual)) {
    $pass_msg = "❌ Contraseña anterior incorrecta";
} elseif ($new !== $confirm) {
    $pass_msg = "❌ Las nuevas contraseñas no coinciden";
} else {
    // Hashear la nueva contraseña
    $new_hash = password_hash($new, PASSWORD_DEFAULT);

    // Actualizar la base de datos
    $stmt = $conn->prepare("UPDATE admin_users SET password=? WHERE id=?");
    $stmt->bind_param("si", $new_hash, $_SESSION['admin_id']);
    $stmt->execute();
    $stmt->close();

    $pass_msg = "✅ Contraseña actualizada correctamente";
}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 400px; margin: auto; }
        input { display: block; width: 100%; margin: 10px 0; padding: 8px; }
        button { background: #007bff; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .msg { margin: 10px 0; font-weight: bold; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">🔑 Cambiar Contraseña</h2>
    <?php if ($mensaje): ?>
        <p class="msg"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Contraseña actual:</label>
        <input type="password" name="actual" required>
        <label>Nueva contraseña:</label>
        <input type="password" name="nueva" required>
        <label>Confirmar nueva contraseña:</label>
        <input type="password" name="confirmar" required>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>
