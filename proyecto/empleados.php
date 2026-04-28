<div class="table-responsive">
    <table class="table table-hover" id="table_empleados">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Cédula</th>
                <th>Grado</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

        <?php if ($resultado && $resultado->num_rows > 0): ?>

            <?php while ($empleado = $resultado->fetch_assoc()): ?>

                <?php
                $avatar = empty($empleado['avatar'])
                    ? "assets/imgs/sin-foto.jpg"
                    : "uploads/" . $empleado['avatar'];
                ?>

                <tr id="empleado_<?= $empleado['id'] ?>">
                    <th><?= $empleado['id'] ?></th>
                    <td><?= htmlspecialchars($empleado['nombre']) ?></td>
                    <td><?= $empleado['edad'] ?></td>
                    <td><?= htmlspecialchars($empleado['cedula']) ?></td>
                    <td><?= htmlspecialchars($empleado['grado']) ?></td>
                    <td><?= htmlspecialchars($empleado['telefono']) ?></td>

                    <td>

                        <!-- 🔥 VER -->
                        <button class="btn btn-success btn-sm"
                            onclick="verEmpleado(
                                '<?= addslashes($empleado['nombre']) ?>',
                                '<?= $empleado['edad'] ?>',
                                '<?= addslashes($empleado['cedula']) ?>',
                                '<?= addslashes($empleado['grado']) ?>',
                                '<?= $empleado['telefono'] ?>',
                                '<?= $empleado['sexo'] ?>',
                                '<?= $avatar ?>'
                            )">
                            <i class="bi bi-binoculars"></i>
                        </button>

                        <!-- 🔥 EDITAR (CORREGIDO A GRADO) -->
                        <button class="btn btn-warning btn-sm edit-btn"
                            data-id="<?= $empleado['id'] ?>"
                            data-nombre="<?= htmlspecialchars($empleado['nombre']) ?>"
                            data-cedula="<?= htmlspecialchars($empleado['cedula']) ?>"
                            data-edad="<?= $empleado['edad'] ?>"
                            data-telefono="<?= $empleado['telefono'] ?>"
                            data-grado="<?= htmlspecialchars($empleado['grado']) ?>"
                            data-sexo="<?= $empleado['sexo'] ?>">

                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <!-- ELIMINAR -->
                        <a href="acciones/eliminar.php?id=<?= $empleado['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Seguro que deseas eliminar este estudiante?')">
                            <i class="bi bi-trash"></i>
                        </a>

                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7" class="text-center">No hay estudiantes registrados</td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>
</div>