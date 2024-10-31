<?php include_once './views/templates/header.php'; ?>

<div class="card">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div></div>
            <div class="dropdown ms-auto">
                <a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown"><i class='bx bx-dots-horizontal-rounded font-22 text-option'></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" id="nuevoAbono"><i class="fa- fa-dollar-sign"></i> Abonos</a>
                    </li>
                </ul>
            </div>
        </div>
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-creditos-tab" data-bs-toggle="tab" data-bs-target="#nav-creditos" type="button" role="tab" aria-controls="nav-creditos" aria-selected="true">creditos</button>
                <button class="nav-link" id="nav-abonos-tab" data-bs-toggle="tab" data-bs-target="#nav-abonos" type="button" role="tab" aria-controls="nav-abonos" aria-selected="false">abonos</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-creditos" role="tabpanel" aria-labelledby="nav-creditos-tab" tabindex="0">
                <h5 class="card-title text-center"><i class="fas fa-credit-card"></i> Listado de creditos</h5>
                <hr>

                <!--FILTRO POR FECHAS-->
                <hr>
                <!--FILTRO POR FECHAS-->
                <div class="row justify-content-between">
                    <div class="col-md-6">
                        <label for="desde">DESDE</label>
                        <div class="input-group">
                            <label class="input-group-text" for="inputGroupSelect01"><i class=""></i></label>
                            <input id="desde" class="form-control" type="date">
                        </div>

                    </div>
                    <div class="col-md-6">
                        <label for="hasta">HASTA</label>
                        <div class="input-group">
                            <label class="input-group-text" for="inputGroupSelect01"><i class=""></i></label>
                            <input id="hasta" class="form-control" type="date">
                        </div>

                    </div>
                </div>
                <hr>
                <div class="table-resposive">
                    <table class="table table-bordered table-striped table-hover nowrap" id="tblCreditos" style="width: 100%">
                        <thead>
                            <tr>
                                <th>FECHA</th>
                                <th>MONTO</th>
                                <th>CLIENTE</th>
                                <th>ABONADO</th>
                                <th>RESTANTE</th>
                                <th>No VENTA</th>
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

            <div class="tab-pane fade p-3" id="nav-abonos" role="tabpanel" aria-labelledby="nav-abonos-tab" tabindex="0">
                <div class="table-resposive">
                    <table class="table table-bordered table-striped table-hover nowrap" id="tblAbonos" style="width: 100%">
                        <thead>
                            <tr>
                                <th>FECHA</th>
                                <th>NOMBRE</th>
                                <th>ABONO</th>
                                <th>N° CREDITO</th>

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
        </div>
    </div>
</div>

<!--MODAL ABONO-->
<!-- Modal -->
<div class="modal fade" id="modalAbono" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Abono Creditos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <label>Cliente</label>
                        <div class="input-group mb-2">
                            <input type="hidden" id="idCredito">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input class="form-control" type="text" id="buscarClienteAbono" placeholder="Buscar Cliente">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label>Telefono</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text"><i class="fas fa-home"></i></span>
                            <input class="form-control" type="number" id="telefono" placeholder="telefono" disabled>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label>Direccion</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text"><i class="fas fa-home"></i></span>
                            <input class="form-control" type="text" id="direccion" placeholder="Direccion" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>ABONADO</label>
                        <div class="input-group mb-2">
                            <input class="form-control" type="number" id="abonado" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>RESTANTE</label>
                        <div class="input-group mb-2">
                            <input class="form-control" type="number" id="restante" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>Fecha</label>
                        <div class="input-group mb-4">
                            <input class="form-control" type="text" id="fecha" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label>Monto</label>
                        <div class="input-group mb-4">
                            <input class="form-control" type="text" id="monto" readonly>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label>ABONAR</label>
                        <div class="input-group mb-4">
                            <input class="form-control" type="number" id="abonar" step="0.01" min="0.0">
                        </div>
                    </div>
                </div>


                <div class="d-grid">
                    <button class="btn btn-dark" type="button" id="btnAbonar">Registrar Abono</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once './views/templates/footer.php'; ?>