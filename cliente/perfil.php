<?php
require_once '../includes/auth.php';
require_once '../db.php';
requireAuth();
$user = getCurrentUser();

// Solo clientes pueden acceder
if ($user['rol'] !== 'cliente') {
    header('Location: ../index.php');
    exit;
}

$user = $_SESSION['user'];
$mensaje = '';
$tipoMensaje = '';

// Procesar actualización de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = new Database();
        $pdo = $db->getConnection();
        
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        
        // Validaciones
        if (empty($nombre) || empty($email)) {
            throw new Exception('Nombre y email son obligatorios');
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('El formato del email no es válido');
        }
        
        // Verificar si el email ya existe (excluyendo al usuario actual)
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user['id']]);
        
        if ($stmt->fetch()) {
            throw new Exception('El email ya está en uso por otro usuario');
        }
        
        // Actualizar datos
        $stmt = $pdo->prepare("
            UPDATE usuarios 
            SET nombre = ?, email = ?, telefono = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        
        $stmt->execute([$nombre, $email, $telefono, $user['id']]);
        
        // Actualizar datos en sesión
        $_SESSION['user']['nombre'] = $nombre;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['telefono'] = $telefono;
        
        $mensaje = 'Perfil actualizado correctamente';
        $tipoMensaje = 'success';
        
    } catch (Exception $e) {
        $mensaje = $e->getMessage();
        $tipoMensaje = 'danger';
    }
}

// Cargar datos actualizados del usuario Y estadísticas
try {
    $db = new Database();
    $pdo = $db->getConnection();
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$user['id']]);
    $usuarioActual = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Cargar estadísticas para el perfil
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_reservas,
            SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as completadas
        FROM reservas 
        WHERE cliente_id = ?
    ");
    $stmt->execute([$user['id']]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $usuarioActual = $user;
    $stats = ['total_reservas' => 0, 'completadas' => 0];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Barbería Moderna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --color-primary: #d4af37;
            --color-primary-dark: #b8941f;
            --color-secondary: #2c3e50;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-brand {
            font-weight: bold;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid #f8f9fa;
            padding: 1.25rem 1.5rem;
            border-radius: 15px 15px 0 0 !important;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--color-primary);
        }
        
        .form-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
        
        .btn-primary {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }
        
        .btn-primary:hover {
            background-color: var(--color-primary-dark);
            border-color: var(--color-primary-dark);
        }
        
        .btn-outline-primary {
            color: var(--color-primary);
            border-color: var(--color-primary);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            color: white;
        }
        
        .text-primary {
            color: var(--color-primary) !important;
        }
        
        .nav-link.active {
            background-color: var(--color-primary) !important;
            border-color: var(--color-primary) !important;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, var(--color-primary), var(--color-primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 3rem;
        }
        
        .sidebar-stats {
            background: linear-gradient(135deg, var(--color-secondary), #34495e);
            color: white;
            border-radius: 15px;
        }
        
        .sidebar-stats .stat-number {
            color: white;
        }
        
        .action-btn {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 0.75rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            border-color: var(--color-primary);
            background-color: rgba(212, 175, 55, 0.1);
        }
        
        .modal-header {
            border-bottom: 2px solid #f8f9fa;
        }
        
        .modal-footer {
            border-top: 2px solid #f8f9fa;
        }
        
        .form-control-lg {
            border-radius: 10px;
            padding: 0.75rem 1rem;
        }
        
        .input-group-text {
            border-radius: 10px 0 0 10px;
            background-color: #f8f9fa;
            border-right: none;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
        
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-cut"></i> Barbería Moderna
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Mi Dashboard
                </a>
                <a class="nav-link text-danger" href="../pages/logout.php">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-dark">
                <i class="fas fa-user-circle text-warning"></i> Mi Perfil
            </h1>
            <a href="dashboard.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>

        <!-- Mensajes -->
        <?php if ($mensaje): ?>
            <div class="alert alert-<?= $tipoMensaje ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?= $tipoMensaje === 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
                <?= htmlspecialchars($mensaje) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Información Personal -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user-edit text-warning"></i> Información Personal
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="form-perfil">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">
                                        <i class="fas fa-user text-warning me-1"></i>Nombre Completo *
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="nombre" name="nombre" 
                                           value="<?= htmlspecialchars($usuarioActual['nombre'] ?? '') ?>" required
                                           placeholder="Ingresa tu nombre completo">
                                    <div class="form-text">Tu nombre completo como aparece en tu identificación</div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope text-warning me-1"></i>Email *
                                    </label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" 
                                           value="<?= htmlspecialchars($usuarioActual['email'] ?? '') ?>" required
                                           placeholder="tu@email.com">
                                    <div class="form-text">Usaremos este email para contactarte</div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">
                                        <i class="fas fa-phone text-warning me-1"></i>Teléfono
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-mobile-alt text-muted"></i>
                                        </span>
                                        <input type="tel" class="form-control form-control-lg border-start-0" id="telefono" name="telefono" 
                                               value="<?= htmlspecialchars($usuarioActual['telefono'] ?? '') ?>" 
                                               placeholder="+57 300 123 4567">
                                    </div>
                                    <div class="form-text">Número donde podemos localizarte</div>
                                </div>
                                
                                <!-- Espacio adicional para mantener el diseño balanceado -->
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-light border-0 h-100">
                                        <div class="card-body text-center d-flex flex-column justify-content-center">
                                            <i class="fas fa-user-check text-muted fa-2x mb-2"></i>
                                            <small class="text-muted">Perfil verificado</small>
                                            <small class="text-success">
                                                <i class="fas fa-check-circle me-1"></i>Activo
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-user-tag text-warning me-1"></i>Rol
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fas fa-shield text-<?= $usuarioActual['rol'] === 'admin' ? 'danger' : ($usuarioActual['rol'] === 'barbero' ? 'success' : 'primary') ?>"></i>
                                        </span>
                                        <input type="text" class="form-control form-control-lg" 
                                               value="<?= ucfirst($usuarioActual['rol']) ?>" 
                                               style="background-color: #f8f9fa;" disabled>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt text-warning me-1"></i>Fecha de Registro
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="fas fa-clock text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control form-control-lg" 
                                               value="<?= !empty($usuarioActual['fecha_registro']) ? date('d/m/Y H:i', strtotime($usuarioActual['fecha_registro'])) : 'No disponible' ?>" 
                                               style="background-color: #f8f9fa;" disabled>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Información adicional del perfil -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card bg-light border-0">
                                        <div class="card-body py-3">
                                            <div class="row text-center">
                                                <div class="col-md-4 border-end">
                                                    <div class="text-primary fw-bold"><?= $stats['total_reservas'] ?? 0 ?></div>
                                                    <small class="text-muted">Total Reservas</small>
                                                </div>
                                                <div class="col-md-4 border-end">
                                                    <div class="text-success fw-bold"><?= $stats['completadas'] ?? 0 ?></div>
                                                    <small class="text-muted">Completadas</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="text-warning fw-bold"><?= ($stats['total_reservas'] ?? 0) - ($stats['completadas'] ?? 0) ?></div>
                                                    <small class="text-muted">Pendientes</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-save me-2"></i> Guardar Cambios
                                </button>
                                <button type="reset" class="btn btn-outline-secondary btn-lg px-4">
                                    <i class="fas fa-undo me-2"></i> Restablecer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar - Acciones Rápidas -->
            <div class="col-lg-4">
                <!-- Tarjeta de Usuario -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <div class="profile-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <h5 class="mb-1"><?= htmlspecialchars($usuarioActual['nombre']) ?></h5>
                        <p class="text-muted mb-2"><?= ucfirst($usuarioActual['rol']) ?></p>
                        <div class="small text-muted mb-2">
                            <i class="fas fa-envelope"></i> <?= htmlspecialchars($usuarioActual['email']) ?>
                        </div>
                        <?php if (!empty($usuarioActual['telefono'])): ?>
                            <div class="small text-muted">
                                <i class="fas fa-phone"></i> <?= htmlspecialchars($usuarioActual['telefono']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Acciones Rápidas -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-cog text-warning"></i> Acciones Rápidas
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary action-btn" data-bs-toggle="modal" data-bs-target="#modalPassword">
                                <i class="fas fa-key"></i> Cambiar Contraseña
                            </button>
                            
                            <button class="btn btn-outline-primary action-btn" id="btnExportData">
                                <i class="fas fa-download"></i> Exportar Mis Datos
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Estadísticas -->
                <div class="card shadow-sm sidebar-stats">
                    <div class="card-header bg-transparent border-0">
                        <h6 class="card-title mb-0 text-white">
                            <i class="fas fa-chart-bar"></i> Mi Actividad
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="stat-number"><?= $stats['total_reservas'] ?? 0 ?></div>
                                <small class="text-light">Total Reservas</small>
                            </div>
                            <div class="col-6">
                                <div class="stat-number"><?= $stats['completadas'] ?? 0 ?></div>
                                <small class="text-light">Completadas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Cambiar Contraseña -->
    <div class="modal fade" id="modalPassword" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-key text-warning"></i> Cambiar Contraseña
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="form-password">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control form-control-lg" id="current_password" required
                                   placeholder="Ingresa tu contraseña actual">
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control form-control-lg" id="new_password" required minlength="6"
                                   placeholder="Mínimo 6 caracteres">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control form-control-lg" id="confirm_password" required
                                   placeholder="Repite tu nueva contraseña">
                        </div>
                    </form>
                    <div id="password-message" class="alert d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnChangePassword">
                        <i class="fas fa-save"></i> Cambiar Contraseña
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Cambiar contraseña
    document.getElementById('btnChangePassword')?.addEventListener('click', async function() {
        const currentPassword = document.getElementById('current_password').value;
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const messageDiv = document.getElementById('password-message');
        
        // Validaciones
        if (!currentPassword || !newPassword || !confirmPassword) {
            showMessage('Por favor completa todos los campos', 'danger');
            return;
        }
        
        if (newPassword.length < 6) {
            showMessage('La nueva contraseña debe tener al menos 6 caracteres', 'danger');
            return;
        }
        
        if (newPassword !== confirmPassword) {
            showMessage('Las contraseñas no coinciden', 'danger');
            return;
        }
        
        try {
            const response = await fetch('../api.php/cambiar-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                showMessage('Contraseña cambiada correctamente', 'success');
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalPassword'));
                    modal.hide();
                    document.getElementById('form-password').reset();
                }, 2000);
            } else {
                showMessage(result.message || 'Error al cambiar contraseña', 'danger');
            }
            
        } catch (error) {
            showMessage('Error de conexión', 'danger');
        }
        
        function showMessage(message, type) {
            messageDiv.className = `alert alert-${type}`;
            messageDiv.textContent = message;
            messageDiv.classList.remove('d-none');
        }
    });

    // Exportar datos
    document.getElementById('btnExportData')?.addEventListener('click', function() {
        if (confirm('¿Deseas exportar tus datos personales?')) {
            window.location.href = '../api.php/exportar-datos';
        }
    });

    // Validación del formulario de perfil
    document.getElementById('form-perfil')?.addEventListener('submit', function(e) {
        const nombre = document.getElementById('nombre').value.trim();
        const email = document.getElementById('email').value.trim();
        
        if (!nombre || !email) {
            e.preventDefault();
            alert('Por favor completa los campos obligatorios');
            return;
        }
        
        if (!isValidEmail(email)) {
            e.preventDefault();
            alert('Por favor ingresa un email válido');
            return;
        }
    });

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Efectos visuales para los inputs
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focus');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focus');
        });
    });
    </script>
</body>
</html>