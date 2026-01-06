<!--HEADER-->
<?php include_once './views/templates/header.php'; ?>

<div class="card">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div></div>
            <div class="dropdown ms-auto">
                <a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo BASE_URL . '' . 'clientes/inactivos'; ?>"><i class="fa-solid fa-person-arrow-down-to-line text-danger"></i> Inactivos</a>
                    </li>
                </ul>
            </div>
        </div>
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-clientes-tab" data-bs-toggle="tab" data-bs-target="#nav-clientes" type="button" role="tab" aria-controls="nav-clientes" aria-selected="true">Clientes</button>
                <button class="nav-link" id="nav-nuevo-tab" data-bs-toggle="tab" data-bs-target="#nav-nuevo" type="button" role="tab" aria-controls="nav-nuevo" aria-selected="false">Nuevo</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-clientes" role="tabpanel" aria-labelledby="nav-clientes-tab" tabindex="0">
                <h5 class="card-title text-center"><i class="fas fa-user"></i> Listado de Clientes Incumplidos</h5>
                <hr>

                <div class="table-resposive">
                    <table class="table table-bordered table-striped table-hover nowrap" id="tblClientes" style="width: 100%">
                        <thead>
                            <tr>
                                <th>NOMBRES</th>
                                <th>NIT</th>
                                <th>DPI</th>
                                <th>TELEFONO</th>
                                <th>DIRECCION</th>
                                <th>TIPO INCUMPLIMIENTO</th>
                                <th>ESTADO</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="nav-nuevo" role="tabpanel" aria-labelledby="nav-nuevo-tab" tabindex="0">
                <form class="p-4" id="formulario" autocomplete="off">
                    <!--RECUPERAR EL ID DEL CLIENTE A EDITAR-->
                    <input type="hidden" id="id" name="id">
                    <div class="row">
                        <div class="col-lg-12 mb-2">
                            <label>NOMBRES</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ingresar nombre" aria-label="Username">
                            </div>
                            <span id="errorNombre" class="text-danger"></span>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label>NIT</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="number" id="nit" name="nit" class="form-control" placeholder="Ingresar nit (Opcional)" aria-label="Username">
                            </div>
                            <span id="errorDpi" class="text-danger"></span>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label>DPI</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="number" id="dpi" name="dpi" class="form-control" placeholder="Ingresar dpi (Opcional)" aria-label="Username">
                            </div>
                            <span id="errorDpi" class="text-danger"></span>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label>TELEFONO</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="number" id="telefono" name="telefono" class="form-control" placeholder="Ingresar telefono" aria-label="Username">
                            </div>
                            <span id="errorTelefono" class="text-danger"></span>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label for="foto">TIPO INCUMPLIMIENTO</label>
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupSelect01"><i class="fas fa-id-card"></i></label>
                                <select class="form-select" id="tipo_incumplimiento" name="tipo_incumplimiento">
                                    <option selected value="">Seleccionar</option>
                                    <?php foreach ($data['tipo_incumplimiento'] as $incumplimiento) { ?>
                                        <option value="<?php echo $incumplimiento['id_tipo_incumplimiento']; ?>"><?php echo $incumplimiento['tipo_incumplimiento']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <span id="errorTipoIncumplimiento" class="text-danger"></span>
                        </div>
                        <div class="col-lg-9 mb-2">
                        <label>DIRECCION (Opcional)</label>
                            <div class="form-group">
                                <textarea id="direccion" class="form-control" name="direccion" rows="3" placeholder="Ingresar direccion (opcional)"></textarea>
                            </div>
                            <span id="errorDireccion" class="text-danger"></span>
                        </div>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-primary" type="submit" id="btnAccion">Guardar</button>
                        <button class="btn btn-primary" type="button" id="btnNuevo">Nuevo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!--FOOTER-->
<?php include_once './views/templates/footer.php'; ?>