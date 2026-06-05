<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
</head>
<body>
    <h1>Editar Producto</h1>
    <form action="<?php echo base_url('productos/actualizar/'.$producto['id']); ?>" method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>" required><br><br>

        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required><br><br>

        <label>Stock:</label><br>
        <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required><br><br>

        <button type="submit">Actualizar</button>
        <a href="<?php echo base_url('productos'); ?>">Cancelar</a>
    </form>
</body>
</html>