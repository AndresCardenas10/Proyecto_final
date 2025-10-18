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
    <title>Gestión de Reservas - Barbería Moderna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { background: #343a40; min-height: 100vh; color: white; }
        .sidebar .nav-link { color: #adb5bd; padding: 10px 15px; margin: 5px 0; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #495057; }
        .reserva-card { border-left: 4px solid #3498db; margin-bottom: 15px; }
        .reserva-card.completed { border-left-color: #27ae60; }
        .reserva-card.cancelled { border-left-color: #e74c3c; }
        .reserva-card.in-progress { border-left-color: #f39c12; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h4 class="text-warning"><i class="fas fa-cut"></i> Admin Panel</h4>
                    <p class="text-muted small">Bienvenido, <?= $user['nombre'] ?></p>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a class="nav-link" href="gestion-usuarios.php"><i class="fas fa-users"></i> Usuarios</a>
                    <a class="nav-link" href="gestion-servicios.php"><i class="fas fa-scissors"></i> Servicios</a>
                    <a class="nav-link active" href="gestion-reservas.php"><i class="fas fa-calendar-check"></i> Reservas</a>
                    <a class="nav-link" href="gestion-testimonios.php"><i class="fas fa-star"></i> Testimonios</a>
                    <hr>
                    <a class="nav-link" href="../index.php"><i class="fas fa-home"></i> Sitio Web</a>
                    <a class="nav-link text-danger" href="../pages/logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Gestión de Reservas</h2>
                    <div class="btn-group">
                        <button class="btn btn-outline-primary" onclick="reservasManager.exportarReservas()">
                            <i class="fas fa-download"></i> Exportar
                        </button>
                        <button class="btn btn-outline-success" onclick="reservasManager.cargarReservas()">
                            <i class="fas fa-sync-alt"></i> Actualizar
                        </button>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Filtrar por Estado</label>
                                <select class="form-select" id="filtro-estado">
                                    <option value="">Todos los estados</option>
                                    <option value="pendiente">Pendientes</option>
                                    <option value="confirmada">Confirmadas</option>
                                    <option value="en_progreso">En Progreso</option>
                                    <option value="completada">Completadas</option>
                                    <option value="cancelada">Canceladas</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Filtrar por Fecha</label>
                                <input type="date" class="form-control" id="filtro-fecha">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Filtrar por Barbero</label>
                                <select class="form-select" id="filtro-barbero">
                                    <option value="">Todos los barberos</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button class="btn btn-primary w-100" onclick="reservasManager.aplicarFiltros()">
                                    <i class="fas fa-filter"></i> Aplicar Filtros
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-2">
                        <div class="card text-center bg-primary text-white">
                            <div class="card-body py-3">
                                <h5 id="total-reservas">0</h5>
                                <small>Total</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center bg-warning text-dark">
                            <div class="card-body py-3">
                                <h5 id="pendientes">0</h5>
                                <small>Pendientes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center bg-success text-white">
                            <div class="card-body py-3">
                                <h5 id="confirmadas">0</h5>
                                <small>Confirmadas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center bg-info text-white">
                            <div class="card-body py-3">
                                <h5 id="en-progreso">0</h5>
                                <small>En Progreso</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center bg-secondary text-white">
                            <div class="card-body py-3">
                                <h5 id="completadas">0</h5>
                                <small>Completadas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card text-center bg-danger text-white">
                            <div class="card-body py-3">
                                <h5 id="canceladas">0</h5>
                                <small>Canceladas</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Reservas -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Todas las Reservas</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Cliente</th>
                                        <th>Barbero</th>
                                        <th>Servicio</th>
                                        <th>Precio</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-reservas">
                                    <tr>
                                        <td colspan="8" class="text-center">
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
        </div>
    </div>

    <!-- Modal Detalles Reserva -->
    <div class="modal fade" id="detallesReservaModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles de la Reserva</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalles-reserva-content">
                    <!-- Contenido dinámico -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class ReservasManager {
            constructor() {
                this.apiBase = '../api.php';
                this.reservas = [];
                this.init();
            }

            async init() {
                await this.cargarBarberos();
                await this.cargarReservas();
            }

            async cargarReservas() {
                try {
                    const response = await fetch(`${this.apiBase}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.reservas = result.data;
                        this.mostrarReservas(this.reservas);
                        this.actualizarEstadisticas(this.reservas);
                    } else {
                        this.mostrarError('Error cargando reservas: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar reservas');
                }
            }

            async cargarBarberos() {
                try {
                    const response = await fetch(`${this.apiBase}/barberos`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const select = document.getElementById('filtro-barbero');
                        select.innerHTML = '<option value="">Todos los barberos</option>' +
                            result.data.map(barbero => 
                                `<option value="${barbero.id}">${barbero.nombre}</option>`
                            ).join('');
                    }
                } catch (error) {
                    console.error('Error cargando barberos:', error);
                }
            }

            aplicarFiltros() {
                let reservasFiltradas = this.reservas;
                
                const estado = document.getElementById('filtro-estado').value;
                const fecha = document.getElementById('filtro-fecha').value;
                const barberoId = document.getElementById('filtro-barbero').value;

                if (estado) {
                    reservasFiltradas = reservasFiltradas.filter(r => r.estado === estado);
                }

                if (fecha) {
                    reservasFiltradas = reservasFiltradas.filter(r => r.fecha === fecha);
                }

                if (barberoId) {
                    reservasFiltradas = reservasFiltradas.filter(r => r.barbero_id == barberoId);
                }

                this.mostrarReservas(reservasFiltradas);
            }

            mostrarReservas(reservas) {
                const container = document.getElementById('tabla-reservas');
                
                if (!reservas || reservas.length === 0) {
                    container.innerHTML = '<tr><td colspan="8" class="text-center">No se encontraron reservas</td></tr>';
                    return;
                }

                // Ordenar por fecha y hora (más recientes primero)
                reservas.sort((a, b) => new Date(b.fecha + ' ' + b.hora) - new Date(a.fecha + ' ' + a.hora));

                container.innerHTML = reservas.map(reserva => `
                    <tr>
                        <td>${this.formatearFecha(reserva.fecha)}</td>
                        <td>${reserva.hora}</td>
                        <td>${reserva.cliente_nombre || 'N/A'}</td>
                        <td>${reserva.barbero_nombre || 'N/A'}</td>
                        <td>${reserva.servicio_nombre || 'N/A'}</td>
                        <td>$${reserva.servicio_precio || '0'}</td>
                        <td>
                            <span class="badge ${this.getStatusBadge(reserva.estado)}">
                                ${this.getStatusText(reserva.estado)}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" onclick="reservasManager.verDetalles(${reserva.id})">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-warning" onclick="reservasManager.cambiarEstado(${reserva.id}, '${this.getNextEstado(reserva.estado)}')">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }

            actualizarEstadisticas(reservas) {
                document.getElementById('total-reservas').textContent = reservas.length;
                document.getElementById('pendientes').textContent = reservas.filter(r => r.estado === 'pendiente').length;
                document.getElementById('confirmadas').textContent = reservas.filter(r => r.estado === 'confirmada').length;
                document.getElementById('en-progreso').textContent = reservas.filter(r => r.estado === 'en_progreso').length;
                document.getElementById('completadas').textContent = reservas.filter(r => r.estado === 'completada').length;
                document.getElementById('canceladas').textContent = reservas.filter(r => r.estado === 'cancelada').length;
            }

            getNextEstado(estadoActual) {
                const estados = {
                    'pendiente': 'confirmada',
                    'confirmada': 'en_progreso',
                    'en_progreso': 'completada',
                    'completada': 'completada',
                    'cancelada': 'cancelada'
                };
                return estados[estadoActual] || 'pendiente';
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

            async verDetalles(reservaId) {
                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.mostrarDetallesReserva(result.data);
                    } else {
                        this.mostrarError('Error cargando detalles: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            mostrarDetallesReserva(reserva) {
                const modalContent = document.getElementById('detalles-reserva-content');
                modalContent.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Información del Cliente</h6>
                            <p><strong>Nombre:</strong> ${reserva.cliente_nombre || 'N/A'}</p>
                            <p><strong>Teléfono:</strong> ${reserva.cliente_telefono || 'N/A'}</p>
                            <p><strong>Email:</strong> ${reserva.cliente_email || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Detalles del Servicio</h6>
                            <p><strong>Barbero:</strong> ${reserva.barbero_nombre || 'N/A'}</p>
                            <p><strong>Servicio:</strong> ${reserva.servicio_nombre}</p>
                            <p><strong>Precio:</strong> $${reserva.servicio_precio}</p>
                            <p><strong>Duración:</strong> ${reserva.servicio_duracion} min</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6>Información de la Cita</h6>
                            <p><strong>Fecha:</strong> ${this.formatearFecha(reserva.fecha)}</p>
                            <p><strong>Hora:</strong> ${reserva.hora}</p>
                            <p><strong>Estado:</strong> <span class="badge ${this.getStatusBadge(reserva.estado)}">${this.getStatusText(reserva.estado)}</span></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Acciones</h6>
                            <div class="btn-group-vertical w-100">
                                ${reserva.estado !== 'completada' && reserva.estado !== 'cancelada' ? `
                                    <button class="btn btn-outline-success mb-2" onclick="reservasManager.cambiarEstado(${reserva.id}, '${this.getNextEstado(reserva.estado)}')">
                                        <i class="fas fa-arrow-right"></i> Avanzar Estado
                                    </button>
                                    <button class="btn btn-outline-danger" onclick="reservasManager.cambiarEstado(${reserva.id}, 'cancelada')">
                                        <i class="fas fa-times"></i> Cancelar Reserva
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                    ${reserva.notas ? `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Notas Adicionales</h6>
                                <div class="alert alert-light">
                                    ${reserva.notas}
                                </div>
                            </div>
                        </div>
                    ` : ''}
                `;

                const modal = new bootstrap.Modal(document.getElementById('detallesReservaModal'));
                modal.show();
            }

            async cambiarEstado(reservaId, nuevoEstado) {
                if (!confirm(`¿Estás seguro de cambiar el estado a "${this.getStatusText(nuevoEstado)}"?`)) {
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
                        this.cargarReservas();
                        const modal = bootstrap.Modal.getInstance(document.getElementById('detallesReservaModal'));
                        if (modal) modal.hide();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            exportarReservas() {
                const csv = this.generarCSV(this.reservas);
                const blob = new Blob([csv], { type: 'text/csv' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `reservas-${new Date().toISOString().split('T')[0]}.csv`;
                a.click();
                window.URL.revokeObjectURL(url);
            }

            generarCSV(reservas) {
                const headers = ['Fecha', 'Hora', 'Cliente', 'Barbero', 'Servicio', 'Precio', 'Estado', 'Teléfono Cliente'];
                let csv = headers.join(',') + '\n';
                
                reservas.forEach(reserva => {
                    const row = [
                        reserva.fecha,
                        reserva.hora,
                        `"${reserva.cliente_nombre || ''}"`,
                        `"${reserva.barbero_nombre || ''}"`,
                        `"${reserva.servicio_nombre || ''}"`,
                        reserva.servicio_precio || '0',
                        this.getStatusText(reserva.estado),
                        `"${reserva.cliente_telefono || ''}"`
                    ];
                    csv += row.join(',') + '\n';
                });
                
                return csv;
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

        // Inicializar manager
        const reservasManager = new ReservasManager();
    </script>
</body>
</html>