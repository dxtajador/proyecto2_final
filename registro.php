 <?php
// Configuración para mostrar errores (solo para desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Procesar formulario si se envió
$error = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Conexión a la base de datos (CORREGIDO: sin espacios en los valores)
    $servername = "sql105.infinityfree.com";
    $username = "if0_39701610";
    $password = "mMNcflnOQu3aDwj";
    $dbname = "if0_39701610_usuarios";
    
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        $error = "Error de conexión: " . $conn->connect_error;
    } else {
        $usuario = $conn->real_escape_string($_POST['usuario'] ?? '');
        $email = $conn->real_escape_string($_POST['email'] ?? '');
        $password_val = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validar datos
        if (empty($usuario) || empty($email) || empty($password_val)) {
            $error = "Todos los campos son obligatorios";
        } elseif ($password_val !== $confirm_password) {
            $error = "Las contraseñas no coinciden";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "El formato de correo electrónico es inválido";
        } else {
            // Encriptar contraseña
            $hashed_password = password_hash($password_val, PASSWORD_DEFAULT);
            
            // Crear tabla si no existe
            $create_table = "CREATE TABLE IF NOT EXISTS usuarios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usuario VARCHAR(50) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            if ($conn->query($create_table)) {
                // Insertar usuario usando sentencias preparadas
                $sql = "INSERT INTO usuarios (usuario, email, password) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                
                if ($stmt) {
                    $stmt->bind_param("sss", $usuario, $email, $hashed_password);
                    
                    if ($stmt->execute()) {
                        $success = true;
                    } else {
                        $error = "Error al registrar: " . $stmt->error;
                    }
                    
                    $stmt->close();
                } else {
                    $error = "Error en la preparación de la consulta: " . $conn->error;
                }
            } else {
                $error = "Error al crear tabla: " . $conn->error;
            }
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - DIGITALFORGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #1a2a6c);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .container {
            max-width: 500px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            padding: 40px;
            position: relative;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo-icon {
            font-size: 50px;
            color: #1a2a6c;
            margin-bottom: 15px;
        }
        
        .logo-text {
            font-size: 32px;
            font-weight: 700;
            color: #1a2a6c;
            background: linear-gradient(to right, #1a2a6c, #b21f1f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h2 {
            font-size: 28px;
            color: #1a2a6c;
            margin-bottom: 10px;
        }
        
        .register-header p {
            color: #666;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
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
        
        .form-footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .form-footer a {
            color: #1a2a6c;
            text-decoration: none;
            font-weight: 600;
        }
        
        .form-footer a:hover {
            text-decoration: underline;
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
        
        .redirect-message {
            background-color: #e3f2fd;
            color: #1565c0;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .redirect-message i {
            margin-right: 10px;
            animation: pulse 1.5s infinite;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .progress-bar {
            height: 5px;
            background-color: #1a2a6c;
            border-radius: 3px;
            margin-top: 10px;
            width: 0%;
            transition: width 1s linear;
        }
        
        .countdown {
            font-weight: bold;
            font-size: 18px;
            margin: 5px 0;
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
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-cogs"></i>
            </div>
            <div class="logo-text">DIGITALFORGE</div>
        </div>
        
        <div class="register-header">
            <h2>Crear una cuenta</h2>
            <p>Completa el formulario para registrarte</p>
        </div>
        
        <!-- Mostrar mensajes de PHP -->
        <?php if($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <div><?php echo $error; ?></div>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>¡Registro exitoso!</strong><br>
                    Tu cuenta ha sido creada correctamente
                </div>
            </div>
            
            <div class="redirect-message">
                <i class="fas fa-spinner"></i>
                <div class="countdown">Serás redirigido en <span id="countdown">3</span> segundos</div>
                <div class="progress-bar" id="progressBar"></div>
            </div>
            
            <script>
                // Redirección automática después de 3 segundos
                document.addEventListener('DOMContentLoaded', function() {
                    let seconds = 3;
                    const countdownElement = document.getElementById('countdown');
                    const progressBar = document.getElementById('progressBar');
                    
                    const countdown = setInterval(() => {
                        seconds--;
                        countdownElement.textContent = seconds;
                        progressBar.style.width = `${(3 - seconds) * 33.33}%`;
                        
                        if (seconds <= 0) {
                            clearInterval(countdown);
                            window.location.href = 'index.php';
                        }
                    }, 1000);
                });
            </script>
        <?php endif; ?>
        
        <?php if(!$success): ?>
        <form id="registerForm" method="POST">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Crea tu nombre de usuario" value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="tu@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Crea una contraseña segura" required>
                    <span class="password-toggle" id="togglePassword">
                        <i class="far fa-eye"></i>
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
            
            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Repite tu contraseña" required>
                <div id="passwordMatch" class="password-rules" style="display: none; color: #c62828; margin-top: 5px;">
                    Las contraseñas no coinciden
                </div>
            </div>
            
            <button type="submit" class="btn">Registrarse</button>
            <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php'">Volver al Login</button>
        </form>
        
        <div class="form-footer">
            ¿Ya tienes una cuenta? <a href="index.php">Inicia sesión aquí</a><br>
            ¿Olvidaste tu contraseña? <a href="recuperar.php">Recuperar contraseña</a>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Toggle para mostrar/ocultar contraseña
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Validación de fortaleza de contraseña
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            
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
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchMessage = document.getElementById('passwordMatch');
            
            if (confirmPassword.length > 0 && password !== confirmPassword) {
                matchMessage.style.display = 'block';
            } else {
                matchMessage.style.display = 'none';
            }
        });
        
        // Validación del formulario en cliente
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            // Validaciones
            if (password !== confirmPassword) {
                e.preventDefault();
                showError('Las contraseñas no coinciden. Por favor, verifica.');
                return;
            }
            
            // Validar fortaleza de contraseña
            let strength = 0;
            if (password.length >= 6) strength++;
            if (/\d/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) strength++;
            
            if (strength < 2) {
                e.preventDefault();
                showError('La contraseña es demasiado débil. Por favor, sigue las reglas.');
                return;
            }
        });
        
        function showError(message) {
            // Si ya hay un mensaje de error, actualizarlo
            let errorDiv = document.querySelector('.error-message');
            
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.innerHTML = `
                    <i class="fas fa-exclamation-triangle"></i>
                    <div><strong>Error:</strong> ${message}</div>
                `;
                
                const container = document.querySelector('.container');
                container.insertBefore(errorDiv, container.firstChild.nextSibling);
            } else {
                errorDiv.innerHTML = `
                    <i class="fas fa-exclamation-triangle"></i>
                    <div><strong>Error:</strong> ${message}</div>
                `;
            }
            
            // Desplazar a la parte superior para mostrar el error
            window.scrollTo(0, 0);
        }
    </script>
</body>
</html