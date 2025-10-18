<?php
require_once '../includes/auth.php';
requireBarbero();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Panel - Barbería Moderna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: #bdc3c7;
            padding: 10px 15px;
            margin: 5px 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: #34495e;
        }
        .appointment-card {
            border-left: 4px solid #3498db;
            margin-bottom: 10px;
            transition: transform 0.2s;
        }
        .appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .appointment-card.completed {
            border-left-color: #27ae60;
        }
        .appointment-card.cancelled {
            border-left-color: #e74c3c;
        }
        .appointment-card.in-progress {
            border-left-color: #f39c12;
        }
        .user-badge {
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h5 class="text-warning">
                        <i class="fas fa-user-check"></i> Panel Barbero
                    </h5>
                    <p class="text-muted small">
                        Hola, <?= $user['nombre'] ?>
                        <span class="badge bg-warning user-badge">Barbero</span>
                    </p>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Mi Dashboard
                    </a>
                    <a class="nav-link" href="calendario.php">
                        <i class="fas fa-calendar-alt"></i> Mi Calendario
                    </a>
                    <a class="nav-link" href="mis-citas.php">
                        <i class="fas fa-list"></i> Mis Citas
                    </a>
                    <a class="nav-link" href="historial.php">
                        <i class="fas fa-history"></i> Historial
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
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Mi Dashboard</h2>
                    <div>
                        <span class="badge bg-info me-2">Barbero</span>
                        <span class="text-muted"><?= $user['email'] ?></span>
                    </div>
                </div>

                <!-- Today's Stats -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 id="citas-hoy">0</h4>
                                        <p>Citas Hoy</p>
                                    </div>
                                    <i class="fas fa-calendar-day fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 id="completadas-hoy">0</h4>
                                        <p>Completadas</p>
                                    </div>
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 id="pendientes-hoy">0</h4>
                                        <p>Pendientes</p>
                                    </div>
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's Appointments -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Citas de Hoy</h5>
                                <span class="badge bg-primary" id="fecha-hoy"></span>
                            </div>
                            <div class="card-body">
                                <div id="citas-hoy-container">
                                    <div class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Cargando citas...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Acciones Rápidas</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <a href="calendario.php" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-calendar-alt"></i> Ver Mi Calendario
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <a href="mis-citas.php" class="btn btn-outline-success w-100">
                                            <i class="fas fa-list"></i> Todas Mis Citas
                                        </a>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <a href="historial.php" class="btn btn-outline-info w-100">
                                            <i class="fas fa-chart-bar"></i> Mi Historial
                                        </a>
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
        class BarberoDashboard {
            constructor() {
                this.apiBase = '../api.php';
                this.barberoId = <?= $user['id'] ?>;
                this.loadTodaysAppointments();
                this.setTodayDate();
            }

            setTodayDate() {
                const today = new Date();
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                document.getElementById('fecha-hoy').textContent = today.toLocaleDateString('es-ES', options);
            }

            async loadTodaysAppointments() {
                try {
                    const today = new Date().toISOString().split('T')[0];
                    const response = await fetch(`${this.apiBase}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const todasReservas = result.data;
                        const misCitasHoy = todasReservas.filter(reserva => 
                            reserva.barbero_id == this.barberoId && reserva.fecha === today
                        );

                        this.updateStats(misCitasHoy);
                        this.displayTodaysAppointments(misCitasHoy);
                    } else {
                        this.showError('Error cargando citas: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error cargando citas:', error);
                    this.showError('Error de conexión al cargar citas');
                }
            }

            updateStats(citas) {
                document.getElementById('citas-hoy').textContent = citas.length;
                
                const completadas = citas.filter(cita => cita.estado === 'completada').length;
                const pendientes = citas.filter(cita => 
                    cita.estado === 'pendiente' || cita.estado === 'confirmada' || cita.estado === 'en_progreso'
                ).length;
                
                document.getElementById('completadas-hoy').textContent = completadas;
                document.getElementById('pendientes-hoy').textContent = pendientes;
            }

            displayTodaysAppointments(citas) {
                const container = document.getElementById('citas-hoy-container');
                
                if (!citas || citas.length === 0) {
                    container.innerHTML = `
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                            <p>No tienes citas programadas para hoy.</p>
                            <small>¡Disfruta de un día tranquilo!</small>
                        </div>
                    `;
                    return;
                }

                // Ordenar citas por hora
                citas.sort((a, b) => a.hora.localeCompare(b.hora));

                container.innerHTML = citas.map(cita => `
                    <div class="card appointment-card ${this.getCardClass(cita.estado)}">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <strong class="h5 text-primary">${cita.hora}</strong>
                                </div>
                                <div class="col-md-4">
                                    <strong>${cita.cliente_nombre || 'Cliente'}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-phone"></i> ${cita.cliente_telefono || 'N/A'}
                                    </small>
                                    <br>
                                    <small class="text-primary">
                                        <i class="fas fa-scissors"></i> ${cita.servicio_nombre}
                                    </small>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge ${this.getStatusBadge(cita.estado)}">
                                        ${this.getStatusText(cita.estado)}
                                    </span>
                                    <br>
                                    <small class="text-muted">$${cita.servicio_precio || '0'}</small>
                                    <br>
                                    <small class="text-muted">${cita.servicio_duracion || '0'} min</small>
                                </div>
                                <div class="col-md-3 text-end">
                                    ${this.getActionButtons(cita)}
                                </div>
                            </div>
                            ${cita.notas ? `
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <small class="text-muted">
                                            <i class="fas fa-sticky-note"></i> ${cita.notas}
                                        </small>
                                    </div>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `).join('');
            }

            getCardClass(status) {
                const classes = {
                    'completada': 'completed',
                    'cancelada': 'cancelled',
                    'en_progreso': 'in-progress'
                };
                return classes[status] || '';
            }

            getStatusBadge(status) {
                const badges = {
                    'pendiente': 'bg-warning',
                    'confirmada': 'bg-success',
                    'en_progreso': 'bg-info',
                    'completada': 'bg-primary',
                    'cancelada': 'bg-danger'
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

            getActionButtons(cita) {
                if (cita.estado === 'pendiente') {
                    return `
                        <button class="btn btn-sm btn-success mb-1" onclick="barberoDashboard.cambiarEstado(${cita.id}, 'confirmada')">
                            <i class="fas fa-check"></i> Confirmar
                        </button>
                        <button class="btn btn-sm btn-danger mb-1" onclick="barberoDashboard.cambiarEstado(${cita.id}, 'cancelada')">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                    `;
                } else if (cita.estado === 'confirmada') {
                    return `
                        <button class="btn btn-sm btn-info mb-1" onclick="barberoDashboard.cambiarEstado(${cita.id}, 'en_progreso')">
                            <i class="fas fa-play"></i> Iniciar
                        </button>
                        <button class="btn btn-sm btn-danger mb-1" onclick="barberoDashboard.cambiarEstado(${cita.id}, 'cancelada')">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                    `;
                } else if (cita.estado === 'en_progreso') {
                    return `
                        <button class="btn btn-sm btn-primary mb-1" onclick="barberoDashboard.cambiarEstado(${cita.id}, 'completada')">
                            <i class="fas fa-check-double"></i> Completar
                        </button>
                    `;
                } else if (cita.estado === 'completada') {
                    return '<span class="text-success"><i class="fas fa-check-circle"></i> Finalizada</span>';
                } else {
                    return '<span class="text-muted"><i class="fas fa-ban"></i> Cancelada</span>';
                }
            }

            async cambiarEstado(reservaId, nuevoEstado) {
                if (!confirm(`¿Estás seguro de que quieres cambiar el estado a "${this.getStatusText(nuevoEstado)}"?`)) {
                    return;
                }

                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ estado: nuevoEstado })
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.showSuccess('Estado actualizado correctamente');
                        this.loadTodaysAppointments();
                    } else {
                        this.showError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.showError('Error de conexión');
                }
            }

            showSuccess(message) {
                this.showMessage(message, 'success');
            }

            showError(message) {
                this.showMessage(message, 'danger');
            }

            showMessage(message, type) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
                alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                const mainContent = document.querySelector('.col-md-9.col-lg-10');
                mainContent.insertBefore(alertDiv, mainContent.firstChild);

                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv);
                    }
                }, 5000);
            }
        }

        // Hacer global para los botones
        const barberoDashboard = new BarberoDashboard();
    </script>
</body>
</html>