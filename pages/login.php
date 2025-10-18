<?php
// login.php - procesa login en el mismo archivo (POST) y muestra formulario (GET)

// --- Opcional: mostrar errores durante desarrollo (comentar en producción) ---
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// --- Inicio de sesión y CSRF ---
session_start();

// Generar token CSRF para formularios (GET)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}
$csrf_token = $_SESSION['csrf_token'];

// --- Mensajes para la UI ---
$errors = [];
$success = null;

// --- Conexión a la base de datos ---
// Intentamos usar un archivo db.php con clase Database; si no existe, usamos defaults.
// Ajusta esto según tu proyecto.
$db = null;
try {
    if (file_exists(__DIR__ . '/db.php')) {
        require_once __DIR__ . '/db.php';
        // Asume que db.php define class Database { public function getConnection() { ... } }
        if (class_exists('Database')) {
            $database = new Database();
            $db = $database->getConnection();
        }
    }
    // Fallback: conexión directa si no hay db.php o falla la clase
    if (!$db) {
        // Cambia las credenciales según tu entorno local
        $host = '127.0.0.1';
        $port = 3306;
        $dbname = 'db_barberia22'; // <- verifica este nombre si tu BD se llama distinto (ej "login")
        $dbuser = 'root';
        $dbpass = '';
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $db = new PDO($dsn, $dbuser, $dbpass, $options);
    }
} catch (PDOException $e) {
    // Error crítico de conexión: mostramos un mensaje amigable y terminamos.
    $errors[] = "Error de conexión con la base de datos. Detalle: " . htmlspecialchars($e->getMessage());
}

// --- Procesar POST (login) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar token CSRF
    $posted_token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $posted_token)) {
        $errors[] = "Petición inválida (CSRF). Recarga la página e inténtalo de nuevo.";
    } else {
        // Obtener y validar campos
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $errors[] = "Completa ambos campos: email y contraseña.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El email no tiene un formato válido.";
        } else {
            // Si no hay errores previos, consultar usuario
            try {
                $stmt = $db->prepare("SELECT id, nombre, email, password, rol, telefono, activo FROM usuarios WHERE email = ? LIMIT 1");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    $errors[] = "Credenciales incorrectas.";
                } else {
                    if (isset($user['activo']) && (int)$user['activo'] !== 1) {
                        $errors[] = "Cuenta inactiva. Contacta al administrador.";
                    } else {
                        // Verificar password
                        if (!empty($user['password']) && password_verify($password, $user['password'])) {
                            // Login exitoso: limpiar password del array y guardar sesión
                            unset($user['password']);
                            // Regenerar session id para evitar fijación de sesión
                            session_regenerate_id(true);
                            $_SESSION['user'] = $user;

                            // Opcional: crear token de sesión / ultima actividad
                            $_SESSION['last_activity'] = time();

                            $success = "Inicio de sesión exitoso. Redirigiendo...";

                            // Redirigir según rol (ajusta nombres de rol a los que usa tu app)
                            $role = strtolower($user['rol'] ?? '');
if ($role === 'admin') {
    header("Location: ../admin/dashboard.php");
    exit;
} elseif ($role === 'barbero' || $role === 'barber') {
    header("Location: ../barbero/dashboard.php");
    exit;
} elseif ($role === 'cliente' || $role === 'user') {
    header("Location: ../index.php");
    exit;
} else {
    // fallback al index
    header("Location: ../index.php");
    exit;
}
                        } else {
                            $errors[] = "Credenciales incorrectas.";
                        }
                    }
                }
            } catch (PDOException $e) {
                $errors[] = "Error en la consulta: " . htmlspecialchars($e->getMessage());
            }
        }
    }
    // Generar nuevo token CSRF luego del POST para evitar reuso
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    $csrf_token = $_SESSION['csrf_token'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Barbería Moderna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .user-role-badge {
            font-size: 0.8em;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="login-card p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-cut fa-3x text-primary mb-3"></i>
                            <h2>Barbería Moderna</h2>
                            <p class="text-muted">Iniciar Sesión</p>
                        </div>

                        <!-- Mensajes -->
                        <?php if (!empty($errors)): ?>
                            <div class="mb-3">
                                <?php foreach ($errors as $err): ?>
                                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($err) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="mb-3">
                                <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
                            </div>
                        <?php endif; ?>

                        <!-- Formulario -->
                        <form id="login-form" method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Ingresa tu correo" required
                                  value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="mb-0">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
                            <a href="../index.php" class="text-muted"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (opcional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
