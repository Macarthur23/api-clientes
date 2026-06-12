<?php
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json; charset=utf-8');

// 1. DATOS DE CONEXIÓN (Apuntando a tu BD de InfinityFree que ya creaste)
$servidor = "sql304.infinityfree.com"; 
$usuario = "if0_42165075";
$password = "BDkT4jimJG8";
$base_datos = "if0_42165075_gestion_clientes";

$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

if (!$conexion) {
    echo json_encode(["status" => "error", "message" => "Error de conexión a la BD remota"], JSON_UNESCAPED_UNICODE);
    exit();
}

mysqli_set_charset($conexion, "utf8mb4");

// 2. PROCESAR PETICIÓN DE ANDROID
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($data)) {
    
    $nombre    = isset($data['nombre_razon_social']) ? trim($data['nombre_razon_social']) : '';
    $dni_ruc   = isset($data['dni_ruc']) ? trim($data['dni_ruc']) : '';
    $direccion = isset($data['direccion']) ? trim($data['direccion']) : '';
    $correo    = isset($data['correo_electronico']) ? trim($data['correo_electronico']) : '';
    $telefono  = isset($data['telefono']) ? trim($data['telefono']) : '';
    $rubro     = isset($data['rubro']) ? trim($data['rubro']) : ''; 
    
    if (empty($nombre) || empty($dni_ruc)) {
        echo json_encode(["status" => "error", "message" => "Nombre y DNI/RUC son obligatorios"], JSON_UNESCAPED_UNICODE);
        exit();
    }

    $query = "INSERT INTO clientes (nombre_razon_social, dni_ruc, direccion, correo_electronico, telefono, rubro) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $nombre, $dni_ruc, $direccion, $correo, $telefono, $rubro);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(["status" => "success", "message" => "¡Cliente registrado con éxito!"], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al registrar en la BD"], JSON_UNESCAPED_UNICODE);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al preparar la consulta"], JSON_UNESCAPED_UNICODE);
    }
    
} else {
    // Si entran desde el navegador, verán esto para confirmar que funciona
    echo json_encode(["status" => "ready", "message" => "API en línea esperando datos de Android"], JSON_UNESCAPED_UNICODE);
}

mysqli_close($conexion);
?>