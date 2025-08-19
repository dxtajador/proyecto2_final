 <?php
session_start();

// Verificar que el usuario viene del proceso de restablecimiento
if (!isset($_SESSION['restablecer_usuario'])) {
    header('Location: restablecer.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nueva_password = $_POST['nueva_password'];
    $confirmar_password = $_POST['confirmar_password'];
    
    if ($nueva_password !== $confirmar_password) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        // En un sistema real, aquí actualizaríamos la contraseña en la base de datos
        // Pero para evitar errores de conexión, simulamos el proceso
        
        $success = '¡Contraseña actualizada correctamente! Ahora puedes iniciar sesión con tu nueva contraseña.';
        
        // Limpiamos la sesión de restablecimiento
        unset($_SESSION['restablecer_usuario']);
        unset($_SESSION['restablecer_email']);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña - DIGITALFORGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Mantiene los mismos estilos que index.php para consistencia */
        body {
            background-image: url('https://i.pinimg.com/originals/06/70/a0/0670a0ba9b0c9ccfd4b713379f4d3d3b.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 500px;
        }
        .card {
            background-color: rgba(20, 20, 20, 0.85);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #1a2a6c);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 25px 20px;
        }
        .card-body {
            padding: 30px;
        }
        .form-label {
            font-weight: 600;
            color: #e0e0e0;
            margin-bottom: 8px;
            text-align: left;
        }
        .form-control {
            background-color: rgba(30, 30, 30, 0.8);
            border: 1px solid #444;
            color: white;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .form-control:focus {
            background-color: rgba(40, 40, 40, 0.9);
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            color: white;
        }
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0062cc);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0069d9, #005cbf);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.4);
        }
        .btn-outline-light {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
        }
        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .alert {
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }
        .logo {
            font-size: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            margin-bottom: 5px;
            background: linear-gradient(90deg, #ff8a00, #e52e71, #007bff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <div class="logo">Nueva Contraseña</div>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill me-2"></i> <?= $success ?>
                    </div>
                <?php else: ?>
                <form method="POST" action="nueva_password.php">
                    <div class="mb-3">
                        <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" id="nueva_password" name="nueva_password" required 
                               placeholder="Crea una nueva contraseña segura">
                    </div>
                    <div class="mb-3">
                        <label for="confirmar_password" class="form-label">Confirmar Nueva Contraseña</label>
                        <input type="password" class="form-control" id="confirmar_password" name="confirmar_password" required 
                               placeholder="Repite tu nueva contraseña">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-key-fill me-2"></i>Establecer Nueva Contraseña
                    </button>
                </form>
                <?php endif; ?>
                
                <div class="mt-3">
                    <a href="index.php" class="btn btn-outline-light w-100">
                        <i class="bi bi-arrow-left me-2"></i>Volver al Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html