<?php
// if($_SERVER["REQUEST_METHOD"]=="POST"){ 
// }
$host ="127.0.0.1:3308";
$user ="root";
$pass = "";
$database = "senati";

$connexion = new mysqli($host,$user,$pass,$database);
if($connexion -> connect_error){
    die("Connection falled: ". $connexion->connect_error);
}

//     $nombre = $_POST["nombre"];
//     $apellido = $_POST["apellido"];
//     $edad = $_POST["edad"];
//     $sexo = $_POST["sexo"];
//     $sql = "INSERT INTO alumnos(nombre,apellido,edad,sexo)VALUES(?,?,?,?)";
//     $stmt =  $connexion->prepare($sql);
//     $stmt -> bind_param("ssis",$nombre,$apellido,$edad,$sexo);
//     $stmt ->execute();
//     $stmt->close();
//     $connexion->close();
//     header("Location: index.html")
?>