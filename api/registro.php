<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = json_decode(file_get_contents("php://input"));

    if (!empty($datos->nombre) && !empty($datos->correo) && !empty($datos->password)) {
        try {
            $password_segura = password_hash($datos->password, PASSWORD_BCRYPT);
            $rol = !empty($datos->rol) ? $datos->rol : 'Aprendiz'; // Rol por defecto

            $query = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES (:nombre, :correo, :password, :rol)";
            $stmt = $conexion->prepare($query);

            $stmt->bindParam(":nombre", $datos->nombre);
            $stmt->bindParam(":correo", $datos->correo);
            $stmt->bindParam(":password", $password_segura);
            $stmt->bindParam(":rol", $rol);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["status" => "success", "message" => "Usuario registrado con éxito en El Scriptorium."]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "El correo ya se encuentra registrado."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Datos incompletos."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Método no permitido."]);
}
?>