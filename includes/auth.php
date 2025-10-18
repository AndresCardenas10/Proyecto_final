<?php
/**
 * Sistema de autenticación y manejo de sesiones - VERSIÓN OPTIMIZADA
 */

// Iniciar sesión solo si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir la conexión a la base de datos
include_once __DIR__ . '/../db.php';

class Auth {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($email, $password) {
    $stmt = $this->conn->prepare("SELECT id, nombre, email, password, rol, telefono FROM usuarios WHERE email = ? AND activo = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Limpiar datos sensibles antes de devolver/usar
        unset($user['password']);
        // Guardar sesión
        $_SESSION['user'] = $user;
        return [
            'success' => true,
            'message' => 'Login exitoso',
            'user' => $user
        ];
    }

    return [
        'success' => false,
        'message' => 'Credenciales incorrectas'
    ];
}


    public function logout() {
        // ✅ LIMPIAR completamente la sesión
        $_SESSION = array();
        
        // Destruir la sesión y cookie
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        
        // ✅ ELIMINAR cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        return true;
    }

    public function isLoggedIn() {
        // Verificar si existe usuario en sesión
        if (empty($_SESSION['user'])) {
            return false;
        }
        
        // Inicializar last_activity si no existe
        if (!isset($_SESSION['last_activity'])) {
            $_SESSION['last_activity'] = time();
            return true;
        }
        
        // Calcular tiempo transcurrido desde la última actividad
        $inactive_time = time() - $_SESSION['last_activity'];
        $session_timeout = 8 * 60 * 60; // 8 horas en segundos
        
        // Verificar si la sesión ha expirado
        if ($inactive_time > $session_timeout) {
            $this->logout();
            return false;
        }
        
        // Actualizar last_activity (solo si ha pasado más de 1 minuto para evitar escrituras constantes)
        if ($inactive_time > 60) {
            $_SESSION['last_activity'] = time();
        }
        
        return true;
    }

    public function getUser() {
        return $this->isLoggedIn() ? $_SESSION['user'] : null;
    }

    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            header('Location: ../pages/login.php');
            exit;
        }
    }

    public function requireRole($role) {
        $this->requireAuth();
        $user = $this->getUser();
        
        if ($user['rol'] !== $role) {
            http_response_code(403);
            echo "Acceso denegado. Se requiere rol: $role";
            exit;
        }
    }

    public function isAdmin() {
        $user = $this->getUser();
        return $user && $user['rol'] === 'admin';
    }

    public function isBarbero() {
        $user = $this->getUser();
        return $user && $user['rol'] === 'barbero';
    }

    public function isCliente() {
        $user = $this->getUser();
        return $user && $user['rol'] === 'cliente';
    }
}

// ==================================================
// HELPER FUNCTIONS - VERSIÓN OPTIMIZADA COMPLETA
// ==================================================

// Instancia única de Auth (singleton pattern)
function getAuthInstance() {
    static $auth = null;
    if ($auth === null) {
        $auth = new Auth();
    }
    return $auth;
}

/**
 * Verifica si el usuario está autenticado
 */
function checkAuth() {
    return getAuthInstance()->isLoggedIn();
}

/**
 * Obtiene el usuario actual
 */
function getCurrentUser() {
    return getAuthInstance()->getUser();
}

/**
 * Requiere autenticación (redirige al login si no está autenticado)
 */
function requireAuth() {
    getAuthInstance()->requireAuth();
}

/**
 * Requiere rol de administrador
 */
function requireAdmin() {
    $auth = getAuthInstance();
    $auth->requireAuth();
    $user = $auth->getUser();
    
    if ($user['rol'] !== 'admin') {
        http_response_code(403);
        echo "Acceso denegado. Se requiere rol de administrador";
        exit;
    }
}

/**
 * Requiere rol de barbero
 */
function requireBarbero() {
    $auth = getAuthInstance();
    $auth->requireAuth();
    $user = $auth->getUser();
    
    if ($user['rol'] !== 'barbero') {
        http_response_code(403);
        echo "Acceso denegado. Se requiere rol de barbero";
        exit;
    }
}

/**
 * Requiere rol de cliente
 */
function requireCliente() {
    $auth = getAuthInstance();
    $auth->requireAuth();
    $user = $auth->getUser();
    
    if ($user['rol'] !== 'cliente') {
        http_response_code(403);
        echo "Acceso denegado. Se requiere rol de cliente";
        exit;
    }
}

function redirectByRole() {
    $auth = getAuthInstance();
    if ($auth->isLoggedIn()) {
        $user = $auth->getUser();
        $redirectUrls = [
            'admin' => '../admin/dashboard.php',
            'barbero' => '../barbero/dashboard.php', 
            'cliente' => '../cliente/dashboard.php'  // ✅ CORREGIDO
        ];
        
        if (isset($redirectUrls[$user['rol']])) {
            header('Location: ' . $redirectUrls[$user['rol']]);
            exit;
        }
    }
}

/**
 * Verifica si el usuario tiene un rol específico
 */
function hasRole($role) {
    $user = getCurrentUser();
    return $user && $user['rol'] === $role;
}

/**
 * Verifica si el usuario tiene al menos uno de los roles especificados
 */
function hasAnyRole($roles) {
    $user = getCurrentUser();
    return $user && in_array($user['rol'], (array)$roles);
}

/**
 * Obtiene el ID del usuario actual
 */
function getCurrentUserId() {
    $user = getCurrentUser();
    return $user ? $user['id'] : null;
}

/**
 * Obtiene el nombre del usuario actual
 */
function getCurrentUserName() {
    $user = getCurrentUser();
    return $user ? $user['nombre'] : null;
}

/**
 * Obtiene el rol del usuario actual
 */
function getCurrentUserRole() {
    $user = getCurrentUser();
    return $user ? $user['rol'] : null;
}
?>