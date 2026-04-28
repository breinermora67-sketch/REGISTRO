<?php
require_once "../config/database.php";

if ($_POST) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $cedula = $_POST['cedula'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $telefono = $_POST['telefono'];
    $grado = $_POST['grado'];

    $sql = "UPDATE estudiantes 
            SET nombre='$nombre',
                cedula='$cedula',
                edad='$edad',
                sexo='$sexo',
                telefono='$telefono',
                grado='$grado'
            WHERE id=$id";

    $conexion->query($sql);

    header("Location: ../index.php");
}