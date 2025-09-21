<?php
session_start();
include '../db.php';

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Selección de idioma
if(isset($_POST['lang'])){
    $_SESSION['lang'] = $_POST['lang'];
}
$lang = $_SESSION['lang'] ?? 'es';

$textos_dashboard = [
    'es' => [
        'titulo' => 'Catálogo de Hongos - Administrador',
        'agregar' => '➕ Agregar Hongo',
        'ver_sitio' => '🌐 Ver Sitio',
        'cerrar' => '🚪 Cerrar sesión',
        'registrar_admin' => '➕ Registrar Nuevo Administrador',
        'usuario' => 'Usuario',
        'contrasena' => 'Contraseña',
        'confirmar' => 'Confirmar contraseña',
        'btn_registrar' => 'Registrar Administrador',
        'editar' => '✏ Editar',
        'traducciones' => '🌐 Traducciones',
        'eliminar' => '🗑 Eliminar'
    ],
    'nah' => [
        'titulo' => 'Mikotlalli Tlamahuizton Hongo - Tlakatl',
        'agregar' => '➕ Tlamahual Hongo',
        'ver_sitio' => '🌐 Tiakaj Sitio',
        'cerrar' => '🚪 Tlachiwakaj sesion',
        'registrar_admin' => '➕ Tlamahual Tlakatl Admin',
        'usuario' => 'Tlakatl',
        'contrasena' => 'Sekatl',
        'confirmar' => 'Sekatl Xokoyoya',
        'btn_registrar' => 'Tlamahual Admin',
        'editar' => '✏ Tlamahuaj',
        'traducciones' => '🌐 Tlatskanij',
        'eliminar' => '🗑 Tlamahuaj'
    ]
];

$msg = $_GET['msg'] ?? '';
$reg_msg = "";


// Registrar nuevo admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_admin'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($password !== $confirm) {
        $reg_msg = "❌ Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt2 = $conn->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
        $stmt2->bind_param("ss", $username, $hash);
        if($stmt2->execute()){
            $reg_msg = "✅ Usuario '$username' registrado correctamente.";
        } else {
            $reg_msg = "❌ Error: " . $stmt2->error;
        }
        $stmt2->close();
    }
}

// Eliminar admin
if (isset($_GET['delete_admin'])) {
    $id = (int) $_GET['delete_admin'];
    if ($id === $_SESSION['admin_id']) {
        $mensaje = "⚠️ No puedes eliminar tu propio usuario mientras estés conectado.";
    } else {
        $stmt = $conn->prepare("DELETE FROM admin_users WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) $mensaje = "✅ Administrador eliminado.";
        else $mensaje = "❌ Error: " . $stmt->error;
        $stmt->close();
    }
}

// === CAMBIAR PASSWORD ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM admin_users WHERE id=?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $stmt->bind_result($hash_actual);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current, $hash_actual)) {
        $msg = "❌ Contraseña anterior incorrecta";
    } elseif ($new !== $confirm) {
        $msg = "❌ Las nuevas contraseñas no coinciden";
    } else {
        $new_hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admin_users SET password=? WHERE id=?");
        $stmt->bind_param("si", $new_hash, $_SESSION['admin_id']);
        $stmt->execute();
        $stmt->close();
        $msg = "✅ Contraseña actualizada correctamente";
    }
}
// === TRAER LISTAS ===
$admins = $conn->query("SELECT id, username FROM admin_users ORDER BY id ASC");
$hongos = $conn->query("SELECT * FROM hongos ORDER BY actualizado_at DESC");
$res = $conn->query("SELECT * FROM hongos ORDER BY nombre_es ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador _ Hongos</title>
</head>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 0;
}
header {
    background: #2c3e50;
    color: #fff;
    padding: 20px 0;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
header h1 { margin: 0; font-size: 2rem; }

.top-buttons {
    display: flex;
    justify-content: center;
    margin: 15px 0;
    gap: 15px;
}
.top-buttons a {
    padding: 10px 18px;
    background: #27ae60;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}
.top-buttons a:hover {
    background: #219150;
}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 15px;
}

.card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.card:hover { transform: translateY(-5px); }

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}
.card-content {
    padding: 15px;
}
.card-content h3 {
    margin: 0 0 8px;
    font-size: 1.3rem;
    color: #2c3e50;
}
.card-content p {
    margin: 4px 0;
    font-size: 0.9rem;
    color: #555;
}
.card-actions {
    display: flex;
    justify-content: space-between;
    padding: 10px 15px 15px 15px;
}
.card-actions a {
    flex: 1;
    margin: 0 5px;
    text-align: center;
    padding: 8px 0;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
    font-weight: bold;
    transition: 0.3s;
}
.edit { background: #2980b9; }
.edit:hover { background: #1c5980; }
.translate { background: #8e44ad; }   /* morado */
.translate:hover { background: #6d2d91; }
.delete { background: #c0392b; }
.delete:hover { background: #8a251c; }
.comestible{color:green; font-weight:bold;}
.no-comestible{color:red; font-weight:bold;}

.msg {
    max-width: 1200px;
    margin: 15px auto;
    padding: 12px;
    background: #e8fff0;
    border: 1px solid #b5efc7;
    border-radius: 8px;
    text-align: center;
    font-weight: bold;
    color: #2c662d;
}
</style>
</head>

<body>
<header>
    <h1>Catálogo de Hongos - Administrador</h1>
</header>

<div class="top-buttons">
    <a href="agregar.php">➕ Agregar Hongo</a>
    <a href="../index.php">🌐 Ver Sitio</a>
    <a href="logout.php" style="padding:8px 12px; background:#dc3545; color:white; border-radius:4px; text-decoration:none;">🚪 Cerrar sesión</a>
    <button id="toggleAdminForm" style="padding:10px 18px; background:#28a745; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer;">➕ Agregar Administrador</button>
    <button id="togglePasswordForm" style="padding:10px 18px; background:#28a745; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer;"> 🔑 Cambiar Contraseña</button>
<!-- Botón idioma -->
    <form method="post" style="margin:0;">
        <input type="hidden" name="lang" value="<?= $lang=='es'?'nah':'es' ?>">
        <button type="submit" class="idioma"><?= $lang=='es'?'Nahuatl':'Español' ?></button>
    </form>
</div>

<!-- Formulario oculto para registrar administrador -->
<div id="adminForm" style="display:none; max-width:400px; margin:20px auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <h3 style="text-align:center;">➕ Registrar Nuevo Administrador</h3>
    <?php if ($reg_msg): ?>
        <p style="font-weight:bold; text-align:center; color:<?= strpos($reg_msg,'❌')!==false?'red':'green' ?>;">
            <?= htmlspecialchars($reg_msg) ?>
        </p>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Usuario" required style="width:100%; padding:8px; margin:8px 0;">
        <input type="password" name="password" placeholder="Contraseña" required style="width:100%; padding:8px; margin:8px 0;">
        <input type="password" name="confirm" placeholder="Confirmar contraseña" required style="width:100%; padding:8px; margin:8px 0;">
        <button type="submit" name="registrar_admin" style="width:100%; padding:10px; background:#28a745; color:white; border:none; border-radius:6px; font-weight:bold; cursor:pointer; margin-top:8px;">Registrar Administrador</button>
    </form>
</div>

<!-- Formulario cambiar contraseña -->
<div id="passwordForm" style="display:none; max-width:400px; margin:0 auto 20px auto; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
    <h3 style="text-align:center;">Cambiar Contraseña</h3>
    <form method="post">
        <input type="text" name="username" placeholder="usuario" required>
        <input type="password" name="current_password" placeholder="Contraseña anterior" required>
        <input type="password" name="new_password" placeholder="Nueva contraseña" required>
        <input type="password" name="confirm_password" placeholder="Confirmar nueva contraseña" required>        <button type="submit" name="cambiar_password">Actualizar Contraseña</button>
    </form>
</div>
<?php if($msg): ?>
<div class="msg"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<!-- Tarjeta de Administradores -->
<div class="container">
<?php while($row = $admins->fetch_assoc()): ?>
    <div class="card">
        <div class="card-content">
            <h3><?= htmlspecialchars($row['username']) ?></h3>
            <p><strong>ID:</strong> <?= $row['id'] ?></p>
        </div>
        <div class="card-actions">
            <?php if($row['username'] !== $_SESSION['admin']): ?>
                <a href="?delete_admin=<?= $row['id'] ?>" class="delete" onclick="return confirm('¿Eliminar este administrador?');">🗑 Eliminar</a>
            <?php else: ?>
                <span style="color: #555; font-weight:bold;">Conectado</span>
            <?php endif; ?>
        </div>
    </div>
 <?php endwhile; ?>
</div>

<div class="container">
<?php while($row = $hongos->fetch_assoc()):
    $id = (int)$row['id_hongo'];
    $hongo_trad = $conn->query("SELECT * FROM hongos_traducciones WHERE hongo_id=$id AND lang='$lang'")->fetch_assoc();
    $tipoText = $row['tipo'] == 1 ? '🌱 Cultivo' : '🌳 Silvestre';   
    // Traducción de comestible (0/1 → texto)
    $comestibleText = $row['comestible'] == 1 ? 'Sí, comestible' : 'No, no comestible';

    // Color de comestible
    $colorClass = $row['comestible'] == 1 ? 'comestible-yes' : 'comestible-no';

    // Imagen portada
    $imgSrc = $row['imagen'] ? 'data:image/jpeg;base64,'.base64_encode($row['imagen']) : 'default.jpg';
?>
    <div class="card">
        <img src="/micodat/imagen/<?= htmlspecialchars($row['imagen'] ?: 'default.jpg') ?>" alt="<?= htmlspecialchars($row['nombre_es']) ?>">
        <div class="card-content">
            <h3><?= htmlspecialchars($lang=='es'?$row['nombre_es']:$hongo_trad['nombre'] ?? $row['nombre_es']) ?></h3>
            <p class="<?= $tipoClass ?>"><strong>Tipo:</strong> <?= $tipoText ?></p>
        <p><strong>Comestible:</strong> <span class="<?= $colorClass ?>"><?= htmlspecialchars($row['comestible']) ?></span></p>
    </div>
        <div class="card-actions">
        <a class="edit" href="editar.php?id=<?= (int)$row['id_hongo'] ?>">✏ Editar</a>
            <a class="translate" href="editar_traducciones.php?id=<?= (int)$row['id_hongo'] ?>">🌐 Traducciones</a>
            <a class="delete" href="eliminar.php?id=<?= (int)$row['id_hongo'] ?>" onclick="return confirm('¿Eliminar este hongo?');">🗑 Eliminar</a>
        </div>
     </div>
 <?php endwhile; ?>
</div>

 <script>
 document.getElementById('toggleAdminForm').addEventListener('click', function() {
    const form = document.getElementById('adminForm');
    form.style.display = (form.style.display === 'none') ? 'block' : 'none';
  });
 </script>
</body>
</html>
