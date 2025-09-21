<?php
include 'db.php';

// 🌐 Manejo de Idiomas
$lang = $_GET['lang'] ?? 'es';
if(!in_array($lang, ['es','nah'])) $lang = 'es'; // seguridad

$t = require __DIR__ . "/lang/$lang.php";


// Configuración de paginación
$por_pagina = 9;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina > 1) ? ($pagina - 1) * $por_pagina : 0;

// Filtros y búsqueda
$tipoFiltro = $_GET['tipo'] ?? '';
$comestibleFiltro = $_GET['comestible'] ?? '';
$busqueda = $_GET['buscar'] ?? '';

$where = " WHERE 1 ";
if($tipoFiltro) $where .= " AND tipo = '". $conn->real_escape_string($tipoFiltro) ."'";
if($comestibleFiltro) $where .= " AND comestible = '". $conn->real_escape_string($comestibleFiltro) ."'";
if($busqueda) $where .= " AND nombre_es LIKE '%". $conn->real_escape_string($busqueda) ."%'";

// Total hongos para paginación
$totalRes = $conn->query("SELECT COUNT(*) as total FROM hongos $where")->fetch_assoc();
$total = $totalRes['total'];
$total_paginas = ceil($total / $por_pagina);

// Consulta principal
$query = "SELECT * FROM hongos $where ORDER BY actualizado_at DESC LIMIT $inicio, $por_pagina";
$res = $conn->query($query);

// Obtener tipos únicos
$tipos = $conn->query("SELECT DISTINCT tipo FROM hongos")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Catálogo Profesional de Hongos</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#f4f4f9;color:#333;}
header{background:#27ae60;color:#fff;padding:25px;text-align:center;}
header h1{margin:0;font-size:2.2rem;}
.filters{max-width:1200px;margin:20px auto;display:flex;gap:10px;flex-wrap:wrap;justify-content:center;}
.filters select, .filters input, .filters button{padding:10px 15px;border-radius:6px;border:1px solid #ccc;cursor:pointer;font-size:0.95rem;}
.filters button{background:#27ae60;color:#fff;border:none;}
.filters button:hover{background:#219150;}
.container{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:25px;padding:0 15px;}
.card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.1);transition:transform 0.3s, box-shadow 0.3s;}
.card:hover{transform:translateY(-5px);box-shadow:0 8px 20px rgba(0,0,0,0.15);}
.card img {display: block;width: 100%;height: 200px;object-fit: cover;border-radius: 8px;}
.card:hover img{transform:scale(1.05);}
.card-content{padding:15px;}
.card-content h3{margin:0 0 8px;color:#2c3e50;}
.card-content p{margin:4px 0;font-size:0.9rem;color:#555;}
.card-content a{display:inline-block;margin-top:10px;padding:8px 12px;background:#2980b9;color:#fff;text-decoration:none;border-radius:6px;transition:0.3s;}
.card-content a:hover{background:#1c5980;}
.pagination{max-width:1200px;margin:30px auto;text-align:center;}
.pagination a{margin:0 5px;padding:8px 12px;background:#27ae60;color:#fff;text-decoration:none;border-radius:6px;transition:0.3s;}
.pagination a:hover{background:#219150;}
.pagination span{margin:0 5px;padding:8px 12px;border-radius:6px;background:#ccc;color:#333;}
.hongo-card {width: 250px;border-radius: 8px;overflow: hidden;box-shadow: 0 2px 8px rgba(0,0,0,0.2);margin: 10px;display: inline-block;vertical-align: top;}
.hongo-card img {width: 100%;height: 180px;object-fit: cover;}
.hongo-info {padding: 10px;background-color: #f5f5f5;text-align: center;}
.hongo-info p {font-size: 14px;color: #333;height: 60px;overflow: hidden;}
.btn-ver {padding: 5px 15px;background-color: #3498db;color: white;border: none;border-radius: 5px;cursor: pointer;}
.hongo-info p {display: -webkit-box;-webkit-line-clamp: 3;-webkit-box-orient: vertical;overflow: hidden;}
.btn-ver:hover {background-color: #2980b9;}
.btn-volver {padding: 5px 15px;background-color: #e74c3c;color: white;border: none;border-radius: 5px;cursor: pointer;text-decoration: none; display: inline-block;}
.btn-volver:hover {background-color: #c0392b;}
</style>
</head>
<body>

<header>
    <h1><?= htmlspecialchars($t['title']) ?></h1>
</header>

<div class="top-buttons">
    <a href="admin/admin_login_prompt.php" style="padding:8px 12px; background:#007bff; color:white; border-radius:4px; text-decoration:none;"><?= htmlspecialchars($t['back_admin'] ?? 'Volver a Administrador') ?></a>
</div>

<!-- Botón de cambio de idioma -->
<form method="get" style="display:inline;">
    <?php foreach($_GET as $key=>$value){ if($key!=='lang'){ ?>
        <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
    <?php }} ?>
    <input type="hidden" name="lang" value="<?= $lang==='es' ? 'nah' : 'es' ?>">
    <button type="submit" class="lang-btn"><?= $t['lang_btn'] ?></button>
</form>

<!-- Sección Biografía del Profesor -->
<section style="max-width:800px;margin:40px auto;padding:20px;background:#fff;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
<h2 style="text-align:center;color:#2c3e50;margin-bottom:20px;"><?= htmlspecialchars($t['bio_prof'] ?? 'Biografía del Profesor') ?></h2>    
    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:20px;justify-content:center;">
        <img src="imagen/profesor.jpg" alt="<?= htmlspecialchars($t['bio_prof'] ?? 'Profesor') ?>" style="width:180px;height:180px;object-fit:cover;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.2);">
        <p style="flex:1;min-width:250px;font-size:1rem;color:#555;text-align:justify;">
            <?= htmlspecialchars($t['about_prof'] ?? 'El Profesor Levi Hernandez Huerta es un especialista en Ingeniería en Forestación, dedicado a la enseñanza y conservación de los recursos forestales...') ?>
        </p>
    </div>
</section>

<div class="filters">
<form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
<input placeholder="<?= htmlspecialchars($t['search'] ?? 'Buscar...') ?>">    <select name="tipo">
         <option value=""><?= htmlspecialchars($t['all_types'] ?? 'Todos los tipos') ?></option>
        <?php foreach($tipos as $tipo): 
    $key = $tipo['tipo']; 
?>
    <option value="<?= htmlspecialchars($key) ?>" <?= $tipoFiltro==$key ? 'selected' : '' ?>>
        <?= htmlspecialchars($t['type_names'][$key] ?? $key) ?>
    </option>
<?php endforeach; ?>
        <div class="lang-switch">
</div>
    </select>
    <select name="comestible">
         <option value=""><?= htmlspecialchars($t['all']) ?></option>
        <option value="Sí" <?= $comestibleFiltro=='Sí'?'selected':'' ?>><?= htmlspecialchars($t['edible']) ?></option>
        <option value="No" <?= $comestibleFiltro=='No'?'selected':'' ?>><?= htmlspecialchars($t['not_edible']) ?></option>
    </select>
     <input type="hidden" name="lang" value="<?= $lang ?>">
<button type="submit"><?= htmlspecialchars($t['filter'] ?? 'Filtrar') ?></button>
</form>
</div>

<div class="container">
<?php while($row = $res->fetch_assoc()): ?>

    <div class="card">
        <img src="imagen/<?= htmlspecialchars($row['imagen'] ?: 'default.jpg') ?>" alt="<?= htmlspecialchars($row['nombre_es']) ?>">
        <div class="card-content">
           <h3>
<?= htmlspecialchars($lang === 'es' ? $row['nombre_es'] : ($row['nombre_nah'] ?? $row['nombre_es'])) ?>
</h3>

           <!-- Tipo -->
<p><strong><?= htmlspecialchars($t['type_label']) ?>:</strong> 
<?php
$tipo = trim($row['tipo'] ?? '');
if(isset($t['type_names'][$tipo])) {
    $color = $tipo === '0' ? 'green' : ($tipo === '1' ? 'blue' : 'gray');
    echo '<span style="color:'.$color.';">';
    echo ($tipo === '0' ? '🌳 ' : '🌱 ') . htmlspecialchars($t['type_names'][$tipo]);
    echo '</span>';
} else {
    echo '<span style="color:gray;">' . htmlspecialchars($t['type_unknown']) . '</span>';
}
?>
</p>

            <!-- Comestible -->
            <p>
                <?php if($row['comestible'] === 'Sí'): ?>
                    <span style="color:green; font-weight:bold;"><?= htmlspecialchars($t['edible']) ?></span>
                <?php elseif($row['comestible'] === 'No'): ?>
                    <span style="color:red; font-weight:bold;"><?= htmlspecialchars($t['not_edible']) ?></span>
                <?php else: ?>
                    <span style="color:gray;"><?= htmlspecialchars($t['not_specified']) ?></span>
                <?php endif; ?>
            </p>
        <a href="ficha.php?id=<?= (int)$row['id_hongo'] ?>">🔍 <?= htmlspecialchars($t['view_ficha']) ?></a>
        </div>
    </div>
<?php endwhile; ?>
</div>

<?php if($total_paginas>1): ?>
<div class="pagination">
    <?php for($i=1;$i<=$total_paginas;$i++): ?>
        <?php if($i==$pagina): ?>
            <span><?= $i ?></span>
        <?php else: ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['pagina'=>$i])) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
</div>
<?php endif; ?>

<!-- Sección Sobre el Autor -->
<section style="max-width:800px;margin:40px auto;padding:20px;background:#f9f9f9;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
       <h2 style="text-align:center;color:#2c3e50;margin-bottom:20px;"><?= htmlspecialchars($t['about_creator_title'] ?? 'Sobre el Creador de la Página') ?></h2>    
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:20px;justify-content:center;">
        <img src="imagen/autor.jpg" alt="<?= htmlspecialchars($t['about_creator_title'] ?? 'Creador del sitio') ?>" style="width:150px;height:150px;object-fit:cover;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.2);">
       <p style="flex:1;min-width:250px;font-size:1rem;color:#333;text-align:justify;">
            <?= htmlspecialchars($t['about_creator'] ?? 'Hola, soy Daniela Ayala Pacheco, creador de esta página web...') ?>
            <br><br>
            <?= htmlspecialchars($t['contact_text'] ?? 'Puedes contactarme en:') ?> 
            <a href="mailto:tucorreo@example.com">ayalapachecodaniela89@gmail.com</a>
        </p>
    </div>
</section>

</body>
</html>