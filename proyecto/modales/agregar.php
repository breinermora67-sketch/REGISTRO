<div class="modal fade" id="agregarEmpleadoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5">Registrar Nuevo Empleado</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- 🔥 FORM CORREGIDO -->
                <form method="POST" autocomplete="off">

                    <div class="mb-3">
                        <label class="form-label">Nombres</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"> Cedula(NIT)</label>
                        <input type="text" name="cedula" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Seleccione la edad</label>
                            <select name="edad" class="form-select" required>
                                <option value="">Seleccione</option>
                                <option value="18">4</option>
                                <option value="19">5</option>
                                <option value="20">6</option>
                                <option value="21">7</option>
                                <option value="22">8</option>
                                <option value="23">9</option>
                                <option value="24">10</option>
                                <option value="25">11</option>
                                <option value="22">12</option>
                                <option value="23">13</option>
                                <option value="24">14</option>
                                <option value="25">15</option>
                                <option value="22">16</option>
                                <option value="23">17</option>
                                <option value="24">18</option>
                                <option value="25">19</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sexo</label>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexo" value="Masculino" checked>
                                <label class="form-check-label">Masculino</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexo" value="Femenino">
                                <label class="form-check-label">Femenino</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">Teléfono</label>
                        <input type="number" name="telefono" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Grado</label>
                        <select name="grado" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="1°">1°</option>
                            <option value="2°">2°</option>
                            <option value="3°">3°</option>
                            <option value="3°">4°</option>
                            <option value="5°">5°</option>
                             <option value="6°">6°</option>
                            <option value="7°">7°</option>
                            <option value="8°">8°</option>
                            <option value="9°">9°</option>
                            <option value="10°">10°</option>
                            <option value="11°">11°</option>
                            
                        </select>
                    </div>

                   

                    <div class="d-grid gap-2">
                        <!-- 🔥 BOTÓN CORREGIDO -->
                        <button type="submit" class="btn btn-primary">
                            Registrar nuevo empleado
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>