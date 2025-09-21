<?php
include '../db.php'; // Ajusta la ruta según tu proyecto

// Obtener lista de hongos existentes
$hongos = $conn->query("SELECT id_hongo, nombre_es FROM hongos ORDER BY nombre_es ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Subir imágenes de hongos</title>
<style>
.preview img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    margin: 5px;
    border-radius: 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}
</style>
</head>
<body>
<h2>Subir imágenes de un hongo</h2>

<form action="subir_imagen.php" method="post" enctype="multipart/form-data">
    <label>Seleccionar hongo:</label>
    <select name="id_hongo" required>
        <option value="">--Selecciona un hongo--</option>
        <?php while($row = $hongos->fetch_assoc()): ?>
            <option value="<?= $row['id_hongo'] ?>"><?= htmlspecialchars($row['nombre_es']) ?></option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <label>Seleccionar imágenes:</label>
    <input type="file" name="imagenes[]" multiple accept="image/*" id="imagenes" required>
    <div class="preview" id="preview"></div>
    <br>

    <button type="submit" name="subir">Subir imágenes</button>
</form>

<?php
if(isset($_POST['subir'])){
    $id_hongo = (int)$_POST['id_hongo'];
    
    if(!empty($_FILES['imagenes']['name'][0])){
        foreach($_FILES['imagenes']['name'] as $index => $nombre){
            $tmp = $_FILES['imagenes']['tmp_name'][$index];
            $ruta = "../imagen/" . basename($nombre);

            // Mover archivo a carpeta imagen/
            if(move_uploaded_file($tmp, $ruta)){
                // Insertar en base de datos
                $stmt = $conn->prepare("INSERT INTO hongos_imagenes (id_hongo, imagen) VALUES (?, ?)");
                $stmt->bind_param("is", $id_hongo, $nombre);
                $stmt->execute();
            }
        }
        echo "<p>¡Imágenes subidas correctamente!</p>";
    } else {
        echo "<p>No seleccionaste imágenes.</p>";
    }
}
?>
<form action="subir_imagen.php" method="post" enctype="multipart/form-data">
    <label>Selecciona Hongo:</label>
    <select name="id_hongo">
        <option value="15">Volvariella bombycina</option>
        <option value="22">Pleurotus ostreatus</option>
        <!-- Otros hongos -->
    </select>
    <label>Selecciona imagen:</label>
    <input type="file" name="imagen" accept="image/*" required>
    <button type="submit">Subir Imagen</button>
</form>

<script>
// Vista previa de imágenes antes de subir
document.getElementById('imagenes').addEventListener('change', function(){
    const preview = document.getElementById('preview');
    preview.innerHTML = '';
    for(const file of this.files){
        const reader = new FileReader();
        reader.onload = function(e){
            const img = document.createElement('img');
            img.src = e.target.result;
            preview.appendChild(img);
        }
        reader.readAsDataURL(file);
    }
});
</script>

</body>
</html>
