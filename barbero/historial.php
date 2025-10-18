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
    <title>Mi Historial - Barbería Moderna</title>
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
        .history-card {
            border-left: 4px solid #3498db;
            margin-bottom: 15px;
            transition: transform 0.2s;
        }
        .history-card.completed {
            border-left-color: #27ae60;
        }
        .history-card.cancelled {
            border-left-color: #e74c3c;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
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
                    <a class="nav-link" href="mis-citas.php">
                        <i class="fas fa-list"></i> Mis Citas
                    </a>
                    <a class="nav-link active" href="historial.php">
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
                    <h2>Mi Historial</h2>
                    <div>
                        <span class="badge bg-info me-2">Barbero</span>
                        <span class="text-muted"><?= $user['email'] ?></span>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stats-card">
                            <div class="card-body text-center">
                                <h3 id="total-completadas">0</h3>
                                <p>Citas Completadas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h3 id="ingresos-totales">$0</h3>
                                <p>Ingresos Totales</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body text-center">
                                <h3 id="promedio-calificacion">0.0</h3>
                                <p>Calificación Promedio</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h3 id="clientes-unicos">0</h3>
                                <p>Clientes Únicos</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Filtrar Historial</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Fecha Desde</label>
                                <input type="date" class="form-control" id="fecha-desde">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Fecha Hasta</label>
                                <input type="date" class="form-control" id="fecha-hasta">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Servicio</label>
                                <select class="form-select" id="filtro-servicio">
                                    <option value="">Todos los servicios</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button class="btn btn-primary w-100" onclick="historialBarbero.aplicarFiltros()">
                                    <i class="fas fa-filter"></i> Aplicar Filtros
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Historial -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Historial de Citas</h5>
                        <button class="btn btn-sm btn-outline-primary" onclick="historialBarbero.exportarHistorial()">
                            <i class="fas fa-download"></i> Exportar
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="historial-container">
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando historial...</span>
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
        class HistorialBarbero {
            constructor() {
                this.apiBase = '../api.php';
                this.barberoId = <?= $user['id'] ?>;
                this.citas = [];
                this.filtros = {};
                this.init();
            }

            init() {
                this.cargarHistorial();
                this.cargarServicios();
            }

            async cargarHistorial() {
                try {
                    const response = await fetch(`${this.apiBase}/barberos/${this.barberoId}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.citas = result.data;
                        this.mostrarHistorial();
                        this.actualizarEstadisticas();
                    } else {
                        this.mostrarError('Error cargando historial: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar historial');
                }
            }

            async cargarServicios() {
                try {
                    const response = await fetch(`${this.apiBase}/servicios-activos`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const select = document.getElementById('filtro-servicio');
                        select.innerHTML = '<option value="">Todos los servicios</option>' +
                            result.data.map(servicio => 
                                `<option value="${servicio.id}">${servicio.nombre}</option>`
                            ).join('');
                    }
                } catch (error) {
                    console.error('Error cargando servicios:', error);
                }
            }

            aplicarFiltros() {
                this.filtros = {
                    fechaDesde: document.getElementById('fecha-desde').value,
                    fechaHasta: document.getElementById('fecha-hasta').value,
                    servicioId: document.getElementById('filtro-servicio').value
                };
                this.mostrarHistorial();
                this.actualizarEstadisticas();
            }

            mostrarHistorial() {
                const container = document.getElementById('historial-container');
                let citasFiltradas = this.citas;

                // Aplicar filtros
                if (this.filtros.fechaDesde) {
                    citasFiltradas = citasFiltradas.filter(cita => cita.fecha >= this.filtros.fechaDesde);
                }
                if (this.filtros.fechaHasta) {
                    citasFiltradas = citasFiltradas.filter(cita => cita.fecha <= this.filtros.fechaHasta);
                }
                if (this.filtros.servicioId) {
                    citasFiltradas = citasFiltradas.filter(cita => cita.servicio_id == this.filtros.servicioId);
                }

                // Solo mostrar citas completadas o canceladas en el historial
                citasFiltradas = citasFiltradas.filter(cita => 
                    cita.estado === 'completada' || cita.estado === 'cancelada'
                );

                // Ordenar por fecha más reciente primero
                citasFiltradas.sort((a, b) => {
                    const dateA = new Date(a.fecha + ' ' + a.hora);
                    const dateB = new Date(b.fecha + ' ' + b.hora);
                    return dateB - dateA;
                });

                if (citasFiltradas.length === 0) {
                    container.innerHTML = `
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-history fa-3x mb-3"></i>
                            <p>No hay citas en el historial con los filtros seleccionados.</p>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = citasFiltradas.map(cita => `
                    <div class="card history-card ${cita.estado === 'completada' ? 'completed' : 'cancelled'} mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <strong class="h5">${cita.hora}</strong>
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
                                    ${cita.calificacion ? `
                                        <br>
                                        <small class="text-warning">
                                            ${this.generarEstrellas(cita.calificacion)}
                                        </small>
                                    ` : ''}
                                </div>
                                <div class="col-md-2">
                                    <span class="badge ${this.getStatusBadge(cita.estado)}">
                                        ${this.getStatusText(cita.estado)}
                                    </span>
                                </div>
                                <div class="col-md-2 text-end">
                                    <button class="btn btn-sm btn-outline-info" onclick="historialBarbero.verDetalles(${cita.id})">
                                        <i class="fas fa-eye"></i> Detalles
                                    </button>
                                </div>
                            </div>
                            ${cita.comentario_calificacion ? `
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <div class="alert alert-light">
                                            <strong>Comentario del cliente:</strong><br>
                                            "${cita.comentario_calificacion}"
                                        </div>
                                    </div>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                `).join('');
            }

            actualizarEstadisticas() {
                const citasCompletadas = this.citas.filter(cita => 
                    cita.estado === 'completada' &&
                    (!this.filtros.fechaDesde || cita.fecha >= this.filtros.fechaDesde) &&
                    (!this.filtros.fechaHasta || cita.fecha <= this.filtros.fechaHasta) &&
                    (!this.filtros.servicioId || cita.servicio_id == this.filtros.servicioId)
                );

                const citasCalificadas = citasCompletadas.filter(cita => cita.calificacion);
                const ingresosTotales = citasCompletadas.reduce((sum, cita) => 
                    sum + parseFloat(cita.servicio_precio || 0), 0
                );
                
                const promedioCalificacion = citasCalificadas.length > 0 
                    ? citasCalificadas.reduce((sum, cita) => sum + cita.calificacion, 0) / citasCalificadas.length
                    : 0;

                const clientesUnicos = new Set(citasCompletadas.map(cita => cita.cliente_id)).size;

                document.getElementById('total-completadas').textContent = citasCompletadas.length;
                document.getElementById('ingresos-totales').textContent = '$' + ingresosTotales.toFixed(2);
                document.getElementById('promedio-calificacion').textContent = promedioCalificacion.toFixed(1);
                document.getElementById('clientes-unicos').textContent = clientesUnicos;
            }

            async verDetalles(reservaId) {
                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const cita = result.data;
                        const detalles = `
                            Cliente: ${cita.cliente_nombre || 'N/A'}\n
                            Teléfono: ${cita.cliente_telefono || 'N/A'}\n
                            Servicio: ${cita.servicio_nombre}\n
                            Precio: $${cita.servicio_precio}\n
                            Fecha: ${this.formatearFecha(cita.fecha)}\n
                            Hora: ${cita.hora}\n
                            Estado: ${this.getStatusText(cita.estado)}\n
                            ${cita.notas ? `Notas: ${cita.notas}\n` : ''}
                            ${cita.calificacion ? `Calificación: ${this.generarEstrellas(cita.calificacion)}\n` : ''}
                            ${cita.comentario_calificacion ? `Comentario: "${cita.comentario_calificacion}"` : ''}
                        `;
                        alert(detalles);
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }

            exportarHistorial() {
                const citasExportar = this.citas
                    .filter(cita => cita.estado === 'completada' || cita.estado === 'cancelada')
                    .map(cita => ({
                        Fecha: cita.fecha,
                        Hora: cita.hora,
                        Cliente: cita.cliente_nombre,
                        Servicio: cita.servicio_nombre,
                        Precio: cita.servicio_precio,
                        Estado: this.getStatusText(cita.estado),
                        Calificación: cita.calificacion || 'N/A',
                        Comentario: cita.comentario_calificacion || 'N/A'
                    }));

                let csv = 'Fecha,Hora,Cliente,Servicio,Precio,Estado,Calificación,Comentario\n';
                citasExportar.forEach(cita => {
                    csv += `"${cita.Fecha}","${cita.Hora}","${cita.Cliente}","${cita.Servicio}","${cita.Precio}","${cita.Estado}","${cita.Calificación}","${cita.Comentario}"\n`;
                });

                const blob = new Blob([csv], { type: 'text/csv' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `historial-barbero-${new Date().toISOString().split('T')[0]}.csv`;
                a.click();
                window.URL.revokeObjectURL(url);
            }

            generarEstrellas(calificacion) {
                let estrellas = '';
                for (let i = 1; i <= 5; i++) {
                    estrellas += i <= calificacion ? '★' : '☆';
                }
                return estrellas;
            }

            getStatusBadge(status) {
                const badges = {
                    'completada': 'bg-success',
                    'cancelada': 'bg-danger'
                };
                return badges[status] || 'bg-secondary';
            }

            getStatusText(status) {
                const texts = {
                    'completada': 'Completada',
                    'cancelada': 'Cancelada'
                };
                return texts[status] || status;
            }

            formatearFecha(fechaString) {
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return new Date(fechaString).toLocaleDateString('es-ES', options);
            }

            mostrarError(message) {
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show';
                alertDiv.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                const mainContent = document.querySelector('.col-md-9.col-lg-10');
                mainContent.insertBefore(alertDiv, mainContent.firstChild);
            }
        }

        // Inicializar historial
        const historialBarbero = new HistorialBarbero();
    </script>
</body>
</html>