<!--HEADER-->
<?php include_once './views/templates/header.php'; ?>

<div class="container">
    <div class="main-body">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="<?php echo BASE_URL . 'assets/images/user.png'; ?>" alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
                            <div class="mt-3">
                                <h4><?php echo $data['usuario']['nombres'] . ' ' . $data['usuario']['apellidos']; ?></h4>
                                <p class="text-muted font-size-sm"><i class="fas fa-user"></i><?php echo $data['usuario']['perfil'] ?></p>
                                <p class="text-secondary mb-1"><i class="fas fa-envelope"></i><?php echo $data['usuario']['correo'] ?></p>
                                <p class="text-muted font-size-sm"><i class="fas fa-home"></i><?php echo $data['usuario']['direccion'] ?></p>
                                <p class="text-muted font-size-sm"><i class="fas fa-phone"></i><?php echo $data['usuario']['telefono'] ?></p>
                                <hr>
                                <h5>Fecha Registro</h5>
                                <p class="text-muted font-size-sm"></i><?php echo $data['usuario']['fecha'] ?></p>
                                <hr>
                                <h5>Rol</h5>
                                <p class="text-muted font-size-sm"></i><?php echo ($data['usuario']['rol'] == 1) ? 'ADMINISTRADOR' : 'VENDEDOR'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <form id="formularioPerfil" autocomplete="off">
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Nombres</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="text" class="form-control" id="nombrePerfil" name="nombrePerfil" value="<?php echo $data['usuario']['nombres']; ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Apellidos</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="text" class="form-control" id="apellidoPerfil" name="apellidoPerfil" value="<?php echo $data['usuario']['apellidos']; ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Correo</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="text" class="form-control" id="correoPerfil" name="correoPerfil" value="<?php echo $data['usuario']['correo']; ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Telefono</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="text" class="form-control" id="telefonoPerfil" name="telefonoPerfil" value="<?php echo $data['usuario']['telefono']; ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Dirección</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="text" class="form-control" id="direccionPerfil" name="direccionPerfil" value="<?php echo $data['usuario']['direccion']; ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Perfil</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="text" class="form-control" id="perfil" name="perfil" value="<?php echo $data['usuario']['perfil']; ?>" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <label for="">Contraseña Actual</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="claveActualPerfil" name="claveActualPerfil" placeholder="Ingrese contraseña actual" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="">Contraseña Nueva</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i> </span>
                                        <input type="password" class="form-control" id="claveNuevaPerfil" name="claveNuevaPerfil" placeholder="Ingrese nueva contraseña" />
                                    </div>
                                </div>
                            </div>
<!--
                            <div class="row mb-3">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Perfil Icono</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="file" class="form-control" id="fotoPerfil" name="fotoPerfil"/>
                                </div>
                            </div>
-->
                            <div class="row">
                                <div class="col-sm-3"></div>
                                <div class="col-sm-9 text-secondary">
                                    <input type="submit" class="btn btn-primary px-4" id="btnGuardarPerfil" value="Guardar Perfil" />
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--FOOTER-->
<?php include_once './views/templates/footer.php'; ?>