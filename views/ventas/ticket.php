<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL . 'assets/css/ticket.css' ?>">
</head>

<body>
    <!--DATOS DE LA EMPRESA-->
    <img src="<?php echo BASE_URL . 'assets/images/logo_horeb2.jpg' ?>" alt="" width="72" height="52" style="border-radius: 10%; background-color: transparent; object-fit: cover;">
    <div class="datos-empresa">
        <h5><strong><?php echo $data['empresa']['nombre_empresa'] ?></strong></h5>
        <h5><strong>Nit: </strong><?php echo $data['empresa']['nit_empresa'] ?></h5>
        <h5><strong>Tel: </strong><?php echo $data['empresa']['telefono1'] ?></h5>
        <p><?php echo $data['empresa']['direccion'] ?></p>
        <p>N° #: <strong><?php echo $data['venta']['serie'] ?> </strong></p>
    </div>

    <h5 class="title">Datos del Cliente</h5>
    <div class="datos-info">
        <p><strong>Nit: </strong><?php echo $data['venta']['nit'] ?></p>
        <p><strong>Nombre: </strong><?php echo $data['venta']['nombre'] ?></p>
        <p><strong>Telefono: </strong><?php echo $data['venta']['telefono'] ?></p>
    </div>


    <!--DATOS DE LA COMPRA-->
    <h5 class="title">Detalle de los Productos</h5>
    <table>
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
            $productos = json_decode($data['venta']['productos'], true);
            foreach ($productos as $valor) { ?>
                <tr>
                    <td><?php echo $valor['cantidad'] ?></td>
                    <td><?php echo $valor['nombre'] ?></td>
                    <td><?php echo number_format($valor['precio'], 2) ?></td>
                    <td><?php echo number_format($valor['cantidad'] * $valor['precio'], 2) ?></td>
                </tr>
            <?php } ?>
            <tr>
                <td class="text-left" colspan="3">Descuento</td>
                <td class="text-left"><?php echo number_format($data['venta']['descuento'], 2) ?></td>
            </tr>
            <tr>
                <td class="text-left" colspan="3">Total</td>
                <td class="text-left"><?php echo number_format($data['venta']['total'] - $data['venta']['descuento'], 2) ?></td>
            </tr>
        </tbody>
    </table>
    <div class="mensaje">
        <?php if ($data['venta']['metodo'] == 'CREDITO') { ?>
            <h4>CREDITO</h4>
        <?php } ?>

        <?php echo $data['empresa']['mensaje']; ?>

        <?php if ($data['venta']['estado'] == 0) { ?>
            <h1>Venta Anulada</h1>
        <?php } ?>
    </div>
</body>

</html>