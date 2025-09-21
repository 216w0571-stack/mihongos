<?php
include "../db.php"; // conexión a tu base de datos

// Usuario y contraseña que quieras registrar
$usuario = "admin";
$clave_plana = "12345";

// Encriptar contraseña
$clave_hash = password_hash($clave_plana, PASSWORD_DEFAULT);

// Insertar en la tabla
$stmt = $conn->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $usuario, $clave_hash);

if ($stmt->execute()) {
    echo "✅ Administrador creado correctamente.<br>";
    echo "Usuario: $usuario<br>";
    echo "Contraseña: $clave_plana<br>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
