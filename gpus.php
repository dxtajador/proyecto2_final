 <?php
session_start();

$gpus = [
    ['id' => 1, 'nombre' => 'NVIDIA GeForce RTX 4090', 'precio' => 1599.99, 'imagen' => 'https://www.nvidia.com/content/dam/en-zz/Solutions/geforce/ada/rtx-4090/geforce-ada-4090-web-og-1200x630.jpg'],
    ['id' => 2, 'nombre' => 'AMD Radeon RX 7900 XTX', 'precio' => 999.99, 'imagen' => 'https://www.yucatanalamano.com/wp-content/uploads/2022/11/AMD-lanza-la-nueva-arquitectura-grafica-RDNA-3-con-las-Radeon-RX-7900-XTX-y-RX-7900-XT-1000x540.jpg'],
    ['id' => 3, 'nombre' => 'NVIDIA GeForce RTX 4080', 'precio' => 1199.99, 'imagen' => 'https://www.nvidia.com/content/dam/en-zz/Solutions/geforce/ada/rtx-4080/geforce-rtx-4080-super-og-1200x630.jpg'],
    ['id' => 4, 'nombre' => 'AMD Radeon RX 7800 XT', 'precio' => 699.99, 'imagen' => 'https://cdn.videocardz.com/1/2023/09/SAPPHIRE-RX7800XT-HERO.jpg'],
    ['id' => 5, 'nombre' => 'NVIDIA GeForce RTX 4070 Ti', 'precio' => 849.99, 'imagen' => 'https://locosxlosjuegos.com/wp-content/uploads/2023/04/geforce-ada-4070-family-og-1200x630-1.jpg'],
];

if (isset($_POST['agregar'])) {
    $productoId = $_POST['producto_id'];
    if (!isset($_SESSION['carrito'][$productoId])) {
        $producto = array_filter($gpus, fn($p) => $p['id'] == $productoId);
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
    <title>DIGITALFORGE - GPUs</title>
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
        .product-card {
            height: 100%; /* Hace que todas las tarjetas sean del mismo tamaño */
            display: flex;
            flex-direction: column;
        }
        .card-body {
            flex-grow: 1; /* Permite que el cuerpo de la tarjeta crezca */
        }
        .card-img-top {
            max-height: 400px; /* Aumenta la altura máxima para las imágenes */
            object-fit: cover; /* Mantiene la proporción de aspecto de la imagen */
        }
        .card {
            height: 500px; /* Aumenta la altura fija para cada tarjeta */
        }
        footer {
            background-color: #343a40; /* Fondo oscuro */
            color: #ffffff; /* Texto claro */
            padding: 20px;
            text-align: center;
            margin-top: 30px;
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
        <h2 class="text-center">GPUs</h2>

        <div class="row">
            <?php foreach ($gpus as $gpu): ?>
                <div class="col-md-4">
                    <div class="card mb-4 product-card">
                        <img src="<?= $gpu['imagen'] ?>" class="card-img-top" alt="<?= $gpu['nombre'] ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= $gpu['nombre'] ?></h5>
                            <p class="card-text">$<?= number_format($gpu['precio'], 2) ?></p>
                            <form method="POST" action="gpus.php">
                                <input type="hidden" name="producto_id" value="<?= $gpu['id'] ?>">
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