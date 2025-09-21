<?php
include 'db.php';

$lang = $_GET['lang'] ?? 'es'; // puede ser 'es' o 'nah'

// Cargar traducciones de UI desde carpeta lang
$lang_file = __DIR__ . "/lang/" . ($lang==='es' ? 'es.php' : 'nah.php');
$t = file_exists($lang_file) ? include $lang_file : [];

$t['back'] = $t['back'] ?? (($lang === 'es') ? 'Volver al catalogo' : 'Tlāltikpōs');
$t['lang_btn'] = $t['lang_btn'] ?? (($lang === 'es') ? 'Náhuatl' : 'Español');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {http_response_code(404);echo "ID inválido";exit;}

$stmt = $conn->prepare("SELECT * FROM hongos WHERE id_hongo = ?");
if (!$stmt) {
    die("Error en prepare(): " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$hongo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$hongo) {
    http_response_code(404);
    echo "Hongo no encontrado";
    exit;
}

// Traducciones del hongo
$hongo_trad = []; // siempre inicializado

if ($lang === 'nah') {
    $sql_trad = "SELECT clave, valor FROM textos_completos WHERE idioma = 'nah' AND clave LIKE CONCAT('hongo_', ?, '_%')";
    $stmt_trad = $conn->prepare($sql_trad);
     $stmt_trad->bind_param("i", $id);
    $stmt_trad->execute();
    $res_trad = $stmt_trad->get_result();

    while($row = $res_trad->fetch_assoc()){
        $partes = explode('_', $row['clave'], 3);
        if(isset($partes[2])) {
            $hongo_trad[$partes[2]] = $row['valor'];
        }
    }
    $stmt_trad->close();
}

/* ----- Helpers seguros ----- */
function campo($hongo, $hongo_trad, $lang, $es_key, $trad_key) {
    if($lang==='es'){
        return $hongo[$es_key] ?? '';
    } else {
        return $hongo_trad[$trad_key] ?? $hongo[$es_key] ?? '';
    }
}

/* ----- Campos normalizados ----- */
$nombreMostrar = ($lang==='es') ? ($hongo['nombre_es'] ?? 'Hongo') : ($hongo_trad['nombre'] ?? $hongo['nombre_es'] ?? 'Hongo');

/* Tipo (solo mostrar si es Silvestre/Cultivo) */
$tipoRaw = ($lang === 'es') ? ($hongo['tipo'] ?? '') : ($hongo_trad['tipo'] ?? '');
$tipoNorm = strtolower(trim((string)$tipoRaw));
$tipoMostrar = '';
if ($tipoNorm === 'silvestre') $tipoMostrar = 'Silvestre';
elseif ($tipoNorm === 'cultivo') $tipoMostrar = 'Cultivo';

/* Comestible (acepta Sí/No o 1/0) */
$comRaw = trim((string)($hongo['comestible'] ?? ''));
$comMostrar = null; // null = no mostrar
if ($comRaw !== '') {
    $l = strtolower($comRaw);
    if ($l === 'sí' || $l === 'si' || $l === '1' || $l === 'true') $comMostrar = true;
    elseif ($l === 'no' || $l === '0' || $l === 'false') $comMostrar = false;
}

/* Descripciones y demás (con fallback a *_es si existieran) */
$desc = campo($hongo,$hongo_trad,$lang,'descripcion_es','descripcion');
$usos = campo($hongo,$hongo_trad,$lang,'usos','usos');
$recoleccion = campo($hongo,$hongo_trad,$lang,'tecnicas_recoleccion','recoleccion');
$cultivo = campo($hongo,$hongo_trad,$lang,'cultivo','cultivo');
$conservacion = campo($hongo,$hongo_trad,$lang,'conservacion','conservacion');
$ritualidad = campo($hongo,$hongo_trad,$lang,'ritualidad','ritualidad');
$significado = campo($hongo,$hongo_trad,$lang,'significado_local','significado_local');

/* Imagen */
$img = htmlspecialchars($hongo['imagen'] ?: 'default.jpg');
$nombre_es = htmlspecialchars($hongo['nombre_es'] ?? 'Hongo');
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($hongo['nombre_es']) ?> - Ficha Profesional</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#f4f4f9;color:#333;}
header{background:#27ae60;color:#fff;padding:20px;text-align:center;}
header h1{margin:0;font-size:2.2rem;}

.container{max-width:1000px;margin:30px auto;padding:0 15px;}

.hero-img{
    width:100%;
    height:350px;
    object-fit:cover;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}

.ficha-header{
    display:flex;
    justify-content: space-between;
    align-items:center;
    margin-top:15px;
    flex-wrap:wrap;
}

.ficha-header h2{margin:0;color:#2c3e50;}

.tags span{
    display:inline-block;
    margin-left:10px;
    padding:6px 12px;
    border-radius:8px;
    color:#fff;
    font-size:0.9rem;
}
.tags .tipo{background:#2980b9;}
.tags .comestible{background:#27ae60;}
.tags .no-comestible{background:#c0392b;}

.tabs{display:flex;flex-wrap:wrap;margin-top:20px;border-bottom:2px solid #ddd;}
.tab{
    padding:10px 18px;
    cursor:pointer;
    transition:0.3s;
    border-top-left-radius:8px;
    border-top-right-radius:8px;
    background:#f0f0f0;
    margin-right:5px;
}
.tab.active{background:#fff;font-weight:bold;border-bottom:none;}

.tab-content{
    padding:20px;
    display:none;
    line-height:1.6;
    background:#fff;
    border-radius:0 0 12px 12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
    margin-bottom:20px;
}
.tab-content.active{display:block;}

.back{
    display:inline-block;
    margin-bottom:30px;
    padding:10px 15px;
    background:#2980b9;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
}
.back:hover{background:#1c5980;}

@media(max-width:600px){
    .ficha-header{flex-direction:column;align-items:flex-start;}
    .tags span{margin-top:5px;margin-left:0;}
    .tabs{flex-direction:column;}
    .tab{margin-bottom:5px;}
}
</style>
</head>
<body>

<header>
    <h1><?= htmlspecialchars($hongo['nombre_es']) ?> - Ficha Profesional</h1>
</header>

<div class="container">
     <div class="top-buttons">
        <a href="index.php?lang=<?= $lang ?>" class="back"><?= $t['back'] ?></a>
<form method="get" style="display:inline;">
            <?php foreach($_GET as $key=>$value){ if($key!=='lang'){ ?>
                <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
            <?php }} ?>
            <input type="hidden" name="lang" value="<?= $lang==='es'?'nah':'es' ?>">
            <button type="submit"><?= htmlspecialchars($t['lang_btn']) ?></button>
        </form>
    </div>

    <img class="hero-img" src="imagen/<?= htmlspecialchars($hongo['imagen'] ?: 'default.jpg') ?>" alt="<?= htmlspecialchars($hongo['nombre_es']) ?>">

   <div class="ficha-header">
     <h2><?= $nombreMostrar ?></h2>
        <div class="tags">
            <?php if($tipoMostrar!=='') echo "<span class='tipo'>$tipoMostrar</span>"; ?>
            <?php if($comMostrar!==null) echo "<span class='".($comMostrar?'comestible':'no-comestible')."'>".($comMostrar?($lang==='es'?'Comestible':'Tlen itlacualis'):($lang==='es'?'No Comestible':'Amo itlacualis'))."</span>"; ?>
        </div>
    </div>

<!-- Tabs traducibles -->
<div class="tabs">
    <div class="tab active" data-tab="descripcion"><?= htmlspecialchars($t['tab_descripcion'] ?? ($lang==='es'?'Descripción':'Tlamachiliztli')) ?></div>
    <div class="tab" data-tab="usos"><?= htmlspecialchars($t['tab_usos'] ?? ($lang==='es'?'Usos':'Tlamachiliztli')) ?></div>
    <div class="tab" data-tab="tecnicas_recoleccion"><?= htmlspecialchars($t['tab_tecnicas'] ?? ($lang==='es'?'Técnicas de recolección':'Tlamachiliztli de Tlachia')) ?></div>
    <div class="tab" data-tab="cultivo"><?= htmlspecialchars($t['tab_cultivo'] ?? ($lang==='es'?'Cultivo':'Tlamachiliztli de Chichihua')) ?></div>
    <div class="tab" data-tab="conservacion"><?= htmlspecialchars($t['tab_conservacion'] ?? ($lang==='es'?'Conservación':'Tlamachiliztli de Teixpatli')) ?></div>
    <div class="tab" data-tab="ritualidad"><?= htmlspecialchars($t['tab_ritualidad'] ?? ($lang==='es'?'Ritualidad':'Tlamachiliztli de Teotl')) ?></div>
    <div class="tab" data-tab="significado"><?= htmlspecialchars($t['tab_significado'] ?? ($lang==='es'?'Significado Local':'Tlamantli')) ?></div>
</div>

<!-- Contenido traducible -->
<div class="tab-content" id="descripcion">
    <?= nl2br(htmlspecialchars($lang==='es' ? ($hongo['descripcion_es'] ?? '') : ($hongo_trad['descripcion'] ?? $hongo['descripcion_es'] ?? ''))) ?>
</div>

<div class="tab-content" id="usos">
    <?= nl2br(htmlspecialchars($lang==='es' ? ($hongo['usos'] ?? '') : ($hongo_trad['usos'] ?? $hongo['usos'] ?? ''))) ?>
</div>

<div class="tab-content" id="tecnicas_recoleccion">
    <?= nl2br(htmlspecialchars($lang==='es' ? ($hongo['tecnicas_recoleccion'] ?? '') : ($hongo_trad['recoleccion'] ?? $hongo['tecnicas_recoleccion'] ?? ''))) ?>
</div>

<div class="tab-content" id="cultivo">
    <?= nl2br(htmlspecialchars($lang==='es' ? ($hongo['cultivo'] ?? '') : ($hongo_trad['cultivo'] ?? $hongo['cultivo'] ?? ''))) ?>
</div>

<div class="tab-content" id="conservacion">
    <?= nl2br(htmlspecialchars($lang==='es' ? ($hongo['conservacion'] ?? '') : ($hongo_trad['conservacion'] ?? $hongo['conservacion'] ?? ''))) ?>
</div>

<div class="tab-content" id="ritualidad">
    <?= nl2br(htmlspecialchars($lang==='es' ? ($hongo['ritualidad'] ?? '') : ($hongo_trad['ritualidad'] ?? $hongo['ritualidad'] ?? ''))) ?>
</div>

<div class="tab-content" id="significado">
    <?= nl2br(htmlspecialchars($lang==='es' ? ($hongo['significado_local'] ?? '') : ($hongo_trad['significado_local'] ?? $hongo['significado_local'] ?? ''))) ?>
</div>

<script>
const tabs = document.querySelectorAll('.tab');
const contents = document.querySelectorAll('.tab-content');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        contents.forEach(c => c.classList.remove('active'));
        document.getElementById(tab.dataset.tab).classList.add('active');
    });
});
</script>

</body>
</html>
