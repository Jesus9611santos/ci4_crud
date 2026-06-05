<!DOCTYPE html>
<html>
<head>
    <title>Crear Producto</title>
</head>
<body>
    <h1>Nuevo Producto</h1>
    <form action="<?php echo base_url('productos/guardar'); ?>" method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" required><br><br>

        <label>Stock:</label><br>
        <input type="number" name="stock" required><br><br>

        <button type="submit">Guardar</button>
        <a href="<?php echo base_url('productos'); ?>">Cancelar</a>
    </form>
</body>
</html>