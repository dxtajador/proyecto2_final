 <?php
session_start();

$productos = [
    ['id' => 1, 'nombre' => 'PC Gamer XYZ', 'precio' => 999.99, 'imagen' => 'https://atlasgaming.ma/wp-content/uploads/2023/06/Atlas-Gaming-XYZ.jpg'],
    ['id' => 2, 'nombre' => 'Laptop Ultradelgada', 'precio' => 799.99, 'imagen' => 'https://m.media-amazon.com/images/I/41fXKlpkzfL._AC_UF894,1000_QL80_.jpg'],
    ['id' => 3, 'nombre' => 'Monitor 27"', 'precio' => 299.99, 'imagen' => 'https://m.media-amazon.com/images/I/710EZdVsZsL._AC_UF894,1000_QL80_.jpg'],
    ['id' => 4, 'nombre' => 'Teclado Mecánico', 'precio' => 89.99, 'imagen' => 'https://m.media-amazon.com/images/I/61s4tkd2zIL._AC_UF350,350_QL80_.jpg'],
    ['id' => 5, 'nombre' => 'Mouse Gamer', 'precio' => 49.99, 'imagen' => 'https://doto.vtexassets.com/arquivos/ids/176458/logitech-g502-mouse-LOG-910-005469-doto-mexico-vista-general.jpg?v=637915370759670000'],
    ['id' => 6, 'nombre' => 'Auriculares Inalámbricos', 'precio' => 129.99, 'imagen' => 'https://m.media-amazon.com/images/I/71xNjrzG69L._AC_UF1000,1000_QL80_.jpg'],
    ['id' => 7, 'nombre' => 'Silla Gaming', 'precio' => 149.99, 'imagen' => 'https://m.media-amazon.com/images/I/71Z03VRBWlL.jpg'],
    ['id' => 8, 'nombre' => 'Webcam 1080p', 'precio' => 89.99, 'imagen' => 'https://m.media-amazon.com/images/I/61-K2lXmHQL._AC_UF894,1000_QL80_.jpg'],
    ['id' => 9, 'nombre' => 'Microfono USB', 'precio' => 99.99, 'imagen' => 'https://m.media-amazon.com/images/I/71QA6YdFbfL._AC_UF1000,1000_QL80_.jpg'],
    ['id' => 10, 'nombre' => 'Estación de Acoplamiento', 'precio' => 129.99, 'imagen' => 'https://cdn.shopify.com/s/files/1/0610/7640/6438/files/What_is_a_docking_station2.jpg?v=1678073138'],
    ['id' => 11, 'nombre' => 'SSD Externo 1TB', 'precio' => 149.99, 'imagen' => 'https://resources.sanborns.com.mx/imagenes-sanborns-ii/1200/740617338515_3.jpg?scale=500&qlty=75'],
    ['id' => 12, 'nombre' => 'Cámara DSLR', 'precio' => 599.99, 'imagen' => 'https://images.cdn.us-central1.gcp.commercetools.com/f7c8f2bb-aff1-4581-a826-1ad2527be222/FrontLeft-1581_D7500-tKe4cf-D.png'],
    ['id' => 13, 'nombre' => 'Tarjeta Gráfica RTX 3060', 'precio' => 499.99, 'imagen' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQmT7jpmxfwjJ2gjWY8QfF7WurTDflFCl_esA&s'],
    ['id' => 14, 'nombre' => 'Router WiFi 6', 'precio' => 199.99, 'imagen' => 'https://dlcdnwebimgs.asus.com/files/media/3483edfa-654a-4737-9f7c-20223af9ab0f/v1/img/wifi6e/product/rog-rapture-gt-axe-11000.png'],
    ['id' => 15, 'nombre' => 'Impresora Inalámbrica', 'precio' => 129.99, 'imagen' => 'https://m.media-amazon.com/images/I/71lSQ3vl3mL._AC_UF1000,1000_QL80_.jpg'],
    ['id' => 16, 'nombre' => 'Disco Duro 2TB', 'precio' => 89.99, 'imagen' => 'https://http2.mlstatic.com/D_NQ_NP_867737-MLA46482739648_062021-O.webp'],
    ['id' => 17, 'nombre' => 'Gafas de Realidad Virtual', 'precio' => 399.99, 'imagen' => 'https://i.blogs.es/83bea8/1366_2000/650_1200.jpeg'],
    ['id' => 18, 'nombre' => 'Hub USB', 'precio' => 29.99, 'imagen' => 'https://m.media-amazon.com/images/I/61cg1AdFLoL.jpg'],
    ['id' => 19, 'nombre' => 'Lámpara LED RGB', 'precio' => 39.99, 'imagen' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0PbXf1NPT-NCA48InlYWoFgQyi3UgS86MfA&s'],
    ['id' => 20, 'nombre' => 'Soporte para Monitor', 'precio' => 49.99, 'imagen' => 'https://ss637.liverpool.com.mx/xl/1139213498.jpg'],
    ['id' => 21, 'nombre' => 'Alfombrilla Gaming', 'precio' => 19.99, 'imagen' => 'https://http2.mlstatic.com/D_NQ_NP_974251-MLU73180200507_112023-O.webp'],
    ['id' => 22, 'nombre' => 'Cargador Inalámbrico', 'precio' => 29.99, 'imagen' => 'https://m.media-amazon.com/images/I/516OKjgV+AL._AC_UF1000,1000_QL80_.jpg'],
    ['id' => 21, 'nombre' => 'Alfombrilla Gaming', 'precio' => 19.99, 'imagen' => 'https://m.media-amazon.com/images/I/71ZSdCbfRGL._AC_UF1000,1000_QL80_.jpg'],
    ['id' => 22, 'nombre' => 'Cargador Inalámbrico', 'precio' => 29.99, 'imagen' => 'https://www.ikea.com/mx/es/images/products/livboj-cargador-inalambrico-blanco__0716066_pe730681_s5.jpg?f=s'],
];

if (isset($_POST['agregar'])) {
    $productoId = $_POST['producto_id'];
    if (!isset($_SESSION['carrito'][$productoId])) {
        $producto = array_filter($productos, fn($p) => $p['id'] == $productoId);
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
    <title>DIGITALFORGE - Productos</title>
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
            width: 50px; /* Ajusta el tamaño según sea necesario */
            height: 50px; /* Ajusta el tamaño según sea necesario */
            border-radius: 50%; /* Hace el botón redondo */
            overflow: hidden; /* Oculta lo que sobresale */
            border: 2px solid #007bff; /* Borde azul */
        }
        .profile-button img {
            width: 100%; /* Ocupa todo el ancho */
            height: 100%; /* Ocupa toda la altura */
            object-fit: cover; /* Mantiene la proporción de la imagen */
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
            background-color: #343a40;
            color: #ffffff;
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
    <button class="profile-button" onclick="window.location.href='perfil.php'">
        <img src="https://media.istockphoto.com/id/1495088043/es/vector/icono-de-perfil-de-usuario-avatar-o-icono-de-persona-foto-de-perfil-s%C3%ADmbolo-de-retrato.jpg?s=612x612&w=0&k=20&c=mY3gnj2lU7khgLhV6dQBNqomEGj3ayWH-xtpYuCXrzk=" alt="Perfil"> <!-- Cambia la ruta a tu imagen -->
    </button>
    
    <div class="container mt-5">
        <h2 class="text-center">Productos</h2>

        <!-- Botones de navegación -->
        <div class="mb-3 text-center">
            <a href="dashboard.php" class="btn btn-secondary">Volver al Dashboard</a>
            <a href="carrito.php" class="btn btn-success">Ver Carrito</a>
            <a href="cpus.php" class="btn btn-info">Ver CPUs</a>
            <a href="gpus.php" class="btn btn-info">Ver GPUs</a>
        </div>
        
        <div class="row">
            <?php foreach ($productos as $producto): ?>
                <div class="col-md-4">
                    <div class="card mb-4 product-card">
                        <img src="<?= $producto['imagen'] ?>" class="card-img-top" alt="<?= $producto['nombre'] ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= $producto['nombre'] ?></h5>
                            <p class="card-text">$<?= number_format($producto['precio'], 2) ?></p>
                            <form method="POST" action="productos.php">
                                <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                                <button type="submit" name="agregar" class="btn btn-primary">Agregar al Carrito</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h4>Carrito</h4>
        <ul class="list-group">
            <?php if (!empty($_SESSION['carrito'])): ?>
                <?php foreach ($_SESSION['carrito'] as $item): ?>
                    <li class="list-group-item">
                        <img src="<?= $item['imagen'] ?>" alt="<?= $item['nombre'] ?>" style="width: 50px; height: auto;"> 
                        <?= $item['nombre'] ?> - Cantidad: <?= $item['cantidad'] ?>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="list-group-item">El carrito está vacío.</li>
            <?php endif; ?>
        </ul>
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