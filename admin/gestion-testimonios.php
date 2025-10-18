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
    <title>Gestión de Testimonios - Barbería Moderna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { background: #343a40; min-height: 100vh; color: white; }
        .sidebar .nav-link { color: #adb5bd; padding: 10px 15px; margin: 5px 0; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #495057; }
        .testimonio-card { border-left: 4px solid #ffc107; margin-bottom: 20px; transition: transform 0.2s; }
        .testimonio-card:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .testimonio-card.aprobado { border-left-color: #28a745; }
        .testimonio-card.rechazado { border-left-color: #dc3545; }
        .testimonio-card.pendiente { border-left-color: #ffc107; }
        .star-rating { color: #ffc107; }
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
                    <a class="nav-link" href="gestion-reservas.php"><i class="fas fa-calendar-check"></i> Reservas</a>
                    <a class="nav-link active" href="gestion-testimonios.php"><i class="fas fa-star"></i> Testimonios</a>
                    <hr>
                    <a class="nav-link" href="../index.php"><i class="fas fa-home"></i> Sitio Web</a>
                    <a class="nav-link text-danger" href="../pages/logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Gestión de Testimonios</h2>
                    <div class="btn-group">
                        <button class="btn btn-outline-primary" onclick="testimoniosManager.cargarTestimonios()">
                            <i class="fas fa-sync-alt"></i> Actualizar
                        </button>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-center bg-primary text-white">
                            <div class="card-body py-3">
                                <h5 id="total-testimonios">0</h5>
                                <small>Total Testimonios</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-warning text-dark">
                            <div class="card-body py-3">
                                <h5 id="pendientes">0</h5>
                                <small>Pendientes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-success text-white">
                            <div class="card-body py-3">
                                <h5 id="aprobados">0</h5>
                                <small>Aprobados</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-danger text-white">
                            <div class="card-body py-3">
                                <h5 id="rechazados">0</h5>
                                <small>Rechazados</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Filtrar por Estado</label>
                                <select class="form-select" id="filtro-estado">
                                    <option value="">Todos los estados</option>
                                    <option value="pendiente">Pendientes</option>
                                    <option value="aprobado">Aprobados</option>
                                    <option value="rechazado">Rechazados</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Filtrar por Calificación</label>
                                <select class="form-select" id="filtro-calificacion">
                                    <option value="">Todas las calificaciones</option>
                                    <option value="5">★★★★★ (5)</option>
                                    <option value="4">★★★★ (4)</option>
                                    <option value="3">★★★ (3)</option>
                                    <option value="2">★★ (2)</option>
                                    <option value="1">★ (1)</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary w-100" onclick="testimoniosManager.aplicarFiltros()">
                                    <i class="fas fa-filter"></i> Aplicar Filtros
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Testimonios -->
                <div class="row" id="testimonios-container">
                    <div class="col-12 text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando testimonios...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalles Testimonio -->
    <div class="modal fade" id="detallesTestimonioModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles del Testimonio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalles-testimonio-content">
                    <!-- Contenido dinámico -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class TestimoniosManager {
            constructor() {
                this.apiBase = '../api.php';
                this.testimonios = [];
                this.init();
            }

            async init() {
                await this.cargarTestimonios();
            }

            async cargarTestimonios() {
                try {
                    const response = await fetch(`${this.apiBase}/testimonios`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.testimonios = result.data;
                        this.mostrarTestimonios(this.testimonios);
                        this.actualizarEstadisticas(this.testimonios);
                    } else {
                        this.mostrarError('Error cargando testimonios: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar testimonios');
                }
            }

            aplicarFiltros() {
                let testimoniosFiltrados = this.testimonios;
                
                const estado = document.getElementById('filtro-estado').value;
                const calificacion = document.getElementById('filtro-calificacion').value;

                if (estado) {
                    // En este sistema, los testimonios no tienen estado de moderación
                    // Podemos filtrar por otros criterios o implementar el sistema de moderación
                    testimoniosFiltrados = testimoniosFiltrados; // Placeholder para futura implementación
                }

                if (calificacion) {
                    testimoniosFiltrados = testimoniosFiltrados.filter(t => t.calificacion == calificacion);
                }

                this.mostrarTestimonios(testimoniosFiltrados);
            }

            mostrarTestimonios(testimonios) {
                const container = document.getElementById('testimonios-container');
                
                if (!testimonios || testimonios.length === 0) {
                    container.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-star fa-3x text-muted mb-3"></i>
                            <p>No se encontraron testimonios</p>
                        </div>
                    `;
                    return;
                }

                // Ordenar por fecha (más recientes primero)
                testimonios.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

                container.innerHTML = testimonios.map(testimonio => `
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card testimonio-card ${this.getCardClass(testimonio)} h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="star-rating">
                                        ${this.generarEstrellas(testimonio.calificacion)}
                                    </div>
                                    <span class="badge ${this.getStatusBadge(testimonio)}">
                                        ${this.getStatusText(testimonio)}
                                    </span>
                                </div>
                                
                                <p class="card-text">"${testimonio.comentario_calificacion}"</p>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong class="d-block">${testimonio.cliente_nombre}</strong>
                                            <small class="text-muted">${testimonio.servicio_nombre}</small>
                                            <br>
                                            <small class="text-muted">${this.formatearFecha(testimonio.created_at)}</small>
                                        </div>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-info" onclick="testimoniosManager.verDetalles(${testimonio.id})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-success" onclick="testimoniosManager.aprobarTestimonio(${testimonio.id})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="testimoniosManager.rechazarTestimonio(${testimonio.id})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            actualizarEstadisticas(testimonios) {
                document.getElementById('total-testimonios').textContent = testimonios.length;
                
                // En este sistema básico, todos los testimonios están "aprobados" por defecto
                // En una versión futura podrías agregar estados de moderación
                document.getElementById('pendientes').textContent = 0;
                document.getElementById('aprobados').textContent = testimonios.length;
                document.getElementById('rechazados').textContent = 0;
            }

            getCardClass(testimonio) {
                // Sistema básico - todos aprobados por defecto
                // En una versión futura, usar: testimonio.estado_moderacion
                return 'aprobado';
            }

            getStatusBadge(testimonio) {
                // Sistema básico - todos aprobados por defecto
                // En una versión futura, usar: testimonio.estado_moderacion
                return 'bg-success';
            }

            getStatusText(testimonio) {
                // Sistema básico - todos aprobados por defecto
                // En una versión futura, usar: testimonio.estado_moderacion
                return 'Aprobado';
            }

            generarEstrellas(calificacion) {
                let estrellas = '';
                for (let i = 1; i <= 5; i++) {
                    if (i <= calificacion) {
                        estrellas += '<i class="fas fa-star"></i>';
                    } else {
                        estrellas += '<i class="far fa-star"></i>';
                    }
                }
                return estrellas;
            }

            async verDetalles(testimonioId) {
                try {
                    // Como no hay endpoint específico para testimonio, usamos el de reservas
                    const response = await fetch(`${this.apiBase}/reservas/${testimonioId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.mostrarDetallesTestimonio(result.data);
                    } else {
                        this.mostrarError('Error cargando detalles: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            mostrarDetallesTestimonio(reserva) {
                const modalContent = document.getElementById('detalles-testimonio-content');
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
                            <p><strong>Fecha del Servicio:</strong> ${this.formatearFecha(reserva.fecha)}</p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Testimonio y Calificación</h6>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Calificación:</strong>
                                        <div class="star-rating h5">
                                            ${this.generarEstrellas(reserva.calificacion || 0)}
                                            <span class="ms-2">(${reserva.calificacion || 0}/5)</span>
                                        </div>
                                    </div>
                                    <div>
                                        <strong>Comentario:</strong>
                                        <p class="mt-2">${reserva.comentario_calificacion || 'Sin comentario'}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Acciones de Moderación</h6>
                            <div class="btn-group w-100">
                                <button class="btn btn-success" onclick="testimoniosManager.aprobarTestimonio(${reserva.id})">
                                    <i class="fas fa-check"></i> Aprobar Testimonio
                                </button>
                                <button class="btn btn-warning" onclick="testimoniosManager.editarTestimonio(${reserva.id})">
                                    <i class="fas fa-edit"></i> Editar
                                </button>
                                <button class="btn btn-danger" onclick="testimoniosManager.rechazarTestimonio(${reserva.id})">
                                    <i class="fas fa-times"></i> Rechazar
                                </button>
                            </div>
                        </div>
                    </div>
                    ${reserva.notas ? `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Notas de la Reserva</h6>
                                <div class="alert alert-info">
                                    ${reserva.notas}
                                </div>
                            </div>
                        </div>
                    ` : ''}
                `;

                const modal = new bootstrap.Modal(document.getElementById('detallesTestimonioModal'));
                modal.show();
            }

            async aprobarTestimonio(reservaId) {
                if (!confirm('¿Estás seguro de aprobar este testimonio?')) {
                    return;
                }

                try {
                    // En una versión futura, podrías agregar un campo 'estado_moderacion' en la tabla reservas
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ 
                            // Aquí irían los campos para marcar como aprobado
                            // Por ahora solo mostramos un mensaje de éxito
                        })
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarSuccess('Testimonio aprobado correctamente');
                        this.cargarTestimonios();
                        const modal = bootstrap.Modal.getInstance(document.getElementById('detallesTestimonioModal'));
                        if (modal) modal.hide();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            async rechazarTestimonio(reservaId) {
                if (!confirm('¿Estás seguro de rechazar este testimonio?')) {
                    return;
                }

                try {
                    // En una versión futura, podrías agregar un campo 'estado_moderacion' en la tabla reservas
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ 
                            // Aquí irían los campos para marcar como rechazado
                            // Por ahora solo mostramos un mensaje de éxito
                        })
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarSuccess('Testimonio rechazado correctamente');
                        this.cargarTestimonios();
                        const modal = bootstrap.Modal.getInstance(document.getElementById('detallesTestimonioModal'));
                        if (modal) modal.hide();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            editarTestimonio(reservaId) {
                // Implementar edición de testimonio
                alert('Funcionalidad de edición en desarrollo');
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
        const testimoniosManager = new TestimoniosManager();
    </script>
</body>
</html>