<?php
session_start();
include "../db.php";

// Verificar sesión de administrador
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Obtener ID del admin a editar
$id = $_GET['id'] ?? null;
if (!$id) {
    die("⚠️ ID de administrador no especificado.");
}

// Buscar datos del administrador
$stmt = $conn->prepare("SELECT id, username FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();
$stmt->close();

if (!$admin) {
    die("⚠️ Administrador no encontrado.");
}

$mensaje = "";

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['username']);
    $clave_plana = $_POST['password'];

    if (!empty($usuario)) {
        if (!empty($clave_plana)) {
            // Encriptar la nueva contraseña
            $clave_hash = password_hash($clave_plana, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admin_users SET username=?, password=? WHERE id=?");
            $stmt->bind_param("ssi", $usuario, $clave_hash, $id);
        } else {
            // Solo cambiar el nombre de usuario
            $stmt = $conn->prepare("UPDATE admin_users SET username=? WHERE id=?");
            $stmt->bind_param("si", $usuario, $id);
        }

        if ($stmt->execute()) {
            $mensaje = "✅ Administrador actualizado correctamente.";
        } else {
            $mensaje = "❌ Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $mensaje = "⚠️ El usuario no puede estar vacío.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Administrador</title>
</head>
<body>
    <h2>Editar Administrador</h2>

    <?php if (!empty($mensaje)): ?>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Usuario:</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required><br><br>

        <label>Nueva contraseña (opcional):</label><br>
        <input type="password" name="password"><br>
        <small>Déjalo vacío si no quieres cambiar la contraseña.</small><br><br>

        <button type="submit">Guardar cambios</button>
    </form>

    <br>
    <a href="gestionar_admins.php">⬅ Volver a la gestión</a>
</body>
</html>
