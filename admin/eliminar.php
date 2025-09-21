<?php
include "../db.php";
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$host="localhost"; $usuario="root"; $password=""; $bd="micodat";
$conn=new mysqli($host,$usuario,$password,$bd);
if($conn->connect_error) die("❌ Conexión fallida: ".$conn->connect_error);

$id_hongo=$_GET['id']??null;
if(!$id_hongo) die("Hongo no especificado.");

// 1️⃣ Eliminar imágenes adicionales
$conn->query("DELETE FROM hongos_imagenes WHERE id_hongo=$id_hongo");

// 2️⃣ Eliminar el hongo (incluye la portada)
$conn->query("DELETE FROM hongos WHERE id_hongo=$id_hongo");

// 3️⃣ Redirigir con mensaje
header("Location: dashboard.php?msg=Hongo eliminado correctamente");
exit;

// Confirmación
if(isset($_POST['confirmar'])){
    $stmt=$conn->prepare("DELETE FROM hongos WHERE id_hongo=?");
    $stmt->bind_param("i",$id_hongo);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}

// Obtener nombre del hongo
$stmt=$conn->prepare("SELECT nombre_es FROM hongos WHERE id_hongo=?");
$stmt->bind_param("i",$id_hongo);
$stmt->execute();
$result=$stmt->get_result();
$hongo=$result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Eliminar Hongo</title>
<style>
body{font-family:Arial,sans-serif;background:#eef2f3;text-align:center;padding:50px;}
.container{background:#fff;padding:30px;border-radius:10px;display:inline-block;box-shadow:0 3px 12px rgba(0,0,0,0.2);}
button{margin:10px;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;font-weight:bold;}
.si{background:#e74c3c;color:white;} .no{background:#2980b9;color:white;}
.si:hover{background:#c0392b;} .no:hover{background:#1c5980;}
</style>
</head>
<body>
<div class="container">
<h2>⚠️ ¿Deseas eliminar el hongo "<?= htmlspecialchars($hongo['nombre_es']) ?>"?</h2>
<form method="post">
<button type="submit" name="confirmar" class="si">Sí, eliminar</button>
<a href="index.php" class="no">Cancelar</a>
</form>
</div>
</body>
</html>
<?php $conn->close(); ?>
