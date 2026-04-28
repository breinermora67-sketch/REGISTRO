<?php
require_once "config/database.php";

/* =========================
   INSERTAR
========================= */
if ($_POST && isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'];
    $cedula = $_POST['cedula'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $telefono = $_POST['telefono'];
    $grado = $_POST['grado'] ?? '';

    $sql = "INSERT INTO estudiantes (nombre, cedula, edad, sexo, telefono, grado)
            VALUES ('$nombre','$cedula','$edad','$sexo','$telefono','$grado')";

    $conexion->query($sql);
}

/* =========================
   BUSCAR
========================= */
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

if ($buscar !== "") {
    $sql = "SELECT * FROM estudiantes 
            WHERE nombre LIKE '%$buscar%' 
            OR cedula LIKE '%$buscar%' 
            OR grado LIKE '%$buscar%'";
} else {
    $sql = "SELECT * FROM estudiantes";
}

$resultado = $conexion->query($sql);
$total = $resultado ? $resultado->num_rows : 0;
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de Estudiantes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<h1 class="text-center mt-5 mb-5 fw-bold">
    Registro de Estudiantes
</h1>

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#agregarEmpleadoModal">
            <i class="bi bi-person-plus"></i>
        </button>

        <form method="GET" class="d-flex" style="width:300px;">
            <input type="text" name="buscar" class="form-control"
                   placeholder="Buscar estudiante..." value="<?= htmlspecialchars($buscar) ?>">
            <button class="btn btn-primary ms-2">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <h5 class="text-center">Lista de estudiantes (<?= $total ?>)</h5>
    <hr>

    <?php include("empleados.php"); ?>

</div>

<!-- MODALES -->
<?php include("modales/agregar.php"); ?>
<?php include("modales/actualizar.php"); ?>
<?php include("modales/eliminar.php"); ?>
<?php include("modales/buscar.php"); ?>

<!-- =========================
     JS EDITAR (CORREGIDO)
========================= -->
<script>
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function () {

        document.getElementById("edit_id").value = this.dataset.id;
        document.getElementById("edit_nombre").value = this.dataset.nombre;
        document.getElementById("edit_cedula").value = this.dataset.cedula;
        document.getElementById("edit_edad").value = this.dataset.edad;
        document.getElementById("edit_telefono").value = this.dataset.telefono;
        document.getElementById("edit_grado").value = this.dataset.grado;

        document.querySelectorAll('input[name="sexo"]').forEach(radio => {
            radio.checked = (radio.value === this.dataset.sexo);
        });

        new bootstrap.Modal(document.getElementById("editarEmpleadoModal")).show();
    });
});
</script>

<!-- =========================
     JS VER (CORREGIDO)
========================= -->
<script>
function verEmpleado(nombre, edad, cedula, grado, telefono, sexo) {

    document.getElementById("ver_nombre").innerText = nombre;
    document.getElementById("ver_edad").innerText = edad;
    document.getElementById("ver_cedula").innerText = cedula;
    document.getElementById("ver_grado").innerText = grado;
    document.getElementById("ver_telefono").innerText = telefono;
    document.getElementById("ver_sexo").innerText = sexo;

    new bootstrap.Modal(document.getElementById("detalleEmpleadoModal")).show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>