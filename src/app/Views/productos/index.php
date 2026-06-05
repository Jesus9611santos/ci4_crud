<!DOCTYPE html>
<html>
<head>
    <title>CRUD Productos</title>
</head>
<body>
    <h1>Lista de Productos</h1>
    <a href="<?= base_url('productos/crear') ?>">+ Agregar Nuevo Producto</a>
    <br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($productos as $p): ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><?php echo $p['nombre']; ?></td>
                <td>$<?php echo $p['precio']; ?></td>
                <td><?php echo $p['stock']; ?></td>
                <td>
                    <a href="<?php echo base_url('productos/editar/'.$p['id']); ?>">Editar</a> | 
                    <a href="<?php echo base_url('productos/eliminar/'.$p['id']); ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>