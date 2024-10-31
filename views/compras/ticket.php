<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL .'assets/css/ticket.css'?>">
</head>
<body>
    <!--DATOS DE LA EMPRESA-->
    <img src="<?php echo BASE_URL .'assets/images/logoEmpresa.png' ?>" alt="">
    <div class="datos-empresa">
        <p><?php echo $data['empresa']['nombre_empresa'] ?></p>
        <p><?php echo $data['empresa']['telefono1'] ?></p>
        <p><?php echo $data['empresa']['direccion'] ?></p>
    </div>
    
    <h5 class="title">Datos del Proveedor</h5>
    <div class="datos-info">
        <p><strong>Nit: </strong><?php echo $data['compra']['nit'] ?></p>
        <p><strong>Nombre: </strong><?php echo $data['compra']['nombre'] ?></p>
        <p><strong>Telefono: </strong><?php echo $data['compra']['telefono'] ?></p>
    </div>


    <!--DATOS DE LA COMPRA-->
    <h5 class="title">Detalle de los Productos</h5>
    <table>
        <thead>
            <tr>
                <th colspan="1">Cant</th>
                <th colspan="1">Descripción</th>
                <th colspan="1">Precio</th>
                <th colspan="1">SubTotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $productos = json_decode($data['compra']['productos'], true);  
            foreach ($productos as $valor) {?>
            <tr>
                <td colspan="1"><?php echo $valor['cantidad'] ?></td>
                <td colspan="1"><?php echo $valor['nombre'] ?></td>
                <td colspan="1"><?php echo number_format($valor['precio'], 2) ?></td>
                <td colspan="1"><?php echo number_format($valor['cantidad'] * $valor['precio'], 2) ?></td>
            </tr>
            <?php } ?>
            <tr>
                <td class="text-left" colspan="3">Total</td>
                <td class="text-left"><?php echo number_format($data['compra']['total'], 2) ?></td>
            </tr>
        </tbody>
    </table>
    <div class="mensaje">
        <?php echo $data['empresa']['mensaje'];?>

        <?php if($data['compra']['estado'] == 0) { ?>
        <h1>Compra Anulada</h1>
    <?php }?>
    </div>
</body>
</html>