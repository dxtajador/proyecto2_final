 <?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "conexion.php";

$error = "";
$success = "";
$mostrarFormularioNuevaContrasena = false;
$usuarioValido = "";

// Procesar solicitud de recuperación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['usuario']) && isset($_POST['email'])) {
        // Primera fase: verificar usuario y email
        $usuario = trim($_POST['usuario']);
        $email = trim($_POST['email']);
        
        try {
            $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = :usuario AND email = :email LIMIT 1");
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $usuarioData = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($usuarioData) {
                $mostrarFormularioNuevaContrasena = true;
                $usuarioValido = $usuario;
                $_SESSION['usuario_recuperacion'] = $usuario;
            } else {
                $error = "No se encontró una cuenta con esas credenciales.";
            }
        } catch (PDOException $e) {
            $error = "Error en el sistema. Por favor, intente más tarde.";
        }
    } 
    
    // Segunda fase: cambiar contraseña
    if (isset($_POST['nueva_password']) && isset($_POST['confirmar_password']) && isset($_SESSION['usuario_recuperacion'])) {
        $nuevaPassword = $_POST['nueva_password'];
        $confirmarPassword = $_POST['confirmar_password'];
        $usuario = $_SESSION['usuario_recuperacion'];
        
        if ($nuevaPassword !== $confirmarPassword) {
            $error = "Las contraseñas no coinciden.";
            $mostrarFormularioNuevaContrasena = true;
        } else {
            // Actualizar contraseña
            $hashedPassword = password_hash($nuevaPassword, PASSWORD_DEFAULT);
            
            try {
                $stmt = $conn->prepare("UPDATE usuarios SET password = :password WHERE usuario = :usuario");
                $stmt->bindParam(':password', $hashedPassword);
                $stmt->bindParam(':usuario', $usuario);
                
                if ($stmt->execute()) {
                    $success = "Contraseña actualizada correctamente. Ya puedes iniciar sesión con tu nueva contraseña.";
                    unset($_SESSION['usuario_recuperacion']);
                    $mostrarFormularioNuevaContrasena = false;
                } else {
                    $error = "Error al actualizar la contraseña. Por favor, intente nuevamente.";
                    $mostrarFormularioNuevaContrasena = true;
                }
            } catch (PDOException $e) {
                $error = "Error en el sistema. Por favor, intente más tarde.";
                $mostrarFormularioNuevaContrasena = true;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - DIGITALFORGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #1a2a6c);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .container {
            max-width: 500px;
            width: 100%;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f);
            color: white;
            text-align: center;
            padding: 25px 20px;
            border-bottom: none;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .logo {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .tagline {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .form-label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #1a2a6c;
            box-shadow: 0 0 0 3px rgba(26, 42, 108, 0.2);
            outline: none;
        }
        
        .password-container {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }
        
        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #1a2a6c, #b21f1f);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn:hover {
            background: linear-gradient(to right, #0f1a4a, #8a1919);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .error-message {
            background-color: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .error-message i {
            margin-right: 10px;
            font-size: 20px;
        }
        
        .success-message {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .success-message i {
            margin-right: 10px;
            font-size: 20px;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #1a2a6c;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .password-strength {
            height: 5px;
            border-radius: 3px;
            margin-top: 5px;
            width: 0%;
            transition: width 0.3s;
        }
        
        .strength-0 { width: 20%; background-color: #f44336; }
        .strength-1 { width: 40%; background-color: #ff9800; }
        .strength-2 { width: 60%; background-color: #ffc107; }
        .strength-3 { width: 80%; background-color: #4caf50; }
        .strength-4 { width: 100%; background-color: #2e7d32; }
        
        .password-rules {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        
        .password-rules ul {
            padding-left: 20px;
            margin-top: 5px;
        }
        
        .password-rules li {
            margin-bottom: 3px;
        }
        
        .rule-valid {
            color: #2e7d32;
        }
        
        .rule-invalid {
            color: #c62828;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .card-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="logo">DIGITALFORGE</div>
                <div class="tagline">Recuperación de Contraseña</div>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="error-message">
                        <i class="bi bi-exclamation-triangle"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="success-message">
                        <i class="bi bi-check-circle"></i>
                        <div><?php echo $success; ?></div>
                    </div>
                    
                    <div class="back-link">
                        <a href="index.php">Volver al Inicio de Sesión</a>
                    </div>
                <?php elseif (!$mostrarFormularioNuevaContrasena): ?>
                    <!-- Formulario para solicitar recuperación -->
                    <form method="POST">
                        <div class="mb-4">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Ingresa tu nombre de usuario" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Ingresa tu correo electrónico" required>
                        </div>
                        
                        <button type="submit" class="btn">Verificar Cuenta</button>
                    </form>
                    
                    <div class="back-link">
                        <a href="index.php">Volver al Inicio de Sesión</a>
                    </div>
                <?php else: ?>
                    <!-- Formulario para establecer nueva contraseña -->
                    <form method="POST">
                        <input type="hidden" name="usuario" value="<?php echo htmlspecialchars($usuarioValido); ?>">
                        
                        <div class="mb-4">
                            <label for="nueva_password" class="form-label">Nueva Contraseña</label>
                            <div class="password-container">
                                <input type="password" id="nueva_password" name="nueva_password" class="form-control" placeholder="Ingresa tu nueva contraseña" required>
                                <span class="password-toggle" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </span>
                            </div>
                            <div class="password-strength" id="passwordStrength"></div>
                            <div class="password-rules">
                                <p>La contraseña debe contener:</p>
                                <ul>
                                    <li id="ruleLength"><span class="rule-invalid">• 6 caracteres mínimo</span></li>
                                    <li id="ruleNumber"><span class="rule-invalid">• Al menos un número</span></li>
                                    <li id="ruleUpper"><span class="rule-invalid">• Al menos una mayúscula</span></li>
                                    <li id="ruleSpecial"><span class="rule-invalid">• Al menos un carácter especial</span></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="confirmar_password" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" id="confirmar_password" name="confirmar_password" class="form-control" placeholder="Repite tu nueva contraseña" required>
                            <div id="passwordMatch" class="password-rules" style="display: none; color: #c62828; margin-top: 5px;">
                                Las contraseñas no coinciden
                            </div>
                        </div>
                        
                        <button type="submit" class="btn">Establecer Nueva Contraseña</button>
                    </form>
                    
                    <div class="back-link">
                        <a href="index.php">Volver al Inicio de Sesión</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle para mostrar/ocultar contraseña
        document.getElementById('togglePassword')?.addEventListener('click', function() {
            const passwordField = document.getElementById('nueva_password');
            const icon = this.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
        
        // Validación de fortaleza de contraseña
        document.getElementById('nueva_password')?.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            
            if (!strengthBar) return;
            
            // Resetear barra de fuerza
            strengthBar.className = 'password-strength';
            
            // Calcular fuerza
            let strength = 0;
            
            // Longitud mínima
            if (password.length >= 6) {
                document.getElementById('ruleLength').innerHTML = '<span class="rule-valid">✓ 6 caracteres mínimo</span>';
                strength++;
            } else {
                document.getElementById('ruleLength').innerHTML = '<span class="rule-invalid">• 6 caracteres mínimo</span>';
            }
            
            // Contiene números
            if (/\d/.test(password)) {
                document.getElementById('ruleNumber').innerHTML = '<span class="rule-valid">✓ Al menos un número</span>';
                strength++;
            } else {
                document.getElementById('ruleNumber').innerHTML = '<span class="rule-invalid">• Al menos un número</span>';
            }
            
            // Contiene mayúsculas
            if (/[A-Z]/.test(password)) {
                document.getElementById('ruleUpper').innerHTML = '<span class="rule-valid">✓ Al menos una mayúscula</span>';
                strength++;
            } else {
                document.getElementById('ruleUpper').innerHTML = '<span class="rule-invalid">• Al menos una mayúscula</span>';
            }
            
            // Contiene caracteres especiales
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
                document.getElementById('ruleSpecial').innerHTML = '<span class="rule-valid">✓ Al menos un carácter especial</span>';
                strength++;
            } else {
                document.getElementById('ruleSpecial').innerHTML = '<span class="rule-invalid">• Al menos un carácter especial</span>';
            }
            
            // Actualizar barra de fuerza
            if (password.length > 0) {
                strengthBar.classList.add(`strength-${strength}`);
            }
        });
        
        // Validación de coincidencia de contraseñas
        document.getElementById('confirmar_password')?.addEventListener('input', function() {
            const password = document.getElementById('nueva_password')?.value;
            const confirmPassword = this.value;
            const matchMessage = document.getElementById('passwordMatch');
            
            if (!matchMessage) return;
            
            if (confirmPassword.length > 0 && password !== confirmPassword) {
                matchMessage.style.display = 'block';
            } else {
                matchMessage.style.display = 'none';
            }
        });
        
        // Validación del formulario en cliente
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const nuevaPassword = document.getElementById('nueva_password')?.value;
            const confirmarPassword = document.getElementById('confirmar_password')?.value;
            
            if (nuevaPassword && confirmarPassword && nuevaPassword !== confirmarPassword) {
                e.preventDefault();
                alert('Las contraseñas no coinciden. Por favor, verifica.');
                return;
            }
            
            // Validar fortaleza de contraseña si estamos en la segunda fase
            if (nuevaPassword) {
                let strength = 0;
                if (nuevaPassword.length >= 6) strength++;
                if (/\d/.test(nuevaPassword)) strength++;
                if (/[A-Z]/.test(nuevaPassword)) strength++;
                if (/[!@#$%^&*(),.?":{}|<>]/.test(nuevaPassword)) strength++;
                
                if (strength < 2) {
                    e.preventDefault();
                    alert('La contraseña es demasiado débil. Por favor, sigue las reglas.');
                    return;
                }
            }
        });
    </script>
</body>
</html