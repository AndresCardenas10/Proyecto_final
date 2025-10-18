<?php
require_once '../includes/auth.php';
requireAdmin();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Barbería Moderna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            background: #343a40;
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 10px 15px;
            margin: 5px 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: #495057;
        }
        .stat-card {
            border: none;
            border-radius: 10px;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .user-badge {
            font-size: 0.8em;
        }
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h4 class="text-warning">
                        <i class="fas fa-cut"></i> Admin Panel
                    </h4>
                    <p class="text-muted small">
                        Bienvenido, <?= $user['nombre'] ?>
                        <span class="badge bg-danger user-badge">Admin</span>
                    </p>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" href="gestion-usuarios.php">
                        <i class="fas fa-users"></i> Usuarios
                    </a>
                    <a class="nav-link" href="gestion-servicios.php">
                        <i class="fas fa-scissors"></i> Servicios
                    </a>
                    <a class="nav-link" href="gestion-reservas.php">
                        <i class="fas fa-calendar-check"></i> Reservas
                    </a>
                    <a class="nav-link" href="gestion-testimonios.php">
                        <i class="fas fa-star"></i> Testimonios
                    </a>
                    <hr>
                    <a class="nav-link" href="../index.php">
                        <i class="fas fa-home"></i> Sitio Web
                    </a>
                    <a class="nav-link text-danger" href="../pages/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Dashboard de Administración</h2>
                        <div>
                            <span class="badge bg-warning me-2">Administrador</span>
                            <span class="text-muted"><?= $user['email'] ?></span>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 id="total-usuarios">0</h4>
                                            <p>Total Usuarios</p>
                                        </div>
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 id="total-reservas">0</h4>
                                            <p>Reservas Hoy</p>
                                        </div>
                                        <i class="fas fa-calendar-day fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card bg-warning text-dark">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 id="total-barberos">0</h4>
                                            <p>Barberos Activos</p>
                                        </div>
                                        <i class="fas fa-user-check fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card stat-card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 id="total-servicios">0</h4>
                                            <p>Servicios Activos</p>
                                        </div>
                                        <i class="fas fa-scissors fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Acciones Rápidas</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <a href="gestion-usuarios.php" class="btn btn-outline-primary w-100">
                                                <i class="fas fa-user-plus"></i> Crear Usuario
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="gestion-servicios.php" class="btn btn-outline-success w-100">
                                                <i class="fas fa-plus-circle"></i> Nuevo Servicio
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="gestion-reservas.php" class="btn btn-outline-warning w-100">
                                                <i class="fas fa-calendar-plus"></i> Ver Reservas
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="gestion-testimonios.php" class="btn btn-outline-info w-100">
                                                <i class="fas fa-star"></i> Moderar Testimonios
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Reservations -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Reservas Recientes</h5>
                                    <a href="gestion-reservas.php" class="btn btn-sm btn-primary">Ver Todas</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Cliente</th>
                                                    <th>Servicio</th>
                                                    <th>Barbero</th>
                                                    <th>Fecha</th>
                                                    <th>Hora</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody id="reservas-recientes">
                                                <tr>
                                                    <td colspan="6" class="text-center">
                                                        <div class="spinner-border text-primary" role="status">
                                                            <span class="visually-hidden">Cargando...</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Resumen de Usuarios</h5>
                                </div>
                                <div class="card-body">
                                    <div id="resumen-usuarios">
                                        <div class="text-center">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Cargando...</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class AdminDashboard {
            constructor() {
                this.apiBase = '../api.php';
                this.loadStatistics();
                this.loadRecentReservations();
                this.loadUserSummary();
            }

            async loadStatistics() {
                try {
                    // Cargar usuarios
                    const usersResponse = await fetch(`${this.apiBase}/usuarios`);
                    const usersData = await usersResponse.json();
                    if (usersData.success) {
                        document.getElementById('total-usuarios').textContent = usersData.data.length;
                        const barberos = usersData.data.filter(user => user.rol === 'barbero');
                        document.getElementById('total-barberos').textContent = barberos.length;
                    }

                    // Cargar servicios
                    const servicesResponse = await fetch(`${this.apiBase}/servicios-activos`);
                    const servicesData = await servicesResponse.json();
                    if (servicesData.success) {
                        document.getElementById('total-servicios').textContent = servicesData.data.length;
                    }

                    // Cargar reservas de hoy
                    const today = new Date().toISOString().split('T')[0];
                    const reservasResponse = await fetch(`${this.apiBase}/reservas`);
                    const reservasData = await reservasResponse.json();
                    if (reservasData.success) {
                        const reservasHoy = reservasData.data.filter(reserva => reserva.fecha === today);
                        document.getElementById('total-reservas').textContent = reservasHoy.length;
                    }

                } catch (error) {
                    console.error('Error cargando estadísticas:', error);
                    this.showError('Error cargando estadísticas');
                }
            }

            async loadRecentReservations() {
                try {
                    const response = await fetch(`${this.apiBase}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const reservasRecientes = result.data.slice(0, 5);
                        this.displayRecentReservations(reservasRecientes);
                    }
                } catch (error) {
                    console.error('Error cargando reservas recientes:', error);
                    this.showError('Error cargando reservas recientes');
                }
            }

            async loadUserSummary() {
                try {
                    const response = await fetch(`${this.apiBase}/usuarios`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.displayUserSummary(result.data);
                    }
                } catch (error) {
                    console.error('Error cargando resumen de usuarios:', error);
                    this.showError('Error cargando resumen de usuarios');
                }
            }

            displayRecentReservations(reservas) {
                const container = document.getElementById('reservas-recientes');
                
                if (!reservas || reservas.length === 0) {
                    container.innerHTML = '<tr><td colspan="6" class="text-center">No hay reservas recientes</td></tr>';
                    return;
                }

                container.innerHTML = reservas.map(reserva => `
                    <tr>
                        <td>${reserva.cliente_nombre || 'N/A'}</td>
                        <td>${reserva.servicio_nombre || 'N/A'}</td>
                        <td>${reserva.barbero_nombre || 'N/A'}</td>
                        <td>${reserva.fecha}</td>
                        <td>${reserva.hora}</td>
                        <td>
                            <span class="badge ${this.getStatusBadge(reserva.estado)}">
                                ${this.getStatusText(reserva.estado)}
                            </span>
                        </td>
                    </tr>
                `).join('');
            }

            displayUserSummary(usuarios) {
                const container = document.getElementById('resumen-usuarios');
                
                const counts = {
                    admin: usuarios.filter(u => u.rol === 'admin').length,
                    barbero: usuarios.filter(u => u.rol === 'barbero').length,
                    cliente: usuarios.filter(u => u.rol === 'cliente').length
                };

                container.innerHTML = `
                    <div class="mb-3">
                        <strong>Administradores:</strong>
                        <span class="badge bg-danger float-end">${counts.admin}</span>
                    </div>
                    <div class="mb-3">
                        <strong>Barberos:</strong>
                        <span class="badge bg-warning float-end">${counts.barbero}</span>
                    </div>
                    <div class="mb-3">
                        <strong>Clientes:</strong>
                        <span class="badge bg-success float-end">${counts.cliente}</span>
                    </div>
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">Total: ${usuarios.length} usuarios</small>
                    </div>
                `;
            }

            getStatusBadge(status) {
                const badges = {
                    'pendiente': 'bg-warning',
                    'confirmada': 'bg-success',
                    'en_progreso': 'bg-info',
                    'completada': 'bg-primary',
                    'cancelada': 'bg-danger',
                    'no_show': 'bg-secondary'
                };
                return badges[status] || 'bg-secondary';
            }

            getStatusText(status) {
                const texts = {
                    'pendiente': 'Pendiente',
                    'confirmada': 'Confirmada',
                    'en_progreso': 'En Progreso',
                    'completada': 'Completada',
                    'cancelada': 'Cancelada'
                };
                return texts[status] || status;
            }

            showError(message) {
                this.showMessage(message, 'danger');
            }

            showSuccess(message) {
                this.showMessage(message, 'success');
            }

            showMessage(message, type) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
                alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                const mainContent = document.querySelector('.main-content');
                mainContent.insertBefore(alertDiv, mainContent.firstChild);

                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv);
                    }
                }, 5000);
            }
        }

        // Inicializar dashboard cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', () => {
            new AdminDashboard();
        });
    </script>
</body>
</html>