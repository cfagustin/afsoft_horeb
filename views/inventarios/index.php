<!--HEADER-->
<?php include_once './views/templates/header.php'; ?>


<div class="card">
    <div class="card-body">
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-inventarios-tab" data-bs-toggle="tab" data-bs-target="#nav-inventarios" type="button" role="tab" aria-controls="nav-inventarios" aria-selected="true">Inventario</button>
                <button class="nav-link" id="nav-kardex-tab" data-bs-toggle="tab" data-bs-target="#nav-kardex" type="button" role="tab" aria-controls="nav-kardex" aria-selected="false">Kardex</button>
            </div>
        </nav>
        <!--TAB DE NAVEGACION-->
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-inventarios" role="tabpanel" aria-labelledby="nav-inventarios-tab" tabindex="0">
            <!--    
            <div class="alert alert-info border-0 bg-info alert-dismissible fade show py-2">
                    <div class="d-flex align-items-center">
                        <div class="font-35 text-white"><i class='fas fa-check'></i></div>
                        <div class="ms-3">
                            <h6 class="mb-0 text-white">MOVIMIENTOS DE LOS PRODUCTOS</h6>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            -->
                <label for="mes">Mes Inventario</label>
                <div class="d-flex mb-2">
                    <div class="form-group">
                        <input id="mes" class="form-control" type="month">
                    </div>
                    <!--BUTTON opciones-->
                    <div>
                        <button class="btn btn-primary" type="button" id="btnBuscar"><i class="fas fa-search"></i></button>
                        <button class="btn btn-danger" type="button" id="btnReporte"><i class="fas fa-file-pdf"></i></button>
                        <button class="btn btn-info" type="button" id="btnAjuste"><i class="fas fa-cog"></i></button>
                    </div>
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle nowrap" id="tblInventarios" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Movimiento</th>
                                <th>Fecha</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>

                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            <!---->
            <div class="tab-pane fade p-3" id="nav-kardex" role="tabpanel" aria-labelledby="nav-kardex-tab" tabindex="0">
                <div class="btn-group btn-group-toggle mb-2" data-toggle="buttons">
                    <label class="btn btn-dark">
                        <input type="radio" checked id="barcode" name="buscarProducto"> Codigo Barras
                    </label>
                    <label class="btn btn-secondary">
                        <input type="radio" id="nombre" name="buscarProducto"> Nombre
                    </label>
                </div>

                <!--CAMPO DE BUSQUEDA POR CODIGO-->
                <div class="input-group mb-2" id="containerCodigo">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input class="form-control" type="text" id="buscarProductoCodigo" placeholder="Buscar codigo barras" autocomplete="off">
                </div>

                <!--CAMPO DE BUSQUEDA POR NOMBRE-->
                <div class="input-group d-none mb-2" id="containerNombre">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input class="form-control" type="text" id="buscarProductoNombre" placeholder="Buscar nombre" autocomplete="off">
                </div>
            </div>
        </div>

    </div>
</div>

<!--MODAL-->
<div id="modalAjuste" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajuste de Inventario</h5>
                <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="alert border-0 border-start border-5 border-primary alert-dismissible fade show py-2">
                    <div class="d-flex align-items-center">
                        <div class="ms-8">
                            <h6 class="mb-0 text-primary">INGRESE NUMERO NEGATIVO SI DESEA DESCONTAR</h6>
                            <hr>
                            <h6 class="mb-0 text-primary">INGRESE NUMERO POSITIVO SI DESEA AUMENTAR</h6>
                        </div>
                    </div>
<!--                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>-->
                </div>
                <input type="hidden" id="idProductoAjuste">
                <div class="btn-group btn-group-toggle mb-2" data-toggle="buttons">
                    <label class="btn btn-dark">
                        <input type="radio" checked id="barcodeAjuste" name="radioAjuste"> Codigo Barras
                    </label>
                    <label class="btn btn-secondary">
                        <input type="radio" id="nombreAjuste" name="radioAjuste"> Nombre
                    </label>
                </div>

                <!--CAMPO DE BUSQUEDA POR CODIGO-->
                <div class="input-group mb-2" id="containerCodigoAjuste">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input class="form-control" type="text" id="buscarCodigoAjuste" placeholder="Buscar codigo barras" autocomplete="off">
                </div>

                <!--CAMPO DE BUSQUEDA POR NOMBRE-->
                <div class="input-group d-none mb-2" id="containerNombreAjuste">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input class="form-control" type="text" id="buscarNombreAjuste" placeholder="Buscar nombre" autocomplete="off">
                </div>

                <label for="cantidadAjuste">Ajuste - / +</label>
                <div class="d-flex justify-content-between">
                    <div class="form-group">
                        <input id="cantidadAjuste" class="form-control" type="number" placeholder="Cantidad">
                    </div>
                    <button class="btn btn-primary" type="button" id="btnProcesar">Procesar</button>
                </div>
            </div>
        </div>
    </div>
</div>


<!--FOOTER-->
<?php include_once './views/templates/footer.php'; ?>