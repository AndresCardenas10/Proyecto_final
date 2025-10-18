<?php
// Archivo: barberia/db.php
// Configuración para Laragon con HeidiSQL

class Database {
    private $host = "localhost";
    private $db_name = "db_barberia22";
    private $username = "root";
    private $password = "";
    private $port = 3306;
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
            // Verificar conexión exitosa
            error_log("✅ Conexión exitosa a la base de datos: " . $this->db_name);
            
            return $this->conn;
        } catch (PDOException $e) {
            // Log del error para depuración
            error_log("❌ Error de conexión a BD: " . $e->getMessage());
            
            // Mensaje para el usuario (más genérico en producción)
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error de conexión a la base de datos',
                'error_code' => $e->getCode()
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}

// Función auxiliar para verificar conexión
function testDatabaseConnection() {
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        // Intentar una consulta simple para verificar
        try {
            $stmt = $conn->query("SELECT 1 as test");
            $result = $stmt->fetch();
            error_log("✅ Test de conexión exitoso: " . ($result['test'] === '1' ? 'OK' : 'ERROR'));
            return true;
        } catch (PDOException $e) {
            error_log("❌ Error en test de consulta: " . $e->getMessage());
            return false;
        }
    }
    return false;
}

// Verificar conexión al incluir el archivo (opcional)
// testDatabaseConnection();
?>