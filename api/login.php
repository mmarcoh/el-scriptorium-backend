<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = json_decode(file_get_contents("php://input"));

    if (!empty($datos->correo) && !empty($datos->password)) {
        try {
            $query = "SELECT id, nombre, password, rol FROM usuarios WHERE correo = :correo LIMIT 1";
            $stmt = $conexion->prepare($query);
            $stmt->bindParam(":correo", $datos->correo);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

                if (password_verify($datos->password, $usuario['password'])) {
                    http_response_code(200);
                    echo json_encode([
                        "status" => "success",
                        "message" => "Autenticación satisfactoria en El Scriptorium.",
                        "user" => [
                            "id" => $usuario['id'],
                            "nombre" => $usuario['nombre'],
                            "rol" => $usuario['rol']
                        ]
                    ]);
                } else {
                    http_response_code(401);
                    echo json_encode(["status" => "error", "message" => "Contraseña incorrecta."]);
                }
            } else {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "El usuario no existe."]);
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error interno del servidor."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Campos obligatorios vacíos."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Método no permitido."]);
}
?>