<?php
/**
 * API REST para Sistema de Barbería - VERSIÓN COMPLETA
 * Maneja todas las operaciones CRUD para usuarios, servicios y reservas
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

error_log("🚀 API cargada correctamente");

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/db.php';

class BarberiaAPI {
    private $conn;
    private $method;
    private $endpoint;
    private $inputData;

    public function __construct() {
        try {
            $database = new Database();
            $this->conn = $database->getConnection();
            $this->method = $_SERVER['REQUEST_METHOD'];
            $this->endpoint = $this->getEndpoint();
            $this->inputData = $this->getInputData();
        } catch (Exception $e) {
            $this->sendResponse(500, false, 'Error de conexión a base de datos: ' . $e->getMessage());
        }
    }

    private function getEndpoint() {
        $endpoint = '';
        
        if (isset($_GET['path'])) {
            $endpoint = trim($_GET['path'], "{} \t\n\r\0\x0B/");
        } else if (isset($_SERVER['PATH_INFO'])) {
            $endpoint = trim($_SERVER['PATH_INFO'], '/');
        } else {
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $scriptName = '/barberia/api.php';
            
            if (strpos($path, $scriptName) !== false) {
                $endpoint = str_replace($scriptName, '', $path);
            }
            
            $endpoint = trim($endpoint, "/ \t\n\r\0\x0B");
        }
        
        $endpoint = strtolower($endpoint);
        return $endpoint;
    }

    private function getInputData() {
        $input = file_get_contents('php://input');
        $decoded = json_decode($input, true);
        
        if (json_last_error() === JSON_ERROR_NONE && !empty($decoded)) {
            return $decoded;
        }
        
        return $_POST;
    }

    public function processRequest() {
        try {
            error_log("API Request - Method: {$this->method}, Endpoint: {$this->endpoint}");
            
            switch ($this->endpoint) {
                // 🔐 AUTENTICACIÓN
                case 'register':
                    if ($this->method == 'POST') return $this->registerUser();
                    break;

                case 'login':
                    if ($this->method == 'POST') return $this->loginUser();
                    break;

                case 'logout':
                    if ($this->method == 'GET') return $this->logoutUser();
                    break;

                case 'cambiar-password':
                    if ($this->method == 'POST') return $this->cambiarPassword();
                    break;

                // ✂️ SERVICIOS
                case 'servicios':
                    if ($this->method == 'GET') return $this->getServicios();
                    if ($this->method == 'POST') return $this->createServicio();
                    break;

                case 'servicios-activos':
                    if ($this->method == 'GET') return $this->getServiciosActivos();
                    break;

                // 👥 USUARIOS
                case 'usuarios':
                    if ($this->method == 'GET') return $this->getUsuarios();
                    break;

                case 'barberos':
                    if ($this->method == 'GET') return $this->getBarberos();
                    break;

                // 📅 RESERVAS
                case 'reservas':
                    if ($this->method == 'GET') return $this->getReservas();
                    if ($this->method == 'POST') return $this->createReserva();
                    break;

                case 'mis-reservas':
                    if ($this->method == 'GET') return $this->getMisReservas();
                    break;

                case 'reservas-completadas-sin-calificar':
                    if ($this->method == 'GET') return $this->getReservasCompletadasSinCalificar();
                    break;

                // ⭐ TESTIMONIOS
                case 'testimonios':
                    if ($this->method == 'GET') return $this->getTestimonios();
                    break;

                case 'testimonios-pendientes':
                    if ($this->method == 'GET') return $this->getTestimoniosPendientes();
                    break;

                case 'testimonios-aprobados':
                    if ($this->method == 'GET') return $this->getTestimoniosAprobados();
                    break;

                case 'crear-testimonio':
                    if ($this->method == 'POST') return $this->crearTestimonio();
                    break;

                // 📊 ESTADÍSTICAS
                case 'estadisticas':
                    if ($this->method == 'GET') return $this->getEstadisticas();
                    break;

                // 🕐 HORARIOS Y DISPONIBILIDAD
                case 'barberos-horarios':
                    if ($this->method == 'GET') return $this->getBarberosHorarios();
                    break;

                case 'barbero-horarios':
                    if ($this->method == 'GET') return $this->getBarberoHorarios();
                    if ($this->method == 'POST') return $this->updateBarberoHorarios();
                    break;

                case 'verificar-disponibilidad':
                    if ($this->method == 'POST') return $this->verificarDisponibilidadCompleta();
                    break;

                case 'dias-especiales':
                    if ($this->method == 'GET') return $this->getDiasEspeciales();
                    if ($this->method == 'POST') return $this->crearDiaEspecial();
                    break;

                // NUEVO ENDPOINT PARA BARBEROS DISPONIBLES
                case 'barberos-disponibles':
                    if ($this->method == 'POST') return $this->getBarberosDisponibles();
                    break;

                default:
                    if (preg_match('/^servicios\/(\d+)$/', $this->endpoint, $matches)) {
                        $id = $matches[1];
                        if ($this->method == 'GET') return $this->getServicio($id);
                        if ($this->method == 'PUT') return $this->updateServicio($id);
                        if ($this->method == 'DELETE') return $this->deleteServicio($id);
                    }

                    if (preg_match('/^reservas\/(\d+)$/', $this->endpoint, $matches)) {
                        $id = $matches[1];
                        if ($this->method == 'GET') return $this->getReserva($id);
                        if ($this->method == 'PUT') return $this->updateReserva($id);
                        if ($this->method == 'DELETE') return $this->cancelReserva($id);
                    }

                    if (preg_match('/^reservas\/(\d+)\/calificar$/', $this->endpoint, $matches)) {
                        $id = $matches[1];
                        if ($this->method == 'PUT') return $this->calificarReserva($id);
                    }

                    if (preg_match('/^testimonios\/(\d+)$/', $this->endpoint, $matches)) {
                        $id = $matches[1];
                        if ($this->method == 'PUT') return $this->actualizarTestimonio($id);
                        if ($this->method == 'DELETE') return $this->eliminarTestimonio($id);
                    }

                    if (preg_match('/^usuarios\/(\d+)$/', $this->endpoint, $matches)) {
                        $id = $matches[1];
                        if ($this->method == 'GET') return $this->getUsuario($id);
                        if ($this->method == 'PUT') return $this->updateUsuario($id);
                        if ($this->method == 'DELETE') return $this->deleteUsuario($id);
                    }

                    if (preg_match('/^barberos\/(\d+)\/reservas$/', $this->endpoint, $matches)) {
                        $id = $matches[1];
                        if ($this->method == 'GET') return $this->getReservasBarbero($id);
                    }

                    if (preg_match('/^clientes\/(\d+)\/reservas$/', $this->endpoint, $matches)) {
                        $id = $matches[1];
                        if ($this->method == 'GET') return $this->getReservasCliente($id);
                    }

                    $this->sendResponse(404, false, "Endpoint no encontrado: {$this->endpoint}");
            }
        } catch (Exception $e) {
            error_log("API Error: " . $e->getMessage());
            $this->sendResponse(500, false, 'Error interno del servidor: ' . $e->getMessage());
        }
    }

    // 🔐 MÉTODOS DE AUTENTICACIÓN
    private function registerUser() {
        $required = ['nombre', 'email', 'password', 'telefono'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Datos incompletos');
        }

        $nombre = $this->inputData['nombre'];
        $email = $this->inputData['email'];
        $password = password_hash($this->inputData['password'], PASSWORD_DEFAULT);
        $telefono = $this->inputData['telefono'];
        $rol = $this->inputData['rol'] ?? 'cliente';

        $stmt = $this->conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return $this->sendResponse(400, false, 'El email ya está registrado');
        }

        $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre, email, password, telefono, rol) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$nombre, $email, $password, $telefono, $rol])) {
            $userId = $this->conn->lastInsertId();
            $userData = [
                'id' => $userId,
                'nombre' => $nombre,
                'email' => $email,
                'rol' => $rol,
                'telefono' => $telefono
            ];
            return $this->sendResponse(201, true, 'Usuario registrado exitosamente', $userData);
        } else {
            return $this->sendResponse(500, false, 'Error al registrar usuario');
        }
    }

    private function loginUser() {
        $required = ['email', 'password'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Email y contraseña requeridos');
        }

        $email = $this->inputData['email'];
        $password = $this->inputData['password'];

        $stmt = $this->conn->prepare("SELECT id, nombre, email, password, rol, telefono FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nombre' => $user['nombre'],
                'email' => $user['email'],
                'rol' => $user['rol'],
                'telefono' => $user['telefono']
            ];
            
            unset($user['password']);
            return $this->sendResponse(200, true, 'Login exitoso', $user);
        } else {
            return $this->sendResponse(401, false, 'Credenciales incorrectas');
        }
    }

    private function logoutUser() {
    // Iniciar sesión si no está iniciada
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Limpiar todas las variables de sesión
    $_SESSION = array();
    
    // Destruir la sesión
    if (session_destroy()) {
        return $this->sendResponse(200, true, 'Sesión cerrada exitosamente');
    } else {
        return $this->sendResponse(500, false, 'Error al cerrar sesión');
    }
}

    private function cambiarPassword() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user'])) {
            return $this->sendResponse(401, false, 'No autorizado');
        }

        $required = ['current_password', 'new_password'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Datos incompletos');
        }

        $user_id = $_SESSION['user']['id'];
        $current_password = $this->inputData['current_password'];
        $new_password = $this->inputData['new_password'];

        try {
            $stmt = $this->conn->prepare("SELECT password FROM usuarios WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            if (!$user || !password_verify($current_password, $user['password'])) {
                return $this->sendResponse(400, false, 'Contraseña actual incorrecta');
            }

            if (strlen($new_password) < 6) {
                return $this->sendResponse(400, false, 'La nueva contraseña debe tener al menos 6 caracteres');
            }

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("UPDATE usuarios SET password = ?, updated_at = NOW() WHERE id = ?");
            
            if ($stmt->execute([$hashed_password, $user_id])) {
                return $this->sendResponse(200, true, 'Contraseña actualizada correctamente');
            } else {
                return $this->sendResponse(500, false, 'Error al actualizar contraseña');
            }
            
        } catch (Exception $e) {
            return $this->sendResponse(500, false, 'Error del servidor: ' . $e->getMessage());
        }
    }

    // ✂️ MÉTODOS DE SERVICIOS
    private function getServicios() {
        $stmt = $this->conn->prepare("SELECT * FROM servicios ORDER BY nombre");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Servicios obtenidos', $servicios);
    }

    private function getServiciosActivos() {
        $stmt = $this->conn->prepare("SELECT * FROM servicios WHERE activo = 1 ORDER BY nombre");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Servicios activos obtenidos', $servicios);
    }

    private function getServicio($id) {
        $stmt = $this->conn->prepare("SELECT * FROM servicios WHERE id = ?");
        $stmt->execute([$id]);
        $servicio = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($servicio) {
            return $this->sendResponse(200, true, 'Servicio obtenido', $servicio);
        } else {
            return $this->sendResponse(404, false, 'Servicio no encontrado');
        }
    }

    private function createServicio() {
        $required = ['nombre', 'precio', 'duracion'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Datos incompletos');
        }

        $nombre = $this->inputData['nombre'];
        $descripcion = $this->inputData['descripcion'] ?? '';
        $precio = $this->inputData['precio'];
        $duracion = $this->inputData['duracion'];

        $stmt = $this->conn->prepare("INSERT INTO servicios (nombre, descripcion, precio, duracion) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$nombre, $descripcion, $precio, $duracion])) {
            $servicioId = $this->conn->lastInsertId();
            return $this->sendResponse(201, true, 'Servicio creado exitosamente', ['id' => $servicioId]);
        } else {
            return $this->sendResponse(500, false, 'Error al crear servicio');
        }
    }

    private function updateServicio($id) {
        $allowedFields = ['nombre', 'descripcion', 'precio', 'duracion', 'activo'];
        $updateData = array_intersect_key($this->inputData, array_flip($allowedFields));

        if (empty($updateData)) {
            return $this->sendResponse(400, false, 'No hay datos para actualizar');
        }

        $setClause = implode(' = ?, ', array_keys($updateData)) . ' = ?';
        $values = array_values($updateData);
        $values[] = $id;

        $stmt = $this->conn->prepare("UPDATE servicios SET $setClause WHERE id = ?");
        
        if ($stmt->execute($values)) {
            return $this->sendResponse(200, true, 'Servicio actualizado exitosamente');
        } else {
            return $this->sendResponse(500, false, 'Error al actualizar servicio');
        }
    }

    private function deleteServicio($id) {
        $stmt = $this->conn->prepare("UPDATE servicios SET activo = 0 WHERE id = ?");
        
        if ($stmt->execute([$id])) {
            return $this->sendResponse(200, true, 'Servicio eliminado exitosamente');
        } else {
            return $this->sendResponse(500, false, 'Error al eliminar servicio');
        }
    }

    // 👥 MÉTODOS DE USUARIOS
    private function getUsuarios() {
        $stmt = $this->conn->prepare("SELECT id, nombre, email, telefono, rol, fecha_registro FROM usuarios WHERE activo = 1 ORDER BY nombre");
        $stmt->execute();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Usuarios obtenidos', $usuarios);
    }

    private function getUsuario($id) {
        $stmt = $this->conn->prepare("SELECT id, nombre, email, telefono, rol, fecha_registro FROM usuarios WHERE id = ? AND activo = 1");
        $stmt->execute([$id]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            return $this->sendResponse(200, true, 'Usuario obtenido', $usuario);
        } else {
            return $this->sendResponse(404, false, 'Usuario no encontrado');
        }
    }

    private function updateUsuario($id) {
        $allowedFields = ['nombre', 'telefono', 'rol', 'activo'];
        $updateData = array_intersect_key($this->inputData, array_flip($allowedFields));

        if (empty($updateData)) {
            return $this->sendResponse(400, false, 'No hay datos para actualizar');
        }

        if (isset($this->inputData['password']) && !empty($this->inputData['password'])) {
            $updateData['password'] = password_hash($this->inputData['password'], PASSWORD_DEFAULT);
        }

        $setClause = implode(' = ?, ', array_keys($updateData)) . ' = ?';
        $values = array_values($updateData);
        $values[] = $id;

        $stmt = $this->conn->prepare("UPDATE usuarios SET $setClause WHERE id = ?");
        
        if ($stmt->execute($values)) {
            return $this->sendResponse(200, true, 'Usuario actualizado exitosamente');
        } else {
            return $this->sendResponse(500, false, 'Error al actualizar usuario');
        }
    }

    private function deleteUsuario($id) {
        $stmt = $this->conn->prepare("UPDATE usuarios SET activo = 0 WHERE id = ?");
        
        if ($stmt->execute([$id])) {
            return $this->sendResponse(200, true, 'Usuario eliminado exitosamente');
        } else {
            return $this->sendResponse(500, false, 'Error al eliminar usuario');
        }
    }

    private function getBarberos() {
        $stmt = $this->conn->prepare("
            SELECT id, nombre, email, telefono, usa_horario_base, activo_barbero 
            FROM usuarios 
            WHERE rol = 'barbero' AND activo = 1 
            ORDER BY nombre
        ");
        $stmt->execute();
        $barberos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Barberos obtenidos', $barberos);
    }

    // 📅 MÉTODOS DE RESERVAS
    private function getReservas() {
        $sql = "SELECT r.*, 
                       c.nombre as cliente_nombre, 
                       c.telefono as cliente_telefono,
                       b.nombre as barbero_nombre,
                       s.nombre as servicio_nombre,
                       s.precio as servicio_precio,
                       s.duracion as servicio_duracion
                FROM reservas r
                LEFT JOIN usuarios c ON r.cliente_id = c.id
                LEFT JOIN usuarios b ON r.barbero_id = b.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                ORDER BY r.fecha DESC, r.hora DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Reservas obtenidas', $reservas);
    }

    private function getMisReservas() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user'])) {
            return $this->sendResponse(401, false, 'No autorizado');
        }

        $userId = $_SESSION['user']['id'];
        $rol = $_SESSION['user']['rol'];

        if ($rol === 'cliente') {
            $sql = "SELECT r.*, 
                           b.nombre as barbero_nombre,
                           s.nombre as servicio_nombre,
                           s.precio as servicio_precio,
                           s.duracion as servicio_duracion
                    FROM reservas r
                    LEFT JOIN usuarios b ON r.barbero_id = b.id
                    LEFT JOIN servicios s ON r.servicio_id = s.id
                    WHERE r.cliente_id = ?
                    ORDER BY r.fecha DESC, r.hora DESC";
        } else if ($rol === 'barbero') {
            $sql = "SELECT r.*, 
                           c.nombre as cliente_nombre,
                           c.telefono as cliente_telefono,
                           s.nombre as servicio_nombre,
                           s.precio as servicio_precio,
                           s.duracion as servicio_duracion
                    FROM reservas r
                    LEFT JOIN usuarios c ON r.cliente_id = c.id
                    LEFT JOIN servicios s ON r.servicio_id = s.id
                    WHERE r.barbero_id = ?
                    ORDER BY r.fecha DESC, r.hora DESC";
        } else {
            return $this->sendResponse(403, false, 'Acceso denegado');
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId]);
        $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Mis reservas obtenidas', $reservas);
    }

    private function getReservasCompletadasSinCalificar() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user'])) {
            return $this->sendResponse(401, false, 'No autorizado');
        }

        $userId = $_SESSION['user']['id'];

        $sql = "SELECT r.*, 
                       b.nombre as barbero_nombre,
                       s.nombre as servicio_nombre,
                       s.precio as servicio_precio
                FROM reservas r
                LEFT JOIN usuarios b ON r.barbero_id = b.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                WHERE r.cliente_id = ? 
                AND r.estado = 'completada'
                AND (r.calificacion IS NULL OR r.comentario_calificacion IS NULL)
                ORDER BY r.fecha DESC, r.hora DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId]);
        $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Reservas completadas sin calificar obtenidas', $reservas);
    }

    private function getReserva($id) {
        $sql = "SELECT r.*, 
                       c.nombre as cliente_nombre, 
                       c.telefono as cliente_telefono,
                       b.nombre as barbero_nombre,
                       s.nombre as servicio_nombre,
                       s.precio as servicio_precio,
                       s.duracion as servicio_duracion
                FROM reservas r
                LEFT JOIN usuarios c ON r.cliente_id = c.id
                LEFT JOIN usuarios b ON r.barbero_id = b.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                WHERE r.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($reserva) {
            return $this->sendResponse(200, true, 'Reserva obtenida', $reserva);
        } else {
            return $this->sendResponse(404, false, 'Reserva no encontrada');
        }
    }

    private function getReservasBarbero($barberoId) {
        $sql = "SELECT r.*, 
                       c.nombre as cliente_nombre,
                       c.telefono as cliente_telefono,
                       s.nombre as servicio_nombre,
                       s.precio as servicio_precio
                FROM reservas r
                LEFT JOIN usuarios c ON r.cliente_id = c.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                WHERE r.barbero_id = ?
                ORDER BY r.fecha DESC, r.hora DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$barberoId]);
        $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Reservas del barbero obtenidas', $reservas);
    }

    private function getReservasCliente($clienteId) {
        $sql = "SELECT r.*, 
                       b.nombre as barbero_nombre,
                       s.nombre as servicio_nombre,
                       s.precio as servicio_precio
                FROM reservas r
                LEFT JOIN usuarios b ON r.barbero_id = b.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                WHERE r.cliente_id = ?
                ORDER BY r.fecha DESC, r.hora DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$clienteId]);
        $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Reservas del cliente obtenidas', $reservas);
    }

    private function createReserva() {
        $required = ['cliente_id', 'barbero_id', 'servicio_id', 'fecha', 'hora'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Datos incompletos para la reserva');
        }

        $cliente_id = $this->inputData['cliente_id'];
        $barbero_id = $this->inputData['barbero_id'];
        $servicio_id = $this->inputData['servicio_id'];
        $fecha = $this->inputData['fecha'];
        $hora = $this->inputData['hora'];
        $notas = $this->inputData['notas'] ?? '';

        $stmt = $this->conn->prepare("SELECT duracion FROM servicios WHERE id = ?");
        $stmt->execute([$servicio_id]);
        $servicio = $stmt->fetch();
        $duracion = $servicio['duracion'];

        $disponibilidad = $this->verificarDisponibilidadInterna($barbero_id, $fecha, $hora, $duracion);
        if (!$disponibilidad['disponible']) {
            return $this->sendResponse(400, false, $disponibilidad['mensaje']);
        }

        $stmt = $this->conn->prepare("INSERT INTO reservas (cliente_id, barbero_id, servicio_id, fecha, hora, notas) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$cliente_id, $barbero_id, $servicio_id, $fecha, $hora, $notas])) {
            $reservaId = $this->conn->lastInsertId();
            return $this->sendResponse(201, true, 'Reserva creada exitosamente', ['id' => $reservaId]);
        } else {
            return $this->sendResponse(500, false, 'Error al crear reserva');
        }
    }

    private function updateReserva($id) {
        $allowedFields = ['estado', 'notas', 'duracion_real', 'precio_final'];
        $updateData = array_intersect_key($this->inputData, array_flip($allowedFields));

        if (empty($updateData)) {
            return $this->sendResponse(400, false, 'No hay datos para actualizar');
        }

        $setClause = implode(' = ?, ', array_keys($updateData)) . ' = ?';
        $values = array_values($updateData);
        $values[] = $id;

        $stmt = $this->conn->prepare("UPDATE reservas SET $setClause WHERE id = ?");
        
        if ($stmt->execute($values)) {
            return $this->sendResponse(200, true, 'Reserva actualizada exitosamente');
        } else {
            return $this->sendResponse(500, false, 'Error al actualizar reserva');
        }
    }

    private function cancelReserva($id) {
        $stmt = $this->conn->prepare("UPDATE reservas SET estado = 'cancelada' WHERE id = ?");
        
        if ($stmt->execute([$id])) {
            return $this->sendResponse(200, true, 'Reserva cancelada exitosamente');
        } else {
            return $this->sendResponse(500, false, 'Error al cancelar reserva');
        }
    }

    // ⭐ MÉTODOS DE TESTIMONIOS
    private function getTestimonios() {
        $sql = "SELECT r.id, r.calificacion, r.comentario_calificacion, r.created_at,
                       c.nombre as cliente_nombre,
                       s.nombre as servicio_nombre,
                       b.nombre as barbero_nombre
                FROM reservas r
                LEFT JOIN usuarios c ON r.cliente_id = c.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                LEFT JOIN usuarios b ON r.barbero_id = b.id
                WHERE r.calificacion IS NOT NULL 
                AND r.comentario_calificacion IS NOT NULL
                AND r.comentario_calificacion != ''
                AND LENGTH(r.comentario_calificacion) > 10
                ORDER BY r.created_at DESC
                LIMIT 12";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $testimonios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Testimonios obtenidos', $testimonios);
    }

    private function getTestimoniosAprobados() {
        $sql = "SELECT r.id, r.calificacion, r.comentario_calificacion, r.created_at,
                       c.nombre as cliente_nombre,
                       s.nombre as servicio_nombre,
                       b.nombre as barbero_nombre
                FROM reservas r
                LEFT JOIN usuarios c ON r.cliente_id = c.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                LEFT JOIN usuarios b ON r.barbero_id = b.id
                WHERE r.calificacion IS NOT NULL 
                AND r.comentario_calificacion IS NOT NULL
                AND r.comentario_calificacion != ''
                AND LENGTH(r.comentario_calificacion) > 10
                AND r.estado = 'completada'
                ORDER BY r.created_at DESC
                LIMIT 15";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $testimonios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Testimonios aprobados obtenidos', $testimonios);
    }

    private function getTestimoniosPendientes() {
        $sql = "SELECT r.id, r.calificacion, r.comentario_calificacion, r.created_at,
                       c.nombre as cliente_nombre,
                       s.nombre as servicio_nombre,
                       b.nombre as barbero_nombre
                FROM reservas r
                LEFT JOIN usuarios c ON r.cliente_id = c.id
                LEFT JOIN servicios s ON r.servicio_id = s.id
                LEFT JOIN usuarios b ON r.barbero_id = b.id
                WHERE r.calificacion IS NOT NULL 
                AND r.comentario_calificacion IS NOT NULL
                AND r.comentario_calificacion != ''
                AND r.estado = 'completada'
                ORDER BY r.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $testimonios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->sendResponse(200, true, 'Testimonios pendientes obtenidos', $testimonios);
    }

    private function calificarReserva($id) {
    $required = ['calificacion', 'comentario_calificacion'];
    if (!$this->validateInput($required)) {
        return $this->sendResponse(400, false, 'Calificación y comentario requeridos');
    }

    $calificacion = $this->inputData['calificacion'];
    $comentario = $this->inputData['comentario_calificacion'];

    if ($calificacion < 1 || $calificacion > 5) {
        return $this->sendResponse(400, false, 'La calificación debe ser entre 1 y 5');
    }

    if (strlen($comentario) < 10) {
        return $this->sendResponse(400, false, 'El comentario debe tener al menos 10 caracteres');
    }

    try {
        // 🔍 Obtener datos de la reserva original
        $stmt = $this->conn->prepare("SELECT cliente_id, barbero_id FROM reservas WHERE id = ?");
        $stmt->execute([$id]);
        $reserva = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reserva) {
            return $this->sendResponse(404, false, 'Reserva no encontrada');
        }

        // ✅ Insertar testimonio (sin servicio_id ni created_at)
        $insert = $this->conn->prepare("
            INSERT INTO testimonios (cliente_id, barbero_id, comentario, calificacion, estado)
            VALUES (?, ?, ?, ?, 'pendiente')
        ");
        $insert->execute([
            $reserva['cliente_id'],
            $reserva['barbero_id'],
            $comentario,
            $calificacion
        ]);

        // 🔁 Marcar la reserva como calificada
        $update = $this->conn->prepare("
            UPDATE reservas 
            SET calificacion = ?, comentario_calificacion = ? 
            WHERE id = ?
        ");
        $update->execute([$calificacion, $comentario, $id]);

        return $this->sendResponse(200, true, '¡Gracias por tu testimonio! Se ha guardado correctamente.');
    } catch (Exception $e) {
        return $this->sendResponse(500, false, 'Error al guardar el testimonio: ' . $e->getMessage());
    }
}

    private function guardarTestimonio() {
    try {
        // Validar campos requeridos
        $required = ['cliente_id', 'barbero_id', 'comentario', 'calificacion'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Faltan datos obligatorios');
        }

        $clienteId = $this->inputData['cliente_id'];
        $barberoId = $this->inputData['barbero_id'];
        $comentario = trim($this->inputData['comentario']);
        $calificacion = intval($this->inputData['calificacion']);

        if ($calificacion < 1 || $calificacion > 5) {
            return $this->sendResponse(400, false, 'La calificación debe estar entre 1 y 5');
        }

        $sql = "INSERT INTO testimonios (cliente_id, barbero_id, comentario, calificacion, fecha_creacion)
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$clienteId, $barberoId, $comentario, $calificacion]);

        return $this->sendResponse(200, true, 'Testimonio guardado correctamente', [
            'cliente_id' => $clienteId,
            'barbero_id' => $barberoId,
            'comentario' => $comentario,
            'calificacion' => $calificacion
        ]);

    } catch (Exception $e) {
        error_log("❌ ERROR al guardar testimonio: " . $e->getMessage());
        return $this->sendResponse(500, false, "Error al guardar el testimonio: " . $e->getMessage());
    }
}

    private function actualizarTestimonio($id) {
    $required = ['comentario', 'calificacion', 'estado'];
    if (!$this->validateInput($required)) {
        return $this->sendResponse(400, false, 'Faltan campos obligatorios');
    }

    $comentario = trim($this->inputData['comentario']);
    $calificacion = (int)$this->inputData['calificacion'];
    $estado = $this->inputData['estado'];

    if ($calificacion < 1 || $calificacion > 5) {
        return $this->sendResponse(400, false, 'La calificación debe ser entre 1 y 5');
    }

    try {
        $stmt = $this->conn->prepare("
            UPDATE testimonios 
            SET comentario = ?, calificacion = ?, estado = ?
            WHERE id = ?
        ");
        $stmt->execute([$comentario, $calificacion, $estado, $id]);

        if ($stmt->rowCount() > 0) {
            return $this->sendResponse(200, true, 'Testimonio actualizado correctamente.');
        } else {
            return $this->sendResponse(404, false, 'Testimonio no encontrado o sin cambios.');
        }
    } catch (Exception $e) {
        return $this->sendResponse(500, false, 'Error al actualizar testimonio: ' . $e->getMessage());
    }
}

    private function eliminarTestimonio($id) {
    try {
        $stmt = $this->conn->prepare("DELETE FROM testimonios WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            return $this->sendResponse(200, true, 'Testimonio eliminado correctamente.');
        } else {
            return $this->sendResponse(404, false, 'Testimonio no encontrado.');
        }
    } catch (Exception $e) {
        return $this->sendResponse(500, false, 'Error al eliminar testimonio: ' . $e->getMessage());
    }
}

    // 📊 MÉTODOS DE ESTADÍSTICAS
    private function getEstadisticas() {
        $today = date('Y-m-d');
        
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM usuarios WHERE activo = 1");
        $stmt->execute();
        $totalUsuarios = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'barbero' AND activo = 1");
        $stmt->execute();
        $totalBarberos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM reservas WHERE fecha = ?");
        $stmt->execute([$today]);
        $reservasHoy = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $stmt = $this->conn->prepare("SELECT SUM(s.precio) as total 
                                     FROM reservas r 
                                     JOIN servicios s ON r.servicio_id = s.id 
                                     WHERE r.fecha = ? AND r.estado IN ('confirmada', 'completada')");
        $stmt->execute([$today]);
        $ingresosHoy = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        $firstDayMonth = date('Y-m-01');
        $lastDayMonth = date('Y-m-t');
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM reservas WHERE fecha BETWEEN ? AND ?");
        $stmt->execute([$firstDayMonth, $lastDayMonth]);
        $reservasMes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM reservas WHERE calificacion IS NOT NULL AND comentario_calificacion IS NOT NULL");
        $stmt->execute();
        $totalTestimonios = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $estadisticas = [
            'total_usuarios' => (int)$totalUsuarios,
            'total_barberos' => (int)$totalBarberos,
            'reservas_hoy' => (int)$reservasHoy,
            'ingresos_hoy' => (float)$ingresosHoy,
            'reservas_mes' => (int)$reservasMes,
            'total_testimonios' => (int)$totalTestimonios,
            'fecha_consulta' => $today
        ];

        return $this->sendResponse(200, true, 'Estadísticas obtenidas', $estadisticas);
    }

    // 🕐 MÉTODOS PARA HORARIOS Y DISPONIBILIDAD
    private function getBarberosHorarios() {
        $sql = "SELECT h.*, u.nombre as barbero_nombre 
                FROM horarios_barberos h 
                JOIN usuarios u ON h.barbero_id = u.id 
                WHERE h.activo = 1 
                ORDER BY u.nombre, h.dia_semana";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $this->sendResponse(200, true, 'Horarios obtenidos', $horarios);
    }

    private function getBarberoHorarios() {
        $barberoId = $_GET['barbero_id'] ?? null;
        
        if (!$barberoId) {
            return $this->sendResponse(400, false, 'ID de barbero requerido');
        }
        
        $sql = "SELECT * FROM horarios_barberos WHERE barbero_id = ? AND activo = 1 ORDER BY dia_semana";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$barberoId]);
        $horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $this->sendResponse(200, true, 'Horarios del barbero obtenidos', $horarios);
    }

    private function verificarDisponibilidadCompleta() {
    $required = ['barbero_id', 'fecha', 'hora', 'duracion'];
    if (!$this->validateInput($required)) {
        return $this->sendResponse(400, false, 'Datos incompletos');
    }
    
    $barberoId = $this->inputData['barbero_id'];
    $fecha = $this->inputData['fecha'];
    $hora = $this->inputData['hora'];
    $duracion = $this->inputData['duracion'];
    
    // ✅ DEBUG: Mostrar datos recibidos
    error_log("🔍 DEBUG Disponibilidad - Input recibido:");
    error_log("   Barbero ID: " . $barberoId);
    error_log("   Fecha: " . $fecha);
    error_log("   Hora original: " . $hora);
    error_log("   Duración: " . $duracion);
    error_log("   Tipo de hora: " . gettype($hora));
    
    // 🔧 NORMALIZAR FORMATO DE HORA
    $hora_normalizada = $this->normalizarHora($hora);
    
    // ✅ DEBUG: Mostrar resultado de normalización
    error_log("🕐 DEBUG Normalización - Hora original: '$hora' -> Normalizada: '$hora_normalizada'");
    
    if (!$hora_normalizada) {
        error_log("❌ DEBUG - Hora no se pudo normalizar: '$hora'");
        return $this->sendResponse(400, false, 'Formato de hora inválido', [
            'disponible' => false,
            'razon' => 'formato_hora_invalido'
        ]);
    }
    
    // ✅ DEBUG: Antes de verificar disponibilidad interna
    error_log("📊 DEBUG - Llamando verificarDisponibilidadInterna:");
    error_log("   Barbero: $barberoId, Fecha: $fecha, Hora: $hora_normalizada, Duración: $duracion");
    
    // 📅 VERIFICAR DISPONIBILIDAD CON HORA NORMALIZADA
    $disponibilidad = $this->verificarDisponibilidadInterna($barberoId, $fecha, $hora_normalizada, $duracion);
    
    // ✅ DEBUG: Mostrar resultado de disponibilidad
    error_log("🎯 DEBUG Resultado Disponibilidad:");
    error_log("   Disponible: " . ($disponibilidad['disponible'] ? 'SÍ' : 'NO'));
    error_log("   Razón: " . ($disponibilidad['razon'] ?? 'No especificada'));
    error_log("   Mensaje: " . ($disponibilidad['mensaje'] ?? 'Sin mensaje'));
    
    if ($disponibilidad['disponible']) {
        error_log("✅ DEBUG - Barbero DISPONIBLE para reserva");
        return $this->sendResponse(200, true, 'Barbero disponible', [
            'disponible' => true,
            'hora_normalizada' => $hora_normalizada
        ]);
    } else {
        error_log("❌ DEBUG - Barbero NO DISPONIBLE: " . $disponibilidad['mensaje']);
        return $this->sendResponse(200, true, $disponibilidad['mensaje'], [
            'disponible' => false, 
            'razon' => $disponibilidad['razon'],
            'hora_normalizada' => $hora_normalizada
        ]);
    }
}

    // 🔧 NUEVO MÉTODO PARA NORMALIZAR HORA
    private function normalizarHora($hora) {
    // ✅ DEBUG: Entrada a normalizarHora
    error_log("🔄 DEBUG normalizarHora - Input: '$hora'");
    
    // Si ya está en formato HH:MM, retornar directamente
    if (preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $hora)) {
        error_log("✅ DEBUG normalizarHora - Ya está en formato HH:MM: '$hora'");
        return $hora;
    }
    
    // Intentar convertir formato decimal (como "0.2" = 12:12 PM)
    if (is_numeric($hora) && $hora >= 0 && $hora < 24) {
        $horas = floor($hora);
        $minutos = round(($hora - $horas) * 60);
        $resultado = sprintf('%02d:%02d', $horas, $minutos);
        error_log("🔢 DEBUG normalizarHora - Convertido de decimal: '$hora' -> '$resultado'");
        return $resultado;
    }
    
    // Intentar parsear con strtotime
    $timestamp = strtotime($hora);
    if ($timestamp !== false) {
        $resultado = date('H:i', $timestamp);
        error_log("⏰ DEBUG normalizarHora - Convertido con strtotime: '$hora' -> '$resultado'");
        return $resultado;
    }
    
    error_log("❌ DEBUG normalizarHora - NO SE PUDO NORMALIZAR: '$hora'");
    return false;
}

    // NUEVO MÉTODO: Obtener barberos disponibles por fecha/hora
    private function getBarberosDisponibles() {
        $required = ['fecha', 'hora'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Fecha y hora requeridas');
        }
        
        $fecha = $this->inputData['fecha'];
        $hora = $this->inputData['hora'];
        
        // Normalizar la hora primero
        $hora_normalizada = $this->normalizarHora($hora);
        if (!$hora_normalizada) {
            return $this->sendResponse(400, false, 'Formato de hora inválido');
        }
        
        try {
            // Usar el procedimiento almacenado que ya tienes
            $sql = "CALL obtener_barberos_disponibles(?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$fecha, $hora_normalizada]);
            $barberos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $this->sendResponse(200, true, 'Barberos disponibles obtenidos', $barberos);
            
        } catch (Exception $e) {
            error_log("Error en getBarberosDisponibles: " . $e->getMessage());
            
            // Fallback: consulta directa si el procedimiento falla
            $sql = "
                SELECT 
                    u.id,
                    u.nombre,
                    u.foto_perfil,
                    u.email,
                    u.telefono,
                    CASE 
                        WHEN u.usa_horario_base = 1 THEN 'Horario Estándar'
                        ELSE 'Horario Personalizado'
                    END as tipo_horario
                FROM usuarios u
                WHERE u.rol = 'barbero' 
                AND u.activo_barbero = 1
                AND verificar_disponibilidad_barbero(u.id, ?, ?) = TRUE
                ORDER BY u.nombre
            ";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$fecha, $hora_normalizada]);
            $barberos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $this->sendResponse(200, true, 'Barberos disponibles obtenidos (fallback)', $barberos);
        }
    }

   private function verificarDisponibilidadInterna($barberoId, $fecha, $hora, $duracion) {
    try {
        error_log("🔎 DEBUG verificarDisponibilidadInterna - Iniciando:");
        error_log("   Barbero: $barberoId, Fecha: $fecha, Hora: $hora, Duración: $duracion");

        // 🔧 Normalizar formato de hora (HH:MM:SS)
        $hora = date('H:i:s', strtotime($hora));

        // Llamar la función SQL
        $sql = "SELECT verificar_disponibilidad_barbero(?, ?, ?) AS disponible";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$barberoId, $fecha, $hora]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // 🔧 CORRECCIÓN CLAVE: convertir explícitamente el valor a entero
        $valor = isset($result['disponible']) ? intval($result['disponible']) : 0;
        $disponible = ($valor === 1);

        error_log("📋 DEBUG - Resultado SQL bruto: " . json_encode($result));
        error_log("📋 DEBUG - Valor interpretado: " . ($disponible ? 'TRUE' : 'FALSE'));

        if (!$disponible) {
            error_log("❌ DEBUG - Barbero NO disponible según función BD");
            return [
                'disponible' => false,
                'razon' => 'no_disponible',
                'mensaje' => 'El barbero no está disponible en este horario'
            ];
        }

        // Calcular hora fin
        $horaFin = date('H:i:s', strtotime($hora . ' + ' . intval($duracion) . ' minutes'));
        error_log("⏱️ DEBUG - Hora inicio: $hora | Fin: $horaFin");

        // Verificar conflictos
        $sql = "SELECT r.id 
                FROM reservas r
                JOIN servicios s ON r.servicio_id = s.id
                WHERE r.barbero_id = ? 
                  AND r.fecha = ? 
                  AND r.estado IN ('pendiente', 'confirmada', 'en_progreso')
                  AND (
                      (r.hora <= ? AND ADDTIME(r.hora, SEC_TO_TIME(s.duracion * 60)) > ?) OR
                      (r.hora < ? AND ADDTIME(r.hora, SEC_TO_TIME(s.duracion * 60)) >= ?) OR
                      (r.hora >= ? AND r.hora < ?)
                  )";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$barberoId, $fecha, $hora, $hora, $horaFin, $horaFin, $hora, $horaFin]);
        $reservaConflictiva = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($reservaConflictiva) {
            error_log("❌ DEBUG - Conflicto con reserva ID: " . $reservaConflictiva['id']);
            return [
                'disponible' => false,
                'razon' => 'reserva_existente',
                'mensaje' => 'Ya existe una reserva en este horario'
            ];
        }

        error_log("🎉 DEBUG - Verificación completada: DISPONIBLE");
        return [
            'disponible' => true,
            'razon' => 'disponible',
            'mensaje' => 'Barbero disponible'
        ];

    } catch (Exception $e) {
        error_log("❌ ERROR en verificarDisponibilidadInterna: " . $e->getMessage());
        return [
            'disponible' => false,
            'razon' => 'error',
            'mensaje' => 'Error al verificar disponibilidad'
        ];
    }
}

    private function getDiasEspeciales() {
        $barberoId = $_GET['barbero_id'] ?? null;
        
        $sql = "SELECT * FROM dias_especiales WHERE 1=1";
        $params = [];
        
        if ($barberoId) {
            $sql .= " AND barbero_id = ?";
            $params[] = $barberoId;
        }
        
        $sql .= " ORDER BY fecha DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $diasEspeciales = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $this->sendResponse(200, true, 'Días especiales obtenidos', $diasEspeciales);
    }

    private function crearDiaEspecial() {
        $required = ['barbero_id', 'fecha', 'tipo'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Datos incompletos');
        }
        
        $barberoId = $this->inputData['barbero_id'];
        $fecha = $this->inputData['fecha'];
        $tipo = $this->inputData['tipo'];
        $descripcion = $this->inputData['descripcion'] ?? '';
        $todoElDia = $this->inputData['todo_el_dia'] ?? 1;
        $horaInicio = $this->inputData['hora_inicio'] ?? null;
        $horaFin = $this->inputData['hora_fin'] ?? null;
        
        $sql = "INSERT INTO dias_especiales (barbero_id, fecha, tipo, descripcion, todo_el_dia, hora_inicio, hora_fin) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if ($stmt->execute([$barberoId, $fecha, $tipo, $descripcion, $todoElDia, $horaInicio, $horaFin])) {
            return $this->sendResponse(201, true, 'Día especial creado exitosamente');
        } else {
            return $this->sendResponse(500, false, 'Error al crear día especial');
        }
    }

    private function updateBarberoHorarios() {
        $required = ['barbero_id', 'horarios'];
        if (!$this->validateInput($required)) {
            return $this->sendResponse(400, false, 'Datos incompletos');
        }
        
        $barberoId = $this->inputData['barbero_id'];
        $horarios = $this->inputData['horarios'];
        
        $sql = "UPDATE horarios_barberos SET activo = 0 WHERE barbero_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$barberoId]);
        
        foreach ($horarios as $horario) {
            $sql = "INSERT INTO horarios_barberos (barbero_id, dia_semana, hora_inicio, hora_fin, activo) 
                    VALUES (?, ?, ?, ?, 1) 
                    ON DUPLICATE KEY UPDATE hora_inicio = ?, hora_fin = ?, activo = 1";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $barberoId, 
                $horario['dia_semana'], 
                $horario['hora_inicio'], 
                $horario['hora_fin'],
                $horario['hora_inicio'],
                $horario['hora_fin']
            ]);
        }
        
        return $this->sendResponse(200, true, 'Horarios actualizados exitosamente');
    }

    // 🔧 MÉTODOS AUXILIARES
    private function validateInput($requiredFields) {
        foreach ($requiredFields as $field) {
            if (!isset($this->inputData[$field]) || empty($this->inputData[$field])) {
                return false;
            }
        }
        return true;
    }

    private function sendResponse($statusCode, $success, $message, $data = null) {
        http_response_code($statusCode);
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Ejecutar la API
$api = new BarberiaAPI();
$api->processRequest();