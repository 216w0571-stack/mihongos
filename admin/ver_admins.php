<?php
include "../db.php";

// Si se pidió resetear contraseña
if (isset($_GET['reset_id'])) {
    $id = intval($_GET['reset_id']);
    $newPass = "admin123";
    $hash = password_hash($newPass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE admin_users SET password=? WHERE id=?");
    $stmt->bind_param("si", $hash, $id);
    $stmt->execute();

    echo "<p style='background:#d4edda;padding:10px;border:1px solid #c3e6cb;color:#155724;'>
            ✅ Contraseña reseteada a <b>$newPass</b> para el usuario con ID $id
          </p>";
}

// Obtener todos los admins
$result = $conn->query("SELECT id, username, password FROM admin_users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Administradores</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        .hash { font-size: 12px; color: #555; word-break: break-all; }
        .btn { padding: 6px 10px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>👤 Lista de Administradores</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Contraseña guardada</th>
            <th>Acción</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td class="hash"><?= htmlspecialchars($row['password']) ?></td>
            <td><a class="btn" href="?reset_id=<?= $row['id'] ?>" onclick="return confirm('¿Seguro que quieres resetear la contraseña de este usuario?')">Resetear</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
