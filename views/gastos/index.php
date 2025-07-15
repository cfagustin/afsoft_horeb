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
                    <li><a class="dropdown-item" href="<?php echo BASE_URL . '' . 'gastos/inactivos'; ?>"><i class="fa-solid fa-person-arrow-down-to-line text-danger"></i> Inactivos</a>
                    </li>
                </ul>
            </div>
        </div>
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-gastos-tab" data-bs-toggle="tab" data-bs-target="#nav-gastos" type="button" role="tab" aria-controls="nav-gastos" aria-selected="true"> Tipo de Gastos</button>
                <button class="nav-link" id="nav-nuevo-tab" data-bs-toggle="tab" data-bs-target="#nav-nuevo" type="button" role="tab" aria-controls="nav-nuevo" aria-selected="false">Nuevo</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-gastos" role="tabpanel" aria-labelledby="nav-gastos-tab" tabindex="0">
                <h5 class="card-title text-center"><i class="fas fa-user"></i> Listado Tipos de Gastos</h5>
                <hr>

                <div class="table-resposive">
                    <table class="table table-bordered table-striped table-hover nowrap" id="tblGastos" style="width: 100%">
                        <thead>
                            <tr>
                                <th>TIPO GASTO</th>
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
                                <input type="text" id="gasto" name="gasto" class="form-control" placeholder="Ingresar tipo gasto" aria-label="Username">
                            </div>
                            <span id="errorGasto" class="text-danger"></span>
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