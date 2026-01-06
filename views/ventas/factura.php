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
                    <span class="factura">Factura</span>
                    <p>N°: <strong><?php echo $data['venta']['serie']?> </strong></p>
                    <p><strong>Fecha: </strong> <?php echo $data['venta']['fecha']?></p>
                    <p><strong>Hora: </strong><?php echo $data['venta']['hora']?></p>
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
                    <?php echo $data['venta']['nit'] ?>
                </p>
            </td>
            <td>
                <p>
                    <strong>Nombre: </strong>
                    <?php echo $data['venta']['nombre'] ?>
                </p>
            </td>
        </tr>
        <tr>
            <td>
                <p>
                    <strong>Telefono: </strong>
                    <?php echo $data['venta']['telefono'] ?>
                </p>
            </td>
            <td>
                <p>
                    <strong>Dirección: </strong>
                    <?php echo $data['venta']['direccion'] ?>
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
            $productos = json_decode($data['venta']['productos'], true);
            // Calcular con el IVA incluido 
            $subTotal = $data['venta']['total'] / 1.12;
            $iva = $data['venta']['total'] - $subTotal;
            $descuento = $data['venta']['descuento'];
            $total = $data['venta']['total'] - $descuento;

            // Calcular sin IVA 
            //$subTotal = $data['venta']['total'];
            //$iva = $subTotal * 0.12;
            //$total = $subTotal + $iva;
            
            foreach ($productos as $valor) {?>
            <tr>
                <td><?php echo $valor['cantidad'] ?></td>
                <td><?php echo $valor['nombre'] ?></td>
                <td><?php echo number_format($valor['precio'], 2) ?></td>
                <td><?php echo number_format($valor['cantidad'] * $valor['precio'], 2) ?></td>
            </tr>
            <?php } ?>
            <tr class="total">
                <td class="text-left" colspan="3">SubTotal</td>
                <td class="text-left"><?php echo number_format($subTotal, 2) ?></td>
            </tr>
            <tr class="total">
                <td class="text-left" colspan="3">Descuento</td>
                <td class="text-left"><?php echo number_format($descuento, 2) ?></td>
            </tr>
            <tr class="total">
                <td class="text-left" colspan="3">IVA 12%</td>
                <td class="text-left"><?php echo number_format($iva, 2) ?></td>
            </tr>
            <tr class="total">
                <td class="text-left" colspan="3">Total</td>
                <td class="text-left"><?php echo number_format($total, 2) ?></td>
            </tr>
        </tbody>
    </table>
    <div class="mensaje">
        <?php if($data['venta']['metodo'] == 'CREDITO') {?>
            <h4>CREDITO</h4>
        <?php } ?>
        <?php echo $data['empresa']['mensaje'];?>
        
        <?php if($data['venta']['estado'] == 0) { ?>
            <h1>venta Anulada</h1>
        <?php }?>
    </div>
</body>
</html>