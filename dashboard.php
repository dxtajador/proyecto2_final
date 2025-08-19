 <?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$usuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGITALFORGE - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .store-name {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
        }
        .profile-button {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #007bff;
            border: none;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            cursor: pointer;
        }
        .profile-button img {
            width: 80%;
            height: auto;
        }
    </style>
</head>
<body class="bg-dark text-white">
    <div class="store-name">DIGITALFORGE</div>
    <button class="profile-button" onclick="location.href='perfil.php'">
        <img src="https://example.com/tu-imagen.png" alt="Perfil"> <!-- Reemplaza con tu imagen -->
    </button>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12 text-center">
                <h2>Bienvenido, <?= htmlspecialchars($usuario) ?>! 👋</h2>
                <p>La mejor tienda en línea para ordenar tu próxima computadora.</p>
                <a href="productos.php" class="btn btn-primary mt-3">Ver Productos</a>
            </div>
        </div>

        <div class="row mt-5">
            <!-- Nuevos Productos -->
            <div class="col-md-4">
                <div class="card bg-secondary text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title">Nuevos Productos</h5>
                        <img src="https://www.cybertek.fr/images_produits/cybertek/configs/20231208100849_SNEAKERS_X_1200.png" class="img-fluid" alt="PC Gamer Raro 1">
                    </div>
                </div>
            </div>
            <!-- Ofertas Especiales -->
            <div class="col-md-4">
                <div class="card bg-secondary text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title">Ofertas Especiales</h5>
                        <img src="https://www.profesionalreview.com/wp-content/uploads/2021/10/pc-gaming-pcmr.jpg" class="img-fluid" alt="PC Gamer Raro 2">
                    </div>
                </div>
            </div>
            <!-- Próximos Diseños -->
            <div class="col-md-4">
                <div class="card bg-secondary text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title">Próximos Diseños</h5>
                        <img src="https://i.pinimg.com/474x/d5/84/95/d58495df670de3c11a0724f66edfe661.jpg" class="img-fluid" alt="PC Gamer Raro 3">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>