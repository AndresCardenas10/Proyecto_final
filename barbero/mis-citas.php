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
    <title>Mis Citas - Barbería Moderna</title>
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
            margin-bottom: 15px;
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
        .filter-badge {
            cursor: pointer;
        }
        .calendar-day {
            border: 1px solid #dee2e6;
            padding: 10px;
            min-height: 120px;
        }
        .calendar-day.today {
            background-color: #e3f2fd;
        }
        .calendar-day.has-appointments {
            background-color: #fff3cd;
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
                        <span class="badge bg-warning">Barbero</span>
                    </p>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Mi Dashboard
                    </a>
                    <a class="nav-link" href="calendario.php">
                        <i class="fas fa-calendar-alt"></i> Mi Calendario
                    </a>
                    <a class="nav-link active" href="mis-citas.php">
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
                    <h2>Mis Citas</h2>
                    <div>
                        <span class="badge bg-info me-2">Barbero</span>
                        <span class="text-muted"><?= $user['email'] ?></span>
                    </div>
                </div>

                <!-- Filtros y Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Filtrar Citas</h5>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary filter-btn active" data-filter="all">
                                        Todas <span class="badge bg-primary" id="count-all">0</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning filter-btn" data-filter="pendiente">
                                        Pendientes <span class="badge bg-warning" id="count-pendiente">0</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-success filter-btn" data-filter="confirmada">
                                        Confirmadas <span class="badge bg-success" id="count-confirmada">0</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-info filter-btn" data-filter="en_progreso">
                                        En Progreso <span class="badge bg-info" id="count-en_progreso">0</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-primary filter-btn" data-filter="completada">
                                        Completadas <span class="badge bg-primary" id="count-completada">0</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Buscar por Fecha</h5>
                                <input type="date" class="form-control" id="fecha-busqueda">
                                <button class="btn btn-primary mt-2 w-100" onclick="barberoCitas.buscarPorFecha()">
                                    <i class="fas fa-search"></i> Buscar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Citas -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Todas Mis Citas</h5>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary" onclick="barberoCitas.exportarCitas()">
                                <i class="fas fa-download"></i> Exportar
                            </button>
                            <button class="btn btn-sm btn-outline-primary" onclick="barberoCitas.cargarCitas()">
                                <i class="fas fa-sync-alt"></i> Actualizar
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="citas-container">
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando citas...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resumen de Ingresos -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Resumen del Mes</h5>
                            </div>
                            <div class="card-body">
                                <div id="resumen-mensual">
                                    <div class="text-center">
                                        <div class="spinner-border spinner-border-sm" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Servicios Más Populares</h5>
                            </div>
                            <div class="card-body">
                                <div id="servicios-populares">
                                    <div class="text-center">
                                        <div class="spinner-border spinner-border-sm" role="status">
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

    <!-- Modal Detalles Cita -->
    <div class="modal fade" id="detallesCitaModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles de la Cita</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalles-cita-content">
                    <!-- Contenido dinámico -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class BarberoCitas {
            constructor() {
                this.apiBase = '../api.php';
                this.barberoId = <?= $user['id'] ?>;
                this.citas = [];
                this.filtroActual = 'all';
                this.init();
            }

            init() {
                this.cargarCitas();
                this.setupEventListeners();
            }

            setupEventListeners() {
                // Filtros
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                        e.target.classList.add('active');
                        this.filtroActual = e.target.dataset.filter;
                        this.filtrarCitas();
                    });
                });

                // Buscar por fecha al presionar Enter
                document.getElementById('fecha-busqueda').addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        this.buscarPorFecha();
                    }
                });
            }

            async cargarCitas() {
                try {
                    const response = await fetch(`${this.apiBase}/barberos/${this.barberoId}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.citas = result.data;
                        this.mostrarCitas();
                        this.actualizarContadores();
                        this.cargarResumenMensual();
                        this.cargarServiciosPopulares();
                    } else {
                        this.mostrarError('Error cargando citas: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar citas');
                }
            }

            mostrarCitas() {
                const container = document.getElementById('citas-container');
                const citasFiltradas = this.filtrarCitasPorEstado(this.citas);

                if (citasFiltradas.length === 0) {
                    container.innerHTML = `
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                            <p>No hay citas que coincidan con el filtro seleccionado.</p>
                        </div>
                    `;
                    return;
                }

                // Ordenar por fecha y hora (más recientes primero)
                citasFiltradas.sort((a, b) => {
                    const dateA = new Date(a.fecha + ' ' + a.hora);
                    const dateB = new Date(b.fecha + ' ' + b.hora);
                    return dateB - dateA;
                });

                container.innerHTML = citasFiltradas.map(cita => `
                    <div class="card appointment-card ${this.getCardClass(cita.estado)} mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <strong class="h5 text-primary">${cita.hora}</strong>
                                    <br>
                                    <small class="text-muted">${this.formatearFecha(cita.fecha)}</small>
                                </div>
                                <div class="col-md-3">
                                    <strong>${cita.cliente_nombre || 'Cliente'}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-phone"></i> ${cita.cliente_telefono || 'N/A'}
                                    </small>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-primary">
                                        <i class="fas fa-scissors"></i> ${cita.servicio_nombre}
                                    </small>
                                    <br>
                                    <small class="text-muted">$${cita.servicio_precio || '0'}</small>
                                    <br>
                                    <small class="text-muted">${cita.servicio_duracion || '0'} min</small>
                                </div>
                                <div class="col-md-2">
                                    <span class="badge ${this.getStatusBadge(cita.estado)}">
                                        ${this.getStatusText(cita.estado)}
                                    </span>
                                </div>
                                <div class="col-md-2 text-end">
                                    ${this.getActionButtons(cita)}
                                    <button class="btn btn-sm btn-outline-info mt-1" onclick="barberoCitas.verDetalles(${cita.id})">
                                        <i class="fas fa-eye"></i> Detalles
                                    </button>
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

            filtrarCitasPorEstado(citas) {
                if (this.filtroActual === 'all') {
                    return citas;
                }
                return citas.filter(cita => cita.estado === this.filtroActual);
            }

            filtrarCitas() {
                this.mostrarCitas();
            }

            buscarPorFecha() {
                const fecha = document.getElementById('fecha-busqueda').value;
                if (!fecha) {
                    this.mostrarCitas();
                    return;
                }

                const citasFiltradas = this.citas.filter(cita => cita.fecha === fecha);
                const container = document.getElementById('citas-container');

                if (citasFiltradas.length === 0) {
                    container.innerHTML = `
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                            <p>No hay citas programadas para el ${this.formatearFecha(fecha)}.</p>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = citasFiltradas.map(cita => `
                    <div class="card appointment-card ${this.getCardClass(cita.estado)} mb-3">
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
                                    <small class="text-primary">${cita.servicio_nombre}</small>
                                </div>
                                <div class="col-md-3">
                                    <span class="badge ${this.getStatusBadge(cita.estado)}">
                                        ${this.getStatusText(cita.estado)}
                                    </span>
                                    <br>
                                    <small class="text-muted">$${cita.servicio_precio}</small>
                                </div>
                                <div class="col-md-3 text-end">
                                    ${this.getActionButtons(cita)}
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            async cargarResumenMensual() {
                try {
                    const hoy = new Date();
                    const primerDiaMes = new Date(hoy.getFullYear(), hoy.getMonth(), 1).toISOString().split('T')[0];
                    const ultimoDiaMes = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 0).toISOString().split('T')[0];

                    const citasMes = this.citas.filter(cita => 
                        cita.fecha >= primerDiaMes && cita.fecha <= ultimoDiaMes && 
                        cita.estado === 'completada'
                    );

                    const totalIngresos = citasMes.reduce((sum, cita) => sum + parseFloat(cita.servicio_precio || 0), 0);
                    const totalCitas = citasMes.length;

                    document.getElementById('resumen-mensual').innerHTML = `
                        <div class="text-center">
                            <h3 class="text-success">$${totalIngresos.toFixed(2)}</h3>
                            <p class="text-muted">Ingresos del mes</p>
                            <hr>
                            <div class="row">
                                <div class="col-6">
                                    <strong>${totalCitas}</strong>
                                    <br>
                                    <small>Citas</small>
                                </div>
                                <div class="col-6">
                                    <strong>${this.citas.filter(c => c.estado === 'pendiente').length}</strong>
                                    <br>
                                    <small>Pendientes</small>
                                </div>
                            </div>
                        </div>
                    `;
                } catch (error) {
                    console.error('Error cargando resumen:', error);
                }
            }

            async cargarServiciosPopulares() {
                try {
                    const serviciosCount = {};
                    this.citas.forEach(cita => {
                        if (cita.servicio_nombre) {
                            serviciosCount[cita.servicio_nombre] = (serviciosCount[cita.servicio_nombre] || 0) + 1;
                        }
                    });

                    const serviciosOrdenados = Object.entries(serviciosCount)
                        .sort((a, b) => b[1] - a[1])
                        .slice(0, 5);

                    document.getElementById('servicios-populares').innerHTML = serviciosOrdenados.map(([servicio, count]) => `
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>${servicio}</span>
                            <span class="badge bg-primary">${count}</span>
                        </div>
                    `).join('') || '<p class="text-muted">No hay datos suficientes</p>';
                } catch (error) {
                    console.error('Error cargando servicios populares:', error);
                }
            }

            actualizarContadores() {
                const estados = ['pendiente', 'confirmada', 'en_progreso', 'completada'];
                estados.forEach(estado => {
                    const count = this.citas.filter(cita => cita.estado === estado).length;
                    document.getElementById(`count-${estado}`).textContent = count;
                });
                document.getElementById('count-all').textContent = this.citas.length;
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
                        <button class="btn btn-sm btn-success mb-1" onclick="barberoCitas.cambiarEstado(${cita.id}, 'confirmada')">
                            <i class="fas fa-check"></i> Confirmar
                        </button>
                    `;
                } else if (cita.estado === 'confirmada') {
                    return `
                        <button class="btn btn-sm btn-info mb-1" onclick="barberoCitas.cambiarEstado(${cita.id}, 'en_progreso')">
                            <i class="fas fa-play"></i> Iniciar
                        </button>
                    `;
                } else if (cita.estado === 'en_progreso') {
                    return `
                        <button class="btn btn-sm btn-primary mb-1" onclick="barberoCitas.cambiarEstado(${cita.id}, 'completada')">
                            <i class="fas fa-check-double"></i> Completar
                        </button>
                    `;
                }
                return '';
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
                        this.mostrarSuccess('Estado actualizado correctamente');
                        this.cargarCitas();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            async verDetalles(reservaId) {
                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const cita = result.data;
                        this.mostrarDetallesCita(cita);
                    } else {
                        this.mostrarError('Error cargando detalles: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            mostrarDetallesCita(cita) {
                const modalContent = document.getElementById('detalles-cita-content');
                modalContent.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Información del Cliente</h6>
                            <p><strong>Nombre:</strong> ${cita.cliente_nombre || 'N/A'}</p>
                            <p><strong>Teléfono:</strong> ${cita.cliente_telefono || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Detalles de la Cita</h6>
                            <p><strong>Servicio:</strong> ${cita.servicio_nombre}</p>
                            <p><strong>Precio:</strong> $${cita.servicio_precio}</p>
                            <p><strong>Duración:</strong> ${cita.servicio_duracion} min</p>
                            <p><strong>Fecha:</strong> ${this.formatearFecha(cita.fecha)}</p>
                            <p><strong>Hora:</strong> ${cita.hora}</p>
                            <p><strong>Estado:</strong> <span class="badge ${this.getStatusBadge(cita.estado)}">${this.getStatusText(cita.estado)}</span></p>
                        </div>
                    </div>
                    ${cita.notas ? `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Notas Adicionales</h6>
                                <div class="alert alert-light">
                                    ${cita.notas}
                                </div>
                            </div>
                        </div>
                    ` : ''}
                    <div class="row mt-3">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            ${cita.estado !== 'completada' && cita.estado !== 'cancelada' ? `
                                <button type="button" class="btn btn-warning" onclick="barberoCitas.cambiarEstado(${cita.id}, 'cancelada')">
                                    <i class="fas fa-times"></i> Cancelar Cita
                                </button>
                            ` : ''}
                        </div>
                    </div>
                `;

                const modal = new bootstrap.Modal(document.getElementById('detallesCitaModal'));
                modal.show();
            }

            exportarCitas() {
                const citasExportar = this.citas.map(cita => ({
                    Fecha: cita.fecha,
                    Hora: cita.hora,
                    Cliente: cita.cliente_nombre,
                    Servicio: cita.servicio_nombre,
                    Precio: cita.servicio_precio,
                    Estado: this.getStatusText(cita.estado),
                    Teléfono: cita.cliente_telefono
                }));

                let csv = 'Fecha,Hora,Cliente,Servicio,Precio,Estado,Teléfono\n';
                citasExportar.forEach(cita => {
                    csv += `"${cita.Fecha}","${cita.Hora}","${cita.Cliente}","${cita.Servicio}","${cita.Precio}","${cita.Estado}","${cita.Teléfono}"\n`;
                });

                const blob = new Blob([csv], { type: 'text/csv' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `citas-barbero-${new Date().toISOString().split('T')[0]}.csv`;
                a.click();
                window.URL.revokeObjectURL(url);
            }

            formatearFecha(fechaString) {
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return new Date(fechaString).toLocaleDateString('es-ES', options);
            }

            mostrarSuccess(message) {
                this.mostrarMensaje(message, 'success');
            }

            mostrarError(message) {
                this.mostrarMensaje(message, 'danger');
            }

            mostrarMensaje(message, type) {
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

        // Inicializar cuando el DOM esté listo
        const barberoCitas = new BarberoCitas();
    </script>
</body>
</html>