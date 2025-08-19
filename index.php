 <?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "conexion.php"; // Conectar a MySQL

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    try {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $usuarioData = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificación con password_verify (compatible con password_hash usado en registro)
        if ($usuarioData && password_verify($password, $usuarioData['password'])) {
            $_SESSION['usuario'] = $usuarioData['usuario'];
            $_SESSION['email'] = $usuarioData['email'];
            $_SESSION['user_id'] = $usuarioData['id'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    } catch (PDOException $e) {
        $error = 'Error en el sistema. Por favor, intente más tarde.';
        error_log("Error de login: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGITALFORGE - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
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
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268, #4e555b);
            transform: translateY(-2px);
        }
        .btn-link {
            color: #6ea8fe;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-link:hover {
            color: #3d8bfd;
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }
        .logo {
            font-size: 2.5rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            margin-bottom: 5px;
            background: linear-gradient(90deg, #ff8a00, #e52e71, #007bff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .tagline {
            font-size: 1rem;
            opacity: 0.8;
            letter-spacing: 1px;
        }
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        }
        .divider-text {
            padding: 0 15px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <div class="logo">DIGITALFORGE</div>
                <div class="tagline">Plataforma de Soluciones Digitales</div>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="index.php">
                    <div class="mb-4">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="usuario" name="usuario" required 
                               placeholder="Ingresa tu nombre de usuario" value="<?= isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : '' ?>">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required 
                               placeholder="Ingresa tu contraseña">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Entrar al Sistema
                    </button>
                    
                    <div class="text-end mb-3">
                        <a href="recuperar.php" class="btn-link">¿Olvidaste tu contraseña?</a>
                    </div>
                </form>
                
                <div class="divider">
                    <div class="divider-text">O</div>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="registro.php" class="btn btn-secondary">
                        <i class="bi bi-person-plus me-2"></i>Crear Nueva Cuenta
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4" style="color: rgba(255, 255, 255, 0.7);">
            <p>&copy; 2023 DIGITALFORGE. Todos los derechos reservados.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Animación al enfocar los campos
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    </script>
</body>
</html