<!--HEADER-->
<?php include_once './views/templates/header.php'; ?>

<!--PESTAÑAS DE cotizaciones/historial-->
<div class="card">
    <div class="card-body">
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-cotizaciones-tab" data-bs-toggle="tab" data-bs-target="#nav-cotizaciones" type="button" role="tab" aria-controls="nav-cotizaciones" aria-selected="true">Cotizaciones</button>
                <button class="nav-link" id="nav-historial-tab" data-bs-toggle="tab" data-bs-target="#nav-historial" type="button" role="tab" aria-controls="nav-historial" aria-selected="false">Historial</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-cotizaciones" role="tabpanel" aria-labelledby="nav-cotizaciones-tab" tabindex="0">
                <h5 class="card-title text-center"><i class="fa-solid fa-list-alt"></i> Cotizaciones</h5>
                <hr>

                <!--FILTRO POR FECHAS-->
                <div class="row justify-content-between">
                    <div class="col-md-6">
                        <label for="fecha_evento">Fecha Evento</label>
                        <div class="input-group">
                            <label class="input-group-text" for="inputGroupSelect01"><i class=""></i></label>
                            <input id="fecha_evento" class="form-control" type="date" min="<?php echo date('Y-m-d'); ?>">
                        </div>

                    </div>
                    <div class="col-md-6">
                        <label for="hora_evento">Hora Evento</label>
                        <div class="input-group">
                            <label class="input-group-text" for="inputGroupSelect01"><i class=""></i></label>
                            <input id="hora_evento" class="form-control" type="time">
                        </div>
                    </div>
                </div>
                <hr>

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

                <!--TABLA DE PRODUCTOS-->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" style="width: 100%;" id="tblNuevaCotizacion">
                        <thead>
                            <tr>
                                <th>PRODUCTO</th>
                                <th>PRECIO</th>
                                <th>CANTIDAD</th>
                                <th>SUBTOTAL</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>

                <!--DATOS DEL CLIENTE-->
                <div class="row justify-content-between">
                    <div class="col-md-4">
                        <label>Cliente</label>
                        <div class="input-group mb-2">
                            <input type="hidden" id="idCliente">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input class="form-control" type="text" id="buscarCliente" placeholder="Buscar Cliente">
                        </div>

                        <label>Nit</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text"><i class="fas fa-home"></i></span>
                            <input class="form-control" type="number" id="nit" placeholder="nit" disabled>
                        </div>

                        <label>Direccion</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text"><i class="fas fa-home"></i></span>
                            <input class="form-control" type="text" id="direccion" placeholder="Direccion" disabled>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group mb-2">
                            <label for="metodo">Metodo de Pago</label>
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupSelect01"><i class="fas fa-credit-card"></i></label>
                                <select id="metodo" class="form-control">
                                    <option value="CONTADO">CONTADO</option>
                                    <option value="CREDITO">CREDITO</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label for="validez">Validez Cotización</label>
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupSelect01"><i class="fas fa-clock"></i></label>
                                <select id="validez" class="form-control">
                                    <option value="5 Días">5 Días</option>
                                    <option value="10 Días">10 Días</option>
                                    <option value="15 Días">15 Días</option>
                                    <option value="20 Días">20 Días</option>
                                    <option value="25 Días">25 Días</option>
                                    <option value="30 Días">30 Días</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="foto">Evento</label>
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupSelect01"><i class="fas fa-id-card"></i></label>
                                <select class="form-select" id="evento" name="evento">
                                    <option selected value="">Seleccionar</option>
                                    <?php foreach ($data['eventos'] as $evento) { ?>
                                        <option value="<?php echo $evento['id_evento']; ?>"><?php echo $evento['evento']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label>Vendedor</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input class="form-control" type="text" placeholder="Vendedor" disabled value="<?php echo $_SESSION['nombre_usuario'] . ' ' . $_SESSION['apellido_usuario'] ?>">
                        </div>

                        <label>Descuento</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                            <input class="form-control" type="number" id="descuento" placeholder="Descuento" value="<?php if (isset($_POST['descuento'])) echo $_POST['descuento'];
                                                                                                                    else echo "0.00" ?>">
                        </div>
                        <label>Total Pagar</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                            <input class="form-control" type="number" id="total" placeholder="Total a pagar" disabled>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="d-grid">
                            <button class="btn btn-danger" type="button" id="btnAccion">Generar Cotización</button>
                        </div>
                    </div>
                </div>
            </div>



            <!--HISTORIAL cotizaciones-->
            <div class="tab-pane fade" id="nav-historial" role="tabpanel" aria-labelledby="nav-historial-tab" tabindex="0">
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
                    <table class="table table-bordered table-striped table-hover nowrap" id="tblHistorial" style="width: 100%">
                        <thead>
                            <tr>
                                <th>Fecha Evento</th>
                                <th>Hora Evento</th>
                                <th>Total</th>
                                <th>Nit</th>
                                <th>Cliente</th>
                                <th>Evento</th>
                                <th>N° Cotización</th>
                                <th>Metodo Pago</th>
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
        </div>
    </div>
</div>

<!--FOOTER-->
<?php include_once './views/templates/footer.php'; ?>