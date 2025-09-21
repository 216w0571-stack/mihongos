<?php
// Configuración de conexión
$host = "localhost";
$usuario = "root";
$password = "";
$bd = "micodat";

// Conectar a la base de datos
$conn = new mysqli($host, $usuario, $password, $bd);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// ----------------------------
// 1️⃣ Agregar hongos nuevos
// ----------------------------
$hongos_nuevos = [
    [
        'nombre_es' => 'Coprinus comatus',
        'nombre_nah' => 'Tlalnakatl',
        'descripcion_es' => 'Hongo comestible conocido como sombrilla de tinta',
        'usos' => 'Cocina',
        'comestible' => 1,
        'imagen' => 'coprinus_comatus.jpg'
    ],
    [
        'nombre_es' => 'Morchella esculenta',
        'nombre_nah' => 'Nanakatl morchella',
        'descripcion_es' => 'Hongo comestible muy apreciado en gastronomía',
        'usos' => 'Cocina gourmet',
        'comestible' => 1,
        'imagen' => 'morchella_esculenta.jpg'
    ]
];

foreach ($hongos_nuevos as $hongo) {
    // Verificar si ya existe por nombre
    $stmt = $conn->prepare("SELECT id_hongo FROM hongos WHERE nombre_es = ?");
    $stmt->bind_param("s", $hongo['nombre_es']);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        // Insertar nuevo hongo
        $stmt = $conn->prepare("INSERT INTO hongos (nombre_es, nombre_nah, descripcion_es, usos, comestible, imagen) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis",
            $hongo['nombre_es'],
            $hongo['nombre_nah'],
            $hongo['descripcion_es'],
            $hongo['usos'],
            $hongo['comestible'],
            $hongo['imagen']
        );
        $stmt->execute();
        echo "✅ Hongo '{$hongo['nombre_es']}' agregado.<br>";
    } else {
        echo "⚠️ Hongo '{$hongo['nombre_es']}' ya existe, no se agrega.<br>";
    }
}

// ----------------------------
// 2️⃣ Agregar traducciones nuevas
// ----------------------------
$traducciones_nuevas = [
    ['idioma'=>'es','clave'=>'buscar','valor'=>'Buscar hongo...'],
    ['idioma'=>'nah','clave'=>'buscar','valor'=>'Tlatemolti nanakatl...']
    // Puedes agregar más traducciones aquí
];

foreach ($traducciones_nuevas as $tr) {
    $stmt = $conn->prepare("SELECT id_traduccion FROM traducciones WHERE idioma = ? AND clave = ?");
    $stmt->bind_param("ss", $tr['idioma'], $tr['clave']);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO traducciones (idioma, clave, valor) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $tr['idioma'], $tr['clave'], $tr['valor']);
        $stmt->execute();
        echo "✅ Traducción '{$tr['clave']}' agregada para '{$tr['idioma']}'.<br>";
    } else {
        echo "⚠️ Traducción '{$tr['clave']}' para '{$tr['idioma']}' ya existe.<br>";
    }
}

$conn->close();
echo "<br>¡Actualización completada!";
?>
