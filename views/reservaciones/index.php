<!--HEADER-->
<?php include_once './views/templates/header.php'; 
date_default_timezone_set('America/Guatemala');?>

<div class="card">
    <div class="card-body">
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-reservacion-tab" data-bs-toggle="tab" data-bs-target="#nav-reservacion" type="button" role="tab" aria-controls="nav-reservacion" aria-selected="true">reservacion</button>
                <button class="nav-link" id="nav-historial-tab" data-bs-toggle="tab" data-bs-target="#nav-historial" type="button" role="tab" aria-controls="nav-historial" aria-selected="false">Historial</button>
            </div>
        </nav>

        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-reservacion" role="tabpanel" aria-labelledby="nav-reservacion-tab" tabindex="0">
                <h5 class="card-title text-center"><i class="fa-solid fa-list-alt"></i>Nueva Reservación</h5>
                <hr>
                <div id='calendar'></div>
                <input type="hidden" id="fechaActual" value="<?php echo date('Y-m-d'); ?>">
            </div>

            <!--HISTORIAL reservacion-->
            <div class="tab-pane fade" id="nav-historial" role="tabpanel" aria-labelledby="nav-historial-tab" tabindex="0">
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
                                <th>N° Reservacion</th>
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

    <!-- Modal -->
    <div class="modal fade" id="modalReservacion" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reservación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <!--BUSQUEDA DE COTIZACIONES-->
                    <div class="row justify-content-between">
                        <div class="col-md-2">

                        </div>
                        <div class="col-md-8">
                            <label>#Cotización</label>
                            <div class="input-group mb-2">
                                <input type="hidden" id="idCotizacion">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input class="form-control" type="text" id="buscarCotizacion" placeholder="Buscar # Cotización">
                            </div>
                        </div>
                    </div>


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
                        <table class="table table-bordered table-striped table-hover" style="width: 100%;" id="tblnuevaReservacion">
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
                        <div class="col-md-8">
                            <label>Cliente</label>
                            <div class="input-group mb-2">
                                <input type="hidden" id="idCliente">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input class="form-control" type="text" id="buscarCliente" placeholder="Buscar Cliente">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Nit</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                                <input class="form-control" type="number" id="nit" placeholder="nit" disabled>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <label>Direccion</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                                <input class="form-control" type="text" id="direccion" placeholder="Direccion" disabled>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Vendedor</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input class="form-control" type="text" placeholder="Vendedor" disabled value="<?php echo $_SESSION['nombre_usuario'] . ' ' . $_SESSION['apellido_usuario'] ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label>Fecha Evento</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i></i></span>
                                <input class="form-control" type="date" id="fecha_evento" min="<?php echo date('Y-m-d'); ?>"> <!--disabled deshabilitar campo o old min="date('d-m-Y')"-->
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Fecha Entrega</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i></i></span>
                                <input class="form-control" type="date" id="fecha_entrega" min="<?php echo date('Y-m-d'); ?>"> <!-- para deshabilitar fechas anteriores en el calendario min=""-->
                            </div>
                        </div>


                        <div class="col-md-4">
                            <label>Total Pagar</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                <input class="form-control" type="number" id="total" placeholder="Total a pagar" disabled>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label for="metodo">Metodo de Pago</label>
                                <select id="metodo" class="form-control">
                                    <option value="CONTADO">CONTADO</option>
                                    <option value="CREDITO">CREDITO</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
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
                            <label for="hora_evento">Hora Evento</label>
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupSelect01"><i class=""></i></label>
                                <input id="hora_evento" class="form-control" type="time">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Descuento</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                <input class="form-control" type="number" id="descuento" placeholder="Descuento" value="<?php if (isset($_POST['descuento'])) echo $_POST['descuento'];
                                                                                                                        else echo "0.00" ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Abono</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text">
                                    <id class="fas fa-dollar-sign"></id>
                                </span>
                                <input class="form-control" type="number" id="abono" step="0.01" min="0.0">
                            </div>
                        </div>


                        <div class="col-md-12">
                            <label>Lugar</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text">
                                    <id class="fas fa-home"></id>
                                </span>
                                <input class="form-control" type="text" id="lugar" placeholder="Descripcion lugar">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label>Observación</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text">
                                    <id class=""></id>
                                </span>
                                <input class="form-control" type="text" id="observacion" placeholder="observacion">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Color</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i></i></span>
                                <input class="form-control" type="color" id="color" value="">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="d-grid">
                                <button class="btn btn-dark" type="button" id="btnAccion">Generar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--Modal reserva-->
    <div class="modal fade" id="modalEntrega" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Procesar Entrega</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="row justify-content-between">
                        <div class="col-md-12">
                            <input type="hidden" id="idReservacion">
                            <label>Cliente</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                                <input class="form-control" type="text" id="cliente_reserva" disabled>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Monto Abonado</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                <input class="form-control" type="text" id="monto_reserva" disabled>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Total</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                <input class="form-control" type="text" id="total_reserva" disabled>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label>Restante</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                <input class="form-control" type="text" id="restante_reserva" disabled>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <div class="col-md-4">
                        <button class="btn btn-primary" type="button" id="btnProcesar">Procesar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>

<!--FOOTER-->
<?php include_once './views/templates/footer.php'; ?>