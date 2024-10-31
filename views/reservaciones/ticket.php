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
    <img src="<?php echo BASE_URL . 'assets/images/logoEmpresa.png' ?>" alt="">
    <div class="datos-empresa">
        <p><?php echo $data['empresa']['nombre_empresa'] ?></p>
        <p><?php echo $data['empresa']['telefono1'] ?></p>
        <p><?php echo $data['empresa']['direccion'] ?></p>
        <p>N°: <strong><?php echo $data['reservacion']['serie'] ?> </strong></p>
        <p>Fecha: <?php echo $data['reservacion']['fecha_evento'] ?></p>
        <p>Hora Evento: <?php echo $data['reservacion']['hora'] ?></p>
    </div>

    <h5 class="title">Datos del Cliente</h5>
    <div class="datos-info">
        <p><strong>Nit: </strong><?php echo $data['reservacion']['nit'] ?></p>
        <p><strong>Nombre: </strong><?php echo $data['reservacion']['nombre'] ?></p>
        <p><strong>Telefono: </strong><?php echo $data['reservacion']['telefono'] ?></p>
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
            $productos = json_decode($data['reservacion']['productos'], true);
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
                <td class="text-left"><?php echo number_format($data['reservacion']['descuento'], 2) ?></td>
            </tr>
            <tr>
                <td class="text-left" colspan="3">Total</td>
                <td class="text-left"><?php echo number_format($data['reservacion']['total'] - $data['reservacion']['descuento'], 2) ?></td>
            </tr>
        </tbody>
    </table>
    <div class="mensaje">
        <?php if ($data['reservacion']['estado'] == 0) { ?>
            <h3>MOBILIARIO ENTREGADO</h3>
        <?php } else { ?>
            <h3>MOBILIARIO POR ENTREGAR</h3>
        <?php } ?>
        <h4>Metodo: <?php echo $data['reservacion']['metodo'] ?></h4>
        <?php echo $data['empresa']['mensaje']; ?>
    </div>
</body>

</html>