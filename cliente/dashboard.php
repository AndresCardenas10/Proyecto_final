<?php
require_once '../includes/auth.php';
requireAuth();
$user = getCurrentUser();

// Solo clientes pueden acceder
if ($user['rol'] !== 'cliente') {
    header('Location: ../index.php');
    exit;
}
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
        .dashboard-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .reserva-card {
            border-left: 4px solid #3498db;
            margin-bottom: 15px;
        }
        .reserva-card.completada {
            border-left-color: #27ae60;
        }
        .reserva-card.cancelada {
            border-left-color: #e74c3c;
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #d4af37;
        }
        .historial-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .badge-estado {
            font-size: 0.75em;
            padding: 0.35em 0.65em;
        }
        .rating-stars {
            color: #ffc107;
        }
        .nav-tabs .nav-link.active {
            background-color: #d4af37;
            color: white;
            border-color: #d4af37;
        }
        .servicio-item {
            border-left: 4px solid #d4af37;
            padding-left: 15px;
            margin-bottom: 15px;
        }
        .testimonio-card {
            border-left: 4px solid #ffc107;
            background: #fffdf0;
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
                <a class="nav-link" href="../index.php">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <a class="nav-link text-danger" href="../pages/logout.php">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <!-- Sidebar -->
                <div class="dashboard-card p-3">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-3x text-warning"></i>
                        <h5 class="mt-2"><?= $user['nombre'] ?></h5>
                        <small class="text-muted"><?= $user['email'] ?></small>
                    </div>
                    <hr>
                    <div class="nav flex-column">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Mi Dashboard
                        </a>
                        <a class="nav-link" href="perfil.php">
                            <i class="fas fa-user"></i> Mi Perfil
                        </a>
                    </div>
                </div>
                
                <!-- Estadísticas rápidas -->
                <div class="dashboard-card p-3 text-center">
                    <h6>Mi Actividad</h6>
                    <div class="stats-number" id="total-reservas">0</div>
                    <small>Reservas Totales</small>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <div class="text-success" id="completadas">0</div>
                            <small>Completadas</small>
                        </div>
                        <div class="col-6">
                            <div class="text-warning" id="pendientes">0</div>
                            <small>Pendientes</small>
                        </div>
                    </div>
                </div>

                <!-- Sección de Testimonios -->
                <div class="dashboard-card p-3">
                    <div class="card-header bg-warning text-white p-2 mb-2">
                        <h6 class="mb-0"><i class="fas fa-star"></i> Mis Testimonios</h6>
                    </div>
                    <p class="small text-muted">Comparte tu experiencia y ayuda a otros clientes.</p>
                    <div id="estado-testimonios" class="mb-3">
                        <div class="text-center">
                            <div class="spinner-border spinner-border-sm text-warning"></div>
                            <small>Cargando...</small>
                        </div>
                    </div>
                    <a href="testimonios.php" class="btn btn-warning w-100 btn-sm">
                        <i class="fas fa-edit"></i> Gestionar Testimonios
                    </a>
                </div>

                <!-- Estadísticas de Historial -->
                <div class="dashboard-card p-3 text-center" id="stats-historial">
                    <h6>Resumen Historial</h6>
                    <div class="stats-number text-primary" id="total-gastado">$0</div>
                    <small>Total Gastado</small>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <div class="text-info" id="servicios-mes">0</div>
                            <small>Este Mes</small>
                        </div>
                        <div class="col-6">
                            <div class="text-warning" id="promedio-calificacion">0.0</div>
                            <small>Calificación</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <!-- Pestañas de Navegación -->
                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <a class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" href="#dashboard">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="historial-tab" data-bs-toggle="tab" href="#historial">
                            <i class="fas fa-history"></i> Mi Historial Completo
                        </a>
                    </li>
                </ul>

                <!-- Contenido de Pestañas -->
                <div class="tab-content">
                    <!-- Pestaña: Dashboard -->
                    <div class="tab-pane fade show active" id="dashboard">
                        <div class="dashboard-card p-4">
                            <h3>Bienvenido, <?= $user['nombre'] ?></h3>
                            <p class="text-muted">Gestiona tus reservas y consulta tu historial desde aquí</p>
                            
                            <!-- Próximas reservas -->
                            <div class="mt-4">
                                <h5>Próximas Reservas</h5>
                                <div id="proximas-reservas">
                                    <div class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Acciones rápidas -->
                            <div class="row mt-4">
                                <div class="col-md-4">
                                    <a href="../index.php#reservas" class="btn btn-warning w-100">
                                        <i class="fas fa-calendar-plus"></i> Nueva Reserva
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="#historial" class="btn btn-outline-primary w-100" onclick="mostrarHistorialTab()">
                                        <i class="fas fa-history"></i> Ver Mi Historial
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="testimonios.php" class="btn btn-outline-warning w-100">
                                        <i class="fas fa-star"></i> Dejar Testimonio
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Historial reciente -->
                        <div class="dashboard-card p-4 mt-4">
                            <h5>Historial Reciente</h5>
                            <div id="historial-reciente">
                                <!-- Cargado por JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña: Historial Completo -->
                    <div class="tab-pane fade" id="historial">
                        <div class="dashboard-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h3 class="mb-1">
                                        <i class="fas fa-history text-warning"></i> 
                                        Mi Historial de Servicios
                                    </h3>
                                    <p class="text-muted mb-0">
                                        Consulta todos los servicios que has recibido
                                    </p>
                                </div>
                            </div>

                            <!-- Filtros -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <select class="form-select" id="filtro-estado">
                                        <option value="">Todos los estados</option>
                                        <option value="completada">Completados</option>
                                        <option value="pendiente">Pendientes</option>
                                        <option value="confirmada">Confirmados</option>
                                        <option value="cancelada">Cancelados</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="filtro-mes">
                                        <option value="">Todos los meses</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-warning w-100" onclick="clienteDashboard.aplicarFiltrosHistorial()">
                                        <i class="fas fa-filter"></i> Aplicar Filtros
                                    </button>
                                </div>
                            </div>

                            <!-- Tabla de Historial -->
                            <div class="historial-table">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Servicio</th>
                                                <th>Barbero</th>
                                                <th>Precio</th>
                                                <th>Estado</th>
                                                <th>Calificación</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="historial-completo-body">
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    <div class="spinner-border text-warning" role="status">
                                                        <span class="visually-hidden">Cargando historial...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Información de paginación -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted" id="info-paginacion">
                                    Mostrando 0 de 0 servicios
                                </div>
                            </div>
                        </div>

                        <!-- Servicios Más Solicitados -->
                        <div class="dashboard-card p-4 mt-4">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-bar text-warning"></i> 
                                Mis Servicios Más Solicitados
                            </h5>
                            <div id="servicios-populares">
                                <!-- Cargado dinámicamente -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Detalles -->
    <div class="modal fade" id="detalleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles del Servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalle-content">
                    <!-- Contenido cargado dinámicamente -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para mostrar pestaña de historial
        function mostrarHistorialTab() {
            const historialTab = new bootstrap.Tab(document.getElementById('historial-tab'));
            historialTab.show();
            // Cargar historial completo cuando se active la pestaña
            document.getElementById('historial-tab').addEventListener('shown.bs.tab', function() {
                clienteDashboard.cargarHistorialCompleto();
            });
        }

        class ClienteDashboard {
            constructor() {
                this.apiBase = '../api.php';
                this.clienteId = <?= $user['id'] ?>;
                this.filtrosHistorial = {};
                this.cargarDatosDashboard();
                this.inicializarFiltros();
                
                // Cargar historial cuando se muestre la pestaña
                document.getElementById('historial-tab').addEventListener('shown.bs.tab', () => {
                    this.cargarHistorialCompleto();
                });
            }
            
            async cargarDatosDashboard() {
                await this.cargarProximasReservas();
                await this.cargarEstadisticas();
                await this.cargarHistorialReciente();
                await this.cargarEstadoTestimonios();
            }
            
            async cargarProximasReservas() {
                try {
                    const response = await fetch(`${this.apiBase}/clientes/${this.clienteId}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const reservas = result.data;
                        const proximas = reservas
                            .filter(r => r.estado === 'pendiente' || r.estado === 'confirmada')
                            .slice(0, 3);
                        
                        this.mostrarProximasReservas(proximas);
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }
            
            mostrarProximasReservas(reservas) {
                const container = document.getElementById('proximas-reservas');
                
                if (reservas.length === 0) {
                    container.innerHTML = `
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times fa-2x mb-3"></i>
                            <p>No tienes reservas próximas</p>
                            <a href="../index.php#reservas" class="btn btn-sm btn-warning">Hacer una reserva</a>
                        </div>
                    `;
                    return;
                }
                
                container.innerHTML = reservas.map(reserva => `
                    <div class="card reserva-card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>${reserva.fecha}</strong>
                                    <br>
                                    <span class="text-primary">${reserva.hora}</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>${reserva.servicio_nombre}</strong>
                                    <br>
                                    <small>Con ${reserva.barbero_nombre}</small>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge ${this.getStatusBadge(reserva.estado)}">
                                        ${this.getStatusText(reserva.estado)}
                                    </span>
                                </div>
                                <div class="col-md-2 text-end">
                                    <button class="btn btn-sm btn-outline-danger" 
                                            onclick="clienteDashboard.cancelarReserva(${reserva.id})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
            
            async cargarEstadisticas() {
                try {
                    const response = await fetch(`${this.apiBase}/clientes/${this.clienteId}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const reservas = result.data;
                        const total = reservas.length;
                        const completadas = reservas.filter(r => r.estado === 'completada').length;
                        const pendientes = reservas.filter(r => 
                            r.estado === 'pendiente' || r.estado === 'confirmada'
                        ).length;
                        
                        document.getElementById('total-reservas').textContent = total;
                        document.getElementById('completadas').textContent = completadas;
                        document.getElementById('pendientes').textContent = pendientes;

                        // Estadísticas para el historial
                        this.actualizarEstadisticasHistorial(reservas);
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }

            actualizarEstadisticasHistorial(reservas) {
                const serviciosCompletados = reservas.filter(r => r.estado === 'completada');
                const totalGastado = serviciosCompletados.reduce((sum, r) => sum + parseFloat(r.servicio_precio), 0);
                
                const calificaciones = serviciosCompletados.filter(r => r.calificacion).map(r => r.calificacion);
                const promedioCalificacion = calificaciones.length > 0 ? 
                    (calificaciones.reduce((a, b) => a + b, 0) / calificaciones.length).toFixed(1) : '0.0';

                // Servicios este mes
                const mesActual = new Date().getMonth();
                const añoActual = new Date().getFullYear();
                const serviciosEsteMes = serviciosCompletados.filter(r => {
                    const fecha = new Date(r.fecha);
                    return fecha.getMonth() === mesActual && fecha.getFullYear() === añoActual;
                }).length;

                document.getElementById('total-gastado').textContent = `$${totalGastado.toFixed(2)}`;
                document.getElementById('promedio-calificacion').textContent = promedioCalificacion;
                document.getElementById('servicios-mes').textContent = serviciosEsteMes;
            }

            async cargarEstadoTestimonios() {
                try {
                    const response = await fetch(`${this.apiBase}/clientes/${this.clienteId}/testimonios`);
                    const result = await response.json();
                    
                    const container = document.getElementById('estado-testimonios');
                    
                    if (result.success && result.data.length > 0) {
                        const testimonios = result.data;
                        const aprobados = testimonios.filter(t => t.estado === 'aprobado').length;
                        const pendientes = testimonios.filter(t => t.estado === 'pendiente').length;
                        
                        container.innerHTML = `
                            <div class="text-center">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-success fw-bold">${aprobados}</div>
                                        <small>Aprobados</small>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-warning fw-bold">${pendientes}</div>
                                        <small>Pendientes</small>
                                    </div>
                                </div>
                                ${testimonios.slice(0, 2).map(testimonio => `
                                    <div class="testimonio-card p-2 mt-2 small">
                                        <div class="d-flex justify-content-between">
                                            <strong class="text-truncate">${testimonio.titulo}</strong>
                                            <span class="badge ${testimonio.estado === 'aprobado' ? 'bg-success' : 'bg-warning'}">
                                                ${testimonio.estado}
                                            </span>
                                        </div>
                                        <div class="rating-stars small">
                                            ${'★'.repeat(testimonio.calificacion)}
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        `;
                    } else {
                        container.innerHTML = `
                            <div class="text-center text-muted">
                                <i class="fas fa-comment-slash fa-2x mb-2"></i>
                                <p class="small">Aún no has dejado testimonios</p>
                            </div>
                        `;
                    }
                } catch (error) {
                    console.error('Error cargando testimonios:', error);
                    const container = document.getElementById('estado-testimonios');
                    container.innerHTML = `
                        <div class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p class="small">Error cargando testimonios</p>
                        </div>
                    `;
                }
            }
            
            async cargarHistorialReciente() {
                try {
                    const response = await fetch(`${this.apiBase}/clientes/${this.clienteId}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const historial = result.data
                            .filter(r => r.estado === 'completada')
                            .slice(0, 5);
                        
                        this.mostrarHistorialReciente(historial);
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }
            
            mostrarHistorialReciente(reservas) {
                const container = document.getElementById('historial-reciente');
                
                if (reservas.length === 0) {
                    container.innerHTML = '<p class="text-muted">No hay historial reciente</p>';
                    return;
                }
                
                container.innerHTML = reservas.map(reserva => `
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <strong>${reserva.servicio_nombre}</strong>
                            <br>
                            <small class="text-muted">${reserva.fecha} - ${reserva.barbero_nombre}</small>
                        </div>
                        <div class="text-end">
                            <strong>$${reserva.servicio_precio}</strong>
                            <br>
                            ${reserva.calificacion ? 
                                `<small class="rating-stars">${'★'.repeat(reserva.calificacion)}</small>` : 
                                `<button class="btn btn-sm btn-outline-warning" 
                                         onclick="clienteDashboard.calificarReserva(${reserva.id})">
                                    Calificar
                                </button>`
                            }
                        </div>
                    </div>
                `).join('');
            }

            // HISTORIAL COMPLETO
            inicializarFiltros() {
                const selectMes = document.getElementById('filtro-mes');
                const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                              'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                
                const añoActual = new Date().getFullYear();
                for (let i = 0; i < 12; i++) {
                    const option = document.createElement('option');
                    option.value = `${añoActual}-${String(i + 1).padStart(2, '0')}`;
                    option.textContent = `${meses[i]} ${añoActual}`;
                    selectMes.appendChild(option);
                }
            }

            aplicarFiltrosHistorial() {
                this.filtrosHistorial = {
                    estado: document.getElementById('filtro-estado').value,
                    mes: document.getElementById('filtro-mes').value
                };
                this.cargarHistorialCompleto();
            }

            async cargarHistorialCompleto() {
                try {
                    const response = await fetch(`${this.apiBase}/clientes/${this.clienteId}/reservas`);
                    const result = await response.json();

                    if (result.success) {
                        this.mostrarHistorialCompleto(result.data);
                        this.mostrarServiciosPopulares(result.data);
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }

            mostrarHistorialCompleto(reservas) {
                const tbody = document.getElementById('historial-completo-body');
                
                // Aplicar filtros
                let reservasFiltradas = reservas;
                if (this.filtrosHistorial.estado) {
                    reservasFiltradas = reservasFiltradas.filter(r => r.estado === this.filtrosHistorial.estado);
                }
                if (this.filtrosHistorial.mes) {
                    reservasFiltradas = reservasFiltradas.filter(r => r.fecha.startsWith(this.filtrosHistorial.mes));
                }

                if (reservasFiltradas.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                <p>No se encontraron servicios con los filtros aplicados</p>
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = reservasFiltradas.map(reserva => `
                    <tr>
                        <td>${reserva.fecha}<br><small>${reserva.hora}</small></td>
                        <td>
                            <strong>${reserva.servicio_nombre}</strong>
                            ${reserva.notas ? `<br><small class="text-muted">${reserva.notas}</small>` : ''}
                        </td>
                        <td>${reserva.barbero_nombre}</td>
                        <td><strong>$${reserva.servicio_precio}</strong></td>
                        <td>
                            <span class="badge ${this.getStatusBadge(reserva.estado)} badge-estado">
                                ${this.getStatusText(reserva.estado)}
                            </span>
                        </td>
                        <td>
                            ${reserva.calificacion ? 
                                `<span class="rating-stars">${'★'.repeat(reserva.calificacion)}</span>` :
                                '<span class="text-muted">-</span>'
                            }
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" 
                                    onclick="clienteDashboard.verDetalle(${reserva.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${!reserva.calificacion && reserva.estado === 'completada' ? 
                                `<button class="btn btn-sm btn-outline-warning ms-1" 
                                         onclick="clienteDashboard.calificarReserva(${reserva.id})">
                                    <i class="fas fa-star"></i>
                                </button>` : ''
                            }
                        </td>
                    </tr>
                `).join('');

                document.getElementById('info-paginacion').textContent = 
                    `Mostrando ${reservasFiltradas.length} de ${reservas.length} servicios`;
            }

            mostrarServiciosPopulares(reservas) {
                const serviciosCount = {};
                reservas.forEach(r => {
                    serviciosCount[r.servicio_nombre] = (serviciosCount[r.servicio_nombre] || 0) + 1;
                });

                const serviciosPopulares = Object.entries(serviciosCount)
                    .sort(([,a], [,b]) => b - a)
                    .slice(0, 3);

                const container = document.getElementById('servicios-populares');
                
                if (serviciosPopulares.length === 0) {
                    container.innerHTML = '<p class="text-muted">No hay datos de servicios</p>';
                    return;
                }

                container.innerHTML = serviciosPopulares.map(([servicio, count]) => `
                    <div class="servicio-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">${servicio}</h6>
                                <small class="text-muted">${count} vez${count > 1 ? 'es' : ''}</small>
                            </div>
                            <div class="progress" style="width: 100px; height: 8px;">
                                <div class="progress-bar bg-warning" 
                                     style="width: ${(count / Math.max(...Object.values(serviciosCount))) * 100}%">
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            async verDetalle(reservaId) {
                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`);
                    const result = await response.json();

                    if (result.success) {
                        this.mostrarDetalle(result.data);
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }

            mostrarDetalle(reserva) {
                const modalContent = document.getElementById('detalle-content');
                modalContent.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Información del Servicio</h6>
                            <p><strong>Fecha:</strong> ${reserva.fecha}</p>
                            <p><strong>Hora:</strong> ${reserva.hora}</p>
                            <p><strong>Servicio:</strong> ${reserva.servicio_nombre}</p>
                            <p><strong>Precio:</strong> $${reserva.servicio_precio}</p>
                            <p><strong>Duración:</strong> ${reserva.servicio_duracion} min</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Información del Barbero</h6>
                            <p><strong>Barbero:</strong> ${reserva.barbero_nombre}</p>
                            <p><strong>Estado:</strong> 
                                <span class="badge ${this.getStatusBadge(reserva.estado)}">
                                    ${this.getStatusText(reserva.estado)}
                                </span>
                            </p>
                            ${reserva.calificacion ? `
                                <p><strong>Calificación:</strong> 
                                    <span class="rating-stars">${'★'.repeat(reserva.calificacion)}</span>
                                </p>
                            ` : ''}
                        </div>
                    </div>
                    ${reserva.notas ? `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Notas Adicionales</h6>
                                <p class="text-muted">${reserva.notas}</p>
                            </div>
                        </div>
                    ` : ''}
                `;

                const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
                modal.show();
            }
            
            async cancelarReserva(reservaId) {
                if (!confirm('¿Estás seguro de que quieres cancelar esta reserva?')) {
                    return;
                }
                
                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ estado: 'cancelada' })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        alert('Reserva cancelada exitosamente');
                        this.cargarDatosDashboard();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error de conexión');
                }
            }
            
            async calificarReserva(reservaId) {
                const calificacion = prompt('Califica este servicio (1-5 estrellas):');
                if (!calificacion || calificacion < 1 || calificacion > 5) {
                    alert('Por favor ingresa una calificación válida entre 1 y 5');
                    return;
                }

                const comentario = prompt('Comentario (opcional):');

                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}/calificar`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            calificacion: parseInt(calificacion),
                            comentario_calificacion: comentario || ''
                        })
                    });

                    const result = await response.json();

                    if (result.success) {
                        alert('¡Gracias por tu calificación!');
                        this.cargarDatosDashboard();
                        // Recargar también el historial completo si está visible
                        if (document.getElementById('historial-tab').classList.contains('active')) {
                            this.cargarHistorialCompleto();
                        }
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Error de conexión');
                }
            }
            
            getStatusBadge(status) {
                const badges = {
                    'pendiente': 'bg-warning',
                    'confirmada': 'bg-success',
                    'completada': 'bg-primary',
                    'cancelada': 'bg-danger'
                };
                return badges[status] || 'bg-secondary';
            }
            
            getStatusText(status) {
                const texts = {
                    'pendiente': 'Pendiente',
                    'confirmada': 'Confirmada',
                    'completada': 'Completada',
                    'cancelada': 'Cancelada'
                };
                return texts[status] || status;
            }
        }
        
        const clienteDashboard = new ClienteDashboard();
    </script>
</body>
</html>