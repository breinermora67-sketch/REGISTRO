<div class="modal fade" id="editarEmpleadoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" action="acciones/actualizar.php">

                <div class="modal-header">
                    <h5 class="modal-title">Actualizar Información Del Estudiante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- ID -->
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cédula (NIT)</label>
                        <input type="text" name="cedula" id="edit_cedula" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Edad</label>
                            <select name="edad" id="edit_edad" class="form-select">
                                <option>Seleccione</option>
                                <option value="18">18</option>
                                <option value="19">19</option>
                                <option value="20">20</option>
                                <option value="21">21</option>
                                <option value="22">22</option>
                                <option value="23">23</option>
                                <option value="24">24</option>
                                <option value="25">25</option>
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
                        <input type="number" name="telefono" id="edit_telefono" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Grado</label>
                        <select name="grado" id="edit_grado" class="form-select">
                            <option>Seleccione</option>
                            <option value="1°">1°</option>
                            <option value="2°">2°</option>
                            <option value="3°">3°</option>
                            <option value="4°">4°</option>
                            <option value="5°">5°</option>
                             <option value="6°">6°</option>
                            <option value="7°">7°</option>
                            <option value="8°">8°</option>
                            <option value="9°">9°</option>
                            <option value="10°">10°</option>
                            <option value="11°">11°</option>
                        </select>
                    </div>

                    

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Actualizar datos
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>