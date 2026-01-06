<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL .'assets/css/factura.css'?>">
</head>
<body>

    <table id="datos-empresa">
        <tr>
            <td class="logo">
                <img src="<?php echo BASE_URL .'assets/images/logo_horeb2.jpg' ?>" alt=""  width="96" height="96" style="border-radius: 10%; background-color: transparent; object-fit: cover;">
            </td>
            <td class="info-empresa">
                <h3><strong> <?php echo $data['empresa']['nombre_empresa'] ?></strong> </h3>
                <p><strong>Nit: </strong><?php echo $data['empresa']['nit_empresa'] ?></p>
                <p><strong>Telefono: </strong> <?php echo $data['empresa']['telefono1'] ?></p>
                <p><strong>Dirección: </strong> <?php echo $data['empresa']['direccion'] ?></p>
            </td>
            <td class="info-venta">
                <div class="container-factura">
                    <span class="factura">Abono</span>
                    <p>N°: <strong><?php echo $data['credito']['id_credito']?> </strong></p>
                    <p><strong>Fecha: </strong> <?php echo $data['credito']['fecha']?></p>
                    <p><strong>Hora: </strong><?php echo $data['credito']['hora']?></p>
                </div>
            </td>
        </tr>
    </table>

    <!--Datos del Proveedor-->
    <h5 class="title">Datos del Cliente</h5>
    <table id="container-proveedor">
        <tr>
            <td>
                <p>
                    <strong>Nit: </strong>
                    <?php echo $data['credito']['nit'] ?>
                </p>
            </td>
            <td>
                <p>
                    <strong>Nombre: </strong>
                    <?php echo $data['credito']['nombre'] ?>
                </p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <strong>Telefono: </strong>
                    <?php echo $data['credito']['telefono'] ?>
                </p>
            </td>
            <td>
                <p>
                    <strong>Dirección: </strong>
                    <?php echo $data['credito']['direccion'] ?>
                </p>
            </td>
        </tr>
    </table>

    <!--DATOS DE LA venta-->
    <h5 class="title">Detalle de los Productos</h5>
    <table id="container-producto">
        <thead>
            <tr>
                <th>Cant</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>SubTotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $productos = json_decode($data['credito']['productos'], true);
        
            foreach ($productos as $valor) {?>
            <tr>
                <td><?php echo $valor['cantidad'] ?></td>
                <td><?php echo $valor['nombre'] ?></td>
                <td><?php echo number_format($valor['precio'], 2) ?></td>
                <td><?php echo number_format($valor['cantidad'] * $valor['precio'], 2) ?></td>
            </tr>
            <?php } ?>
            
            <tr class="total">
                <td class="text-right" colspan="3">Monto</td>
                <td class="text-right"><?php echo number_format($data['credito']['monto'], 2) ?></td>
            </tr>
        </tbody>
    </table>


    <!--DATOS DE LOS ABONOS-->
    <h5 class="title">Detalle de los Abonos</h5>
    <table id="container-producto">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Abono</th>
                
            </tr>
        </thead>
        <tbody>
            <?php 
            $abonado = 0;
            foreach ($data['abono'] as $valor) {
                $abonado += $valor['abono'];?>
            <tr>
                <td class="text-center"><?php echo $valor['fecha'] ?></td>
                <td class="text-center"><?php echo number_format($valor['abono'], 2) ?></td>
            </tr>
            <?php } ?>
            
            <tr class="total">
                <td class="text-right" >Abonado</td>
                <td class="text-right"><?php echo number_format($abonado, 2) ?></td>
            </tr>

            <tr class="total">
                <td class="text-right" >Restante</td>
                <td class="text-right"><?php echo number_format($data['credito']['monto'] - $abonado, 2) ?></td>
            </tr>
        </tbody>
    </table>
    <div class="mensaje">
        <?php echo $data['empresa']['mensaje'];?>
        
        <?php if($data['credito']['estado'] == 0) { ?>
            <h1>CREDITO FINALIZADO</h1>
        <?php } else{ ?>
            <h1>CREDITO PENDIENTE</h1> 
        <?php }?>
    </div>
</body>
</html>