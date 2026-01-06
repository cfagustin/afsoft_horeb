<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>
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
                    <span class="factura">MOVIMIENTOS</span>
                    <?php if ($data['actual']) {?>
                    <p>Actual</p>
                    <p><?php echo $_SESSION['nombre_usuario']?></p>
                    <?php }else{?>
                        <p>N°: <strong><?php echo $data['idCaja']; ?></strong></p>
                    <?php } ?>
                </div>
            </td>
        </tr>
    </table>

    <!--DATOS DE MOVIMIENTOS-->
    <table id="container-producto">
        <thead>
            <tr>
                <th>Montol Inicial</th>
                <th>Ingresos</th>
                <th>Egresos</th>
                <th>Gastos</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $data['movimientos']['montoInicialDecimal'] ?></td>
                <td><?php echo $data['movimientos']['ingresosDecimal'] ?></td>
                <td><?php echo $data['movimientos']['egresosDecimal'] ?></td>
                <td><?php echo $data['movimientos']['gastosDecimal'] ?></td>
                <td><?php echo $data['movimientos']['saldoDecimal'] ?></td>
            </tr>
        </tbody>
    </table>
    <div class="mensaje">
        <?php echo $data['empresa']['mensaje'];?>
    </div>
</body>
</html>