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
                    <li><a class="dropdown-item" href="<?php echo BASE_URL . '' . 'productos/reporteEXCEL'; ?>"><i class="fas fa-file-pdf text-success"></i> Reporte Excel</a>
                    </li>
                    <li><a class="dropdown-item" href="<?php echo BASE_URL . '' . 'productos/generarBarcode'; ?>" target="_blank"><i class="fas fa-barcode"></i> Genera Barcode</a>
                    </li>
                    <li><a class="dropdown-item" href="<?php echo BASE_URL . '' . 'productos/inactivos'; ?>"><i class="fa-solid fa-person-arrow-down-to-line text-danger"></i> Inactivos</a>
                    </li>
                </ul>
            </div>
        </div>
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-productos-tab" data-bs-toggle="tab" data-bs-target="#nav-productos" type="button" role="tab" aria-controls="nav-productos" aria-selected="true">Productos</button>
                <button class="nav-link" id="nav-nuevo-tab" data-bs-toggle="tab" data-bs-target="#nav-nuevo" type="button" role="tab" aria-controls="nav-nuevo" aria-selected="false">Nuevo</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active mt-2" id="nav-productos" role="tabpanel" aria-labelledby="nav-productos-tab" tabindex="0">
                <h5 class="card-title text-center"><i class="fas fa-user"></i> Listado de Productos</h5>
                <hr>

                <div class="table-resposive">
                    <table class="table table-bordered table-striped table-hover nowrap" id="tblProductos" style="width: 100%">
                        <thead>
                            <tr>
                                <th>CODIGO</th>
                                <th>DESCRIPCION</th>
                                <th>PRECIO_COMPRA</th>
                                <th>PRECIO_VENTA</th>
                                <th>STOCK</th>
                                <th>MEDIDA</th>
                                <th>CATEGORIA</th>
                                <th>FOTO</th>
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
                    <!--RECUPERAR EL ID DEL PRODUCTO A EDITAR-->
                    <input type="hidden" id="id" name="id">
                    <!--RECUPERAR EL ID DEL IMAGEN A EDITAR-->
                    <input type="hidden" name="foto_actual" id="foto_actual">
                    <div class="row">
                        <div class="col-lg-4 mb-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-barcode"></i></span>
                                <input type="text" id="codigo" name="codigo" class="form-control" placeholder="Ingresar codigo" aria-label="Username">
                            </div>
                            <span id="errorCodigo" class="text-danger"></span>
                        </div>
                        <div class="col-lg-8 mb-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-list-alt"></i></span>
                                <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Ingresar descripcion" aria-label="Username">
                            </div>
                            <span id="errorDescripcion" class="text-danger"></span>
                        </div>
                        <div class="col-lg-4 mb-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                                <input type="number" id="precio_compra" name="precio_compra" step="0.01" min="0.01" class="form-control" placeholder="Ingresar precio_compra" aria-label="Username">
                            </div>
                            <span id="errorPrecioCompra" class="text-danger"></span>
                        </div>
                        <div class="col-lg-4 mb-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                                <input type="number" id="precio_venta" name="precio_venta" step="0.01" min="0.01" class="form-control" placeholder="Ingresar precio_venta" aria-label="Username">
                            </div>
                            <span id="errorPrecioVenta" class="text-danger"></span>
                        </div>
                        <div class="col-lg-4 mb-2">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                                <input type="number" id="stock" name="stock" class="form-control" placeholder="Ingresar stock" aria-label="Username">
                            </div>
                            <span id="errorStock" class="text-danger"></span>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label for="foto">Medida</label>
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupSelect01"><i class="fas fa-id-card"></i></label>
                                <select class="form-select" id="medida" name="medida">
                                    <option selected value="">Seleccionar</option>
                                    <?php foreach ($data['medidas'] as $medida) { ?>
                                        <option value="<?php echo $medida['id_medida']; ?>"><?php echo $medida['medida']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <span id="errorMedida" class="text-danger"></span>
                        </div>
                        <div class="col-lg-3 mb-2">
                            <label for="foto">Categoria</label>
                            <div class="input-group">
                                <label class="input-group-text" for="inputGroupSelect01"><i class="fas fa-id-card"></i></label>
                                <select class="form-select" id="categoria" name="categoria">
                                    <option selected value="">Seleccionar</option>
                                    <?php foreach ($data['categorias'] as $categoria) { ?>
                                        <option value="<?php echo $categoria['id_categoria']; ?>"><?php echo $categoria['categoria']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <span id="errorCategoria" class="text-danger"></span>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="foto">foto (Opcional)</label>
                                <input id="foto" class="form-control" type="file" name="foto">
                            </div>
                            <div id="containerPreview">
                                
                            </div>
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