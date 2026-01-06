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
                    <li><a class="dropdown-item" href="<?php echo BASE_URL . '' . 'tipo_incumplimiento/inactivos'; ?>"><i class="fa-solid fa-person-arrow-down-to-line text-danger"></i> Inactivos</a>
                    </li>
                </ul>
            </div>
        </div>
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-incumplimiento-tab" data-bs-toggle="tab" data-bs-target="#nav-incumplimiento" type="button" role="tab" aria-controls="nav-incumplimiento" aria-selected="true"> Tipo de Incumplimiento</button>
                <button class="nav-link" id="nav-nuevo-tab" data-bs-toggle="tab" data-bs-target="#nav-nuevo" type="button" role="tab" aria-controls="nav-nuevo" aria-selected="false">Nuevo</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-incumplimiento" role="tabpanel" aria-labelledby="nav-incumplimiento-tab" tabindex="0">
                <h5 class="card-title text-center"><i class="fas fa-user"></i> Listado Tipos de Incumplimiento</h5>
                <hr>

                <div class="table-resposive">
                    <table class="table table-bordered table-striped table-hover nowrap" id="tblTipoIncumplimiento" style="width: 100%">
                        <thead>
                            <tr>
                                <th>INCUMPLIMIENTO</th>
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
                    <!--RECUPERAR EL ID DEL USUARIO A EDITAR-->
                    <input type="hidden" id="id" name="id">
                    <div class="row">
                        <div class="col-lg-4 mb-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                                <input type="text" id="tipo_incumplimiento" name="tipo_incumplimiento" class="form-control" placeholder="Ingresar tipo incumplimiento" aria-label="Username">
                            </div>
                            <span id="errorTipoIncumplimiento" class="text-danger"></span>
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