 <?php
session_start();

$cpus = [
    ['id' => 1, 'nombre' => 'AMD Ryzen 9 7950X3D', 'precio' => 699.99, 'imagen' => 'https://grupodecme.com/cdn/shop/files/0be9a290-f261-42c0-9b38-0185e314eba9.jpg?v=1724165837'],
    ['id' => 2, 'nombre' => 'Intel Core i9-13900K', 'precio' => 599.99, 'imagen' => 'https://lapsonmexico.com/wp-content/uploads/2023/01/41rGgIVGb8L._AC_.jpg'],
    ['id' => 3, 'nombre' => 'AMD Ryzen 7 7800X3D', 'precio' => 449.99, 'imagen' => 'https://m.media-amazon.com/images/I/51mUlXh-JWL._AC_UF350,350_QL80_.jpg'],
    ['id' => 4, 'nombre' => 'Intel Core i7-13700K', 'precio' => 399.99, 'imagen' => 'https://m.media-amazon.com/images/I/515lU6LNpsL.jpg'],
    ['id' => 5, 'nombre' => 'AMD Ryzen 5 7600X', 'precio' => 299.99, 'imagen' => 'https://www.amd.com/content/dam/amd/en/images/products/processors/ryzen/2505503-ryzen-5-7600x.jpg'],
];

if (isset($_POST['agregar'])) {
    $productoId = $_POST['producto_id'];
    if (!isset($_SESSION['carrito'][$productoId])) {
        $producto = array_filter($cpus, fn($p) => $p['id'] == $productoId);
        $_SESSION['carrito'][$productoId] = [
            'nombre' => reset($producto)['nombre'],
            'precio' => reset($producto)['precio'],
            'imagen' => reset($producto)['imagen'],
            'cantidad' => 1,
        ];
    } else {
        $_SESSION['carrito'][$productoId]['cantidad']++;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGITALFORGE - CPUs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .store-name {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #000;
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
        .product-card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .card-body {
            flex-grow: 1;
        }
        .card-img-top {
            max-height: 400px;
            object-fit: cover;
        }
        .card {
            height: 500px;
        }
        footer {
            background-color: #343a40; /* Fondo oscuro */
            color: #ffffff; /* Texto claro */
            padding: 20px;
            text-align: center;
            margin-top: 30px;
            border: 1px solid #6c757d; /* Marco gris */
            border-radius: 5px; /* Bordes redondeados */
        }
        .social-buttons {
            margin-top: 10px;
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
        <h2 class="text-center">CPUs</h2>

        <div class="row">
            <?php foreach ($cpus as $cpu): ?>
                <div class="col-md-4">
                    <div class="card mb-4 product-card">
                        <img src="<?= $cpu['imagen'] ?>" class="card-img-top" alt="<?= $cpu['nombre'] ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= $cpu['nombre'] ?></h5>
                            <p class="card-text">$<?= number_format($cpu['precio'], 2) ?></p>
                            <form method="POST" action="cpus.php"> <!-- Cambia a cpus.php -->
                                <input type="hidden" name="producto_id" value="<?= $cpu['id'] ?>">
                                <button type="submit" name="agregar" class="btn btn-primary">Agregar al Carrito</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="productos.php" class="btn btn-secondary mt-3">Volver a Productos</a>
    </div>

    <footer>
        <p>Componentes y Tecnología de México DIGITALFORGE © 2024</p>
        <p>Pride | Configurar | Nosotros | Blog | Contacto | Preguntas frecuentes | Aviso legal | Términos y condiciones</p>
        <p>Oficinas (No se atienden clientes en esta ubicación)</p>
        <p>(52) 66-78-54-09-47 | digitalforgepc@gmail.com</p>
        <p>
            Av Luis Donaldo Colosio<br>
            Col. Murrieta 158-Local 13, Prados Del Centenario<br>
            CP. 83260<br>
            Hermosillo, Sonora, México
        </p>
        <div class="social-buttons">
            <a href="https://www.facebook.com/share/yYeL2SUzuBS58MDR/" class="btn btn-outline-light" target="_blank">Facebook</a>
            <a href="https://www.tiktok.com/@digital.forge1?_t=8qThD6cthi9&_r=1" class="btn btn-outline-light" target="_blank">TikTok</a>
            <a href="https://www.instagram.com/digitalforge15/profilecard/?igsh=enZ4NTB2eTd1NDd0" class="btn btn-outline-light" target="_blank">Instagram</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

