<?php
include "db.php";

// 1️⃣ Recibir datos del formulario
$id_hongo = $_POST['id_hongo'] ?? 0; // 0 = nuevo hongo
$nombre_es = $_POST['nombre_es'] ?? '';
$descripcion_es = $_POST['descripcion_es'] ?? '';
$tipo = $_POST['tipo'] ?? '';
$comestible = $_POST['comestible'] ?? '';
$imagen_actual = $_POST['imagen_actual'] ?? ''; // para edición, portada actual

$portada_subida = isset($_FILES['imagen_portada']) && $_FILES['imagen_portada']['error'] === UPLOAD_ERR_OK;
$imagenes_adicionales = $_FILES['imagenes_adicionales'] ?? null;

// 2️⃣ Si es nuevo hongo
if($id_hongo == 0){
    // Portada
    $imgData = null;
    if($portada_subida){
        $imgData = file_get_contents($_FILES['imagen_portada']['tmp_name']);
    }

    $stmt = $conn->prepare("INSERT INTO hongos (nombre_es, descripcion_es, tipo, comestible, imagen) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $nombre_es, $descripcion_es, $tipo, $comestible, $imgData);
    if($portada_subida) $stmt->send_long_data(4, $imgData);
    $stmt->execute();
    $id_hongo = $conn->insert_id;

} else {
    // 3️⃣ Si es edición
    if($portada_subida){
        $imgData = file_get_contents($_FILES['imagen_portada']['tmp_name']);
        $stmt = $conn->prepare("UPDATE hongos SET nombre_es=?, descripcion_es=?, tipo=?, comestible=?, imagen=? WHERE id_hongo=?");
        $stmt->bind_param("ssssbi", $nombre_es, $descripcion_es, $tipo, $comestible, $imgData, $id_hongo);
        $stmt->send_long_data(4, $imgData);
        $stmt->execute();
    } else {
        // Actualizar solo datos de texto, manteniendo la portada
        $stmt = $conn->prepare("UPDATE hongos SET nombre_es=?, descripcion_es=?, tipo=?, comestible=? WHERE id_hongo=?");
        $stmt->bind_param("ssssi", $nombre_es, $descripcion_es, $tipo, $comestible, $id_hongo);
        $stmt->execute();
    }
}

// 4️⃣ Subir imágenes adicionales (máx 5)
$maxImgs = 5; $cont = 0;
if($imagenes_adicionales){
    foreach($imagenes_adicionales['tmp_name'] as $tmp){
        if($tmp && $cont < $maxImgs){
            $imgData = file_get_contents($tmp);
            $stmt = $conn->prepare("INSERT INTO hongos_imagenes (id_hongo, imagen) VALUES (?, ?)");
            $stmt->bind_param("ib", $id_hongo, $imgData);
            $stmt->send_long_data(1, $imgData);
            $stmt->execute();
            $cont++;
        }
    }
}

// 5️⃣ Redirigir al dashboard o index
header("Location: index.php?mensaje=guardado");
exit;
?>
