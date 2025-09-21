<?php
session_start();
include "../db.php";

// Asegurarse de que solo admins logueados accedan
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// ----------------- Registro de Administrador -----------------
$reg_msg = "";

// Procesar formulario de registrar admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($password !== $confirm) {
        $reg_msg = "❌ Las contraseñas no coinciden.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM admin_users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $reg_msg = "❌ El usuario '$username' ya existe.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
            $stmt2->bind_param("ss", $username, $hash);
            $stmt2->execute();
            $stmt2->close();
            $reg_msg = "✅ Usuario '$username' registrado correctamente.";
        }

        $stmt->close();
    }
}

// ----------------- Eliminar admin -----------------
$mensaje = "";
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // Evitar que se borre a sí mismo
    if ($id === $_SESSION['admin_id']) {
        $mensaje = "⚠️ No puedes eliminar tu propio usuario mientras estés conectado.";
    } else {
        $stmt = $conn->prepare("DELETE FROM admin_users WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $mensaje = "✅ Administrador eliminado.";
        } else {
            $mensaje = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id === $_SESSION['admin_id']) {
        $msg = "⚠️ No puedes eliminar tu propio usuario";
    } else {
        $stmt = $conn->prepare("DELETE FROM admin_users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $msg = "✅ Administrador eliminado";
    }

// Traer todos los admins
$result = $conn->query("SELECT id, username FROM admin_users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Administradores</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        h2 { text-align:center; }
        table { border-collapse: collapse; width: 60%; margin: 20px auto; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
        a.btn { padding: 4px 8px; border-radius: 4px; text-decoration: none; }
        a.eliminar { background: red; color: white; }
        .top-buttons { text-align:center; margin-bottom:20px; }
        .top-buttons button { padding:10px 18px; background:#28a745; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold; }
        #adminForm { display:none; max-width:400px; margin:0 auto 20px auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        #adminForm input { width:100%; padding:8px; margin:8px 0; }
        #adminForm button { width:100%; padding:10px; background:#28a745; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer; margin-top:8px; }
        .mensaje { text-align:center; font-weight:bold; margin-bottom:20px; color:green; }
        .mensaje.error { color:red; }
    </style>
</head>
<body>

<h2>Gestionar Administradores</h2>

<div class="top-buttons">
    <button id="toggleAdminForm">➕ Agregar Administrador</button>
</div>

<!-- Formulario oculto para registrar administrador -->
<div id="adminForm">
    <h3 style="text-align:center;">Registrar Nuevo Administrador</h3>
    <?php if ($reg_msg): ?>
        <p class="mensaje <?= strpos($reg_msg,'❌')!==false?'error':'' ?>"><?= htmlspecialchars($reg_msg) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="password" name="confirm" placeholder="Confirmar contraseña" required>
        <button type="submit" name="registrar_admin">Registrar Administrador</button>
    </form>
</div>

<?php if (!empty($mensaje)): ?>
    <p class="mensaje <?= strpos($mensaje,'❌')!==false?'error':'' ?>"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<table>
    <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Acciones</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['username']) ?></td>
        <td>
            <?php if ($row['id'] !== $_SESSION['admin_id']): ?>
                <a href="gestionar_admins.php?delete=<?= $row['id'] ?>" class="btn eliminar" onclick="return confirm('¿Seguro que quieres eliminar este administrador?');">Eliminar</a>
            <?php else: ?>
                (Conectado)
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
document.getElementById('toggleAdminForm').addEventListener('click', function() {
    const form = document.getElementById('adminForm');
    form.style.display = (form.style.display === 'none') ? 'block' : 'none';
});
</script>

</body>
</html>
