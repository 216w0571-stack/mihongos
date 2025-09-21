<?php
include "../db.php";

// Usuario y contraseña inicial
$usuario = "admin";
$clave_plana = "12345";

// Encriptar la contraseña
$clave_hash = password_hash($clave_plana, PASSWORD_DEFAULT);

// Verificar si ya existe
$stmt = $conn->prepare("SELECT id FROM admin_users WHERE username=?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    echo "⚠️ El usuario '$usuario' ya existe en la base de datos.";
} else {
    $stmt = $conn->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $usuario, $clave_hash);

    if ($stmt->execute()) {
        echo "✅ Administrador creado correctamente.<br>";
        echo "Usuario: <b>$usuario</b><br>";
        echo "Contraseña: <b>$clave_plana</b><br>";
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();
