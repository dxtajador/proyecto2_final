 <?php
// Configuración para InfinityFree
$host = "sql105.infinityfree.com";
$dbname = "if0_39701610_usuarios";
$username = "if0_39701610";
$password = "mMNcflnOQu3aDwj";

// Intentar conexión
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Guardar error en archivo log
    $error_message = date('[Y-m-d H:i:s]') . " Error de conexión: " . $e->getMessage() . PHP_EOL;
    file_put_contents('database_errors.log', $error_message, FILE_APPEND);
    
    // Mostrar mensaje de error genérico
    die("Error de conexión a la base de datos. Por favor, intente más tarde.");
}
?