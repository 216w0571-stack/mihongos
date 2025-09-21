<?php
// =============================
// Configuración de conexión
// =============================
$host = "localhost";
$usuario = "root";
$password = ""; // Cambia si tu XAMPP tiene contraseña
$bd = "micodat";

// =============================
// Conectar al servidor MySQL
// =============================
$conn = new mysqli($host, $usuario, $password);
if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
}

// =============================
// Crear base de datos
// =============================
$sql = "CREATE DATABASE IF NOT EXISTS $bd 
        CHARACTER SET utf8mb4 
        COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Base de datos '$bd' creada correctamente.<br>";
} else {
    die("❌ Error al crear base de datos: " . $conn->error);
}

// Seleccionar base de datos
$conn->select_db($bd);

// =============================
// Crear tabla usuarios
// =============================
$sql = "CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','editor') DEFAULT 'editor',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// =============================
// Crear tabla hongos
// =============================
$sql = "CREATE TABLE IF NOT EXISTS hongos (
    id_hongo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_es VARCHAR(255) NOT NULL,
    nombre_nah VARCHAR(255) DEFAULT NULL,
    descripcion_es TEXT,
    descripcion_nah TEXT,
    usos TEXT,
    tecnicas_recoleccion TEXT,
    cultivo TEXT,
    conservacion TEXT,
    ritualidad TEXT,
    significado_local TEXT,
    comestible TINYINT(1) DEFAULT 0,
    imagen VARCHAR(255) DEFAULT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// =============================
// Crear tabla traducciones
// =============================
$sql = "CREATE TABLE IF NOT EXISTS traducciones (
    id_traduccion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idioma VARCHAR(10) NOT NULL,
    clave VARCHAR(50) NOT NULL,
    valor TEXT NOT NULL,
    UNIQUE(idioma, clave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// =============================
// Crear tabla historial
// =============================
$sql = "CREATE TABLE IF NOT EXISTS historial (
    id_historial INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_hongo INT UNSIGNED NOT NULL,
    id_usuario INT UNSIGNED DEFAULT NULL,
    accion ENUM('crear','editar','eliminar') NOT NULL,
    descripcion TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_hongo) REFERENCES hongos(id_hongo) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql);

// =============================
// Insertar usuarios de ejemplo
// =============================
$sql = "INSERT IGNORE INTO usuarios (nombre, email, password, rol) VALUES
('Admin', 'admin@micodat.local', SHA2('admin123', 256), 'admin'),
('Editor', 'editor@micodat.local', SHA2('editor123', 256), 'editor')";
$conn->query($sql);

// =============================
// Insertar hongos de ejemplo
// =============================
$sql = "INSERT IGNORE INTO hongos (nombre_es, nombre_nah, descripcion_es, usos, comestible, imagen) VALUES
('Amanita muscaria', 'Tlatemolti', 'Hongo alucinógeno con sombrero rojo y puntos blancos', 'Uso ritual', 0, 'amanita_muscaria.jpg'),
('Pleurotus ostreatus', 'Nanakatl', 'Hongo comestible en forma de ostra', 'Cocina y medicina', 1, 'pleurotus_ostreatus.jpg'),
('Lentinula edodes', 'Shiitake', 'Hongo comestible asiático muy popular', 'Cocina y medicina', 1, 'shiitake.jpg')";
$conn->query($sql);

// =============================
// Insertar traducciones de ejemplo
// =============================
$sql = "INSERT IGNORE INTO traducciones (idioma, clave, valor) VALUES
('es', 'buscar', 'Buscar hongo...'),
('es', 'agregar', '➕ Agregar Hongo'),
('es', 'ver', '👁 Ver'),
('es', 'editar', '✏ Editar'),
('es', 'eliminar', 'Eliminar'),
('es', 'no_resultados', '⚠️ No se encontraron hongos.'),
('es', 'comestible', 'Comestible'),
('es', 'si', '✅ Sí'),
('es', 'no', '❌ No'),

('nah', 'buscar', 'Tlatemolti nanakatl...'),
('nah', 'agregar', '➕ Tlatemolti Nanakatl'),
('nah', 'ver', '👁 Tlachia'),
('nah', 'editar', '✏ Tlapohua'),
('nah', 'eliminar', 'Tlamilol'),
('nah', 'no_resultados', '⚠️ Amo tlatemolti nanakatl.'),
('nah', 'comestible', 'Tlen itlacualis'),
('nah', 'si', '✅ Quena'),
('nah', 'no', '❌ Amo')";
$conn->query($sql);

// =============================
// Finalización
// =============================
echo "<br>🎉 Instalación completada: Base de datos y tablas listas con datos de ejemplo.";

$conn->close();
?>
