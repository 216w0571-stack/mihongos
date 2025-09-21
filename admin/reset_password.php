<?php
include "../db.php";

$usuario = "admin";
$nuevaClave = "12345"; // la que quieras
$hash = password_hash($nuevaClave, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE admin_users SET password=? WHERE username=?");
$stmt->bind_param("ss", $hash, $usuario);

if ($stmt->execute()) {
    echo "✅ Contraseña de $usuario actualizada correctamente.<br>";
    echo "Nueva clave: $nuevaClave";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
