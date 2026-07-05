<?php

// incluir la conexion
include 'DB/Conexion.php';
// instanciar la conexion
$con = new Conexion();
$conexion = $con->conectar();

// Indica que la respuesta del servidor será en formato JSON.
header("Content-Type: application/json");

// Lee el cuerpo de la petición (JSON) y lo convierte en un arreglo asociativo.
$datos = json_decode(file_get_contents("php://input"), true);

//creacion de variables para evitar errores en caso de que no se envien los datos
$correo = $datos["correo"] ?? "";
$clave = $datos["clave"] ?? "";

//crear la consulta para buscar el usuario en la base de datos
$sql = $conexion->prepare("SELECT * FROM clientes WHERE correo=?");
$sql->execute([$correo]);

//obtener el usuario de la base de datos
$usuarioDB = $sql->fetch(PDO::FETCH_ASSOC);

//verificar si el usuario existe y si la contraseña es correcta
if ($usuarioDB) {

//verificar la contraseña usando password_verify
    if (password_verify($clave, $usuarioDB["clave"])) {

    //si la contraseña es correcta, devolver un mensaje de exito y los datos del usuario
        echo json_encode([
            "estado" => true,
            "mensaje" => "Inicio de sesion correcto",
            "usuario" => [
                "id_cliente" => $usuarioDB["id_cliente"],
                "correo" => $usuarioDB["correo"]
            ]
        ]);

    } else {

    //si la contraseña es incorrecta, devolver un mensaje de error
        echo json_encode([
            "estado" => false,
            "mensaje" => "Contraseña incorrecta"
        ]);

    }

} else {

//si el usuario no existe, devolver un mensaje de error
    echo json_encode([
        "estado" => false,
        "mensaje" => "Usuario no existe"
    ]);

}

?>