 <?php
session_start();

// Verifica si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$usuario = $_SESSION['usuario'];

// Suponiendo que tienes más información del usuario en la sesión
$email = $_SESSION['email'] ?? 'No disponible';
$fecha_registro = $_SESSION['fecha_registro'] ?? 'No disponible';
$dispositivos = $_SESSION['dispositivos'] ?? []; // Array de dispositivos
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGITALFORGE - Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000;
            color: #fff;
        }
        .card {
            background-color: #1a1a1a;
            border: none;
        }
        .btn-secondary {
            background-color: #555;
            border-color: #444;
        }
        .btn-danger {
            background-color: #c0392b;
            border-color: #a93226;
        }
        .btn-secondary:hover, .btn-danger:hover {
            opacity: 0.8;
        }
        .store-name {
            position: absolute;
            top: 10px;
            left: 20px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
        }
        .title {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="store-name">DIGITALFORGE</div>
    <div class="container mt-5">
        <h2 class="title">Perfil</h2>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Información del Usuario</h5>
                <p class="card-text"><strong>Nombre:</strong> <?= htmlspecialchars($usuario) ?></p>
                <p class="card-text"><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                <p class="card-text"><strong>Fecha de Registro:</strong> <?= htmlspecialchars($fecha_registro) ?></p>
                
                <h5 class="mt-4">Dispositivos Asociados</h5>
                <?php if (!empty($dispositivos)): ?>
                    <ul class="list-group">
                        <?php foreach ($dispositivos as $dispositivo): ?>
                            <li class="list-group-item bg-dark text-white"><?= htmlspecialchars($dispositivo) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No hay dispositivos asociados.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-4 text-center">
            <a href="dashboard.php" class="btn btn-secondary">Volver al Dashboard</a>
            <a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>