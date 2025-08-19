 <?php
session_start();

if (isset($_POST['eliminar'])) {
    $productoId = $_POST['producto_id'];
    unset($_SESSION['carrito'][$productoId]);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGITALFORGE - Carrito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .store-name {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #000; /* Cambia el color si lo prefieres */
        }
        .profile-button {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #fff; /* Borde blanco */
            background-color: #007bff; /* Color de fondo */
        }
        .profile-button img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">
    <div class="store-name">DIGITALFORGE</div>
    
    <!-- Botón de perfil -->
    <a href="perfil.php" class="profile-button">
        <img src="https://media.istockphoto.com/id/1495088043/es/vector/icono-de-perfil-de-usuario-avatar-o-icono-de-persona-foto-de-perfil-s%C3%ADmbolo-de-retrato.jpg?s=612x612&w=0&k=20&c=mY3gnj2lU7khgLhV6dQBNqomEGj3ayWH-xtpYuCXrzk=" alt="Perfil">
    </a>
    
    <div class="container mt-5">
        <h2 class="text-center">Carrito de Compras</h2>

        <h4>Productos en el Carrito</h4>
        <ul class="list-group">
            <?php if (!empty($_SESSION['carrito'])): ?>
                <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <img src="<?= $item['imagen'] ?>" alt="<?= $item['nombre'] ?>" style="width: 50px; height: auto; margin-right: 10px;"> 
                            <div>
                                <?= $item['nombre'] ?> - Cantidad: <?= $item['cantidad'] ?> - Precio: $<?= number_format($item['precio'], 2) ?>
                            </div>
                        </div>
                        <form method="POST" action="carrito.php">
                            <input type="hidden" name="producto_id" value="<?= $id ?>">
                            <button type="submit" name="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="list-group-item">El carrito está vacío.</li>
            <?php endif; ?>
        </ul>
        
        <a href="productos.php" class="btn btn-secondary mt-3">Volver a Productos</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
