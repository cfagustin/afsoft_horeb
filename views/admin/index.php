<!--HEADER-->
<?php include_once './views/templates/header.php'; ?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title text-center">Datos de la Empresa</h5>
        <hr>
        <form class="p-4" id="formulario" autocomplete="off">
            <!--RECUPERAR EL ID DE CONFIGURACION AL ACTUALIZAR-->
            <input type="hidden" id="id" name="id" value="<?php echo $data['empresa']['id_configuracion']; ?>">
            <div class="row">
                <div class="col-lg-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        <input type="number" id="nit" name="nit" class="form-control" value="<?php echo $data['empresa']['nit_empresa']; ?>"  placeholder="Ingresar nit empresa" aria-label="Username" >
                    </div>
                    <span id="errorNit" class="text-danger"></span>
                </div>
                <div class="col-lg-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-list"></i></span>
                        <input type="text" id="nombre" name="nombre" class="form-control" value="<?php echo $data['empresa']['nombre_empresa']; ?>" placeholder="Nombre empresa" aria-label="Username">
                    </div>
                    <span id="errorNombre" class="text-danger"></span>
                </div>
                <div class="col-lg-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-home"></i></span>
                        <input type="text" id="direccion" name="direccion" class="form-control" value="<?php echo $data['empresa']['direccion']; ?>" placeholder="Ingresar direccion" aria-label="Username">
                    </div>
                    <span id="errorDireccion" class="text-danger"></span>
                </div>
                <div class="col-lg-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="number" id="telefono1" name="telefono1" class="form-control" value="<?php echo $data['empresa']['telefono1']; ?>" placeholder="Ingresar telefono1" aria-label="Username">
                    </div>
                    <span id="errorTelefono1" class="text-danger"></span>
                </div>
                <div class="col-lg-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="number" id="telefono2" name="telefono2" class="form-control" value="<?php echo $data['empresa']['telefono2']; ?>" placeholder="Ingresar telefono2" aria-label="Username">
                    </div>
                    <span id="errorTelefono2" class="text-danger"></span>
                </div>
                <div class="col-lg-4 mb-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-percent"></i></span>
                        <input type="text" id="impuesto" name="impuesto" class="form-control" value="<?php echo $data['empresa']['impuesto']; ?>" placeholder="Ingresar impuesto (opcional)" aria-label="Username">
                    </div>
                    <span id="errorImpuesto" class="text-danger"></span>
                </div>
                <div class="col-lg-8 mb-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="correo" name="correo" class="form-control" value="<?php echo $data['empresa']['correo']; ?>" placeholder="Ingresar correo" aria-label="Username">
                    </div>
                    <span id="errorCorreo" class="text-danger"></span>
                </div>
                <div class="col-lg-8 mb-2">
                    <div class="form-group">
                        <textarea id="mensaje" class="form-control" name="mensaje" rows="3" placeholder="Ingresar mensaje (opcional)"><?php echo $data['empresa']['mensaje']; ?></textarea>
                    </div>
                    <span id="errorMensaje" class="text-danger"></span>
                </div>
            </div>
            <div class="text-end">
                <button class="btn btn-primary" type="submit" id="btnAccion">Actualizar</button>
            </div>
        </form>
    </div>
</div>



<!--FOOTER-->
<?php include_once './views/templates/footer.php'; ?>