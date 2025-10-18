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
    <title>Gestión de Servicios - Barbería Moderna</title>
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
        .service-card {
            transition: transform 0.2s;
        }
        .service-card:hover {
            transform: translateY(-2px);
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
                    <p class="text-muted small">Bienvenido, <?= $user['nombre'] ?></p>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" href="gestion-usuarios.php">
                        <i class="fas fa-users"></i> Usuarios
                    </a>
                    <a class="nav-link active" href="gestion-servicios.php">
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
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Gestión de Servicios</h2>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#crearServicioModal">
                        <i class="fas fa-plus"></i> Nuevo Servicio
                    </button>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Filtrar por estado</label>
                                <select class="form-select" id="filtro-estado">
                                    <option value="">Todos los servicios</option>
                                    <option value="1">Activos</option>
                                    <option value="0">Inactivos</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button class="btn btn-primary w-100" onclick="cargarServicios()">
                                    <i class="fas fa-filter"></i> Aplicar Filtros
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Servicios Grid -->
                <div class="row" id="servicios-container">
                    <!-- Los servicios se cargarán aquí -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Servicio -->
    <div class="modal fade" id="crearServicioModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="form-crear-servicio">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre del Servicio *</label>
                                <input type="text" class="form-control" id="nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Precio ($) *</label>
                                <input type="number" class="form-control" id="precio" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duración (minutos) *</label>
                                <input type="number" class="form-control" id="duracion" min="15" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-select" id="activo">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" rows="4" placeholder="Describe el servicio en detalle..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="crearServicio()">Crear Servicio</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Servicio -->
    <div class="modal fade" id="editarServicioModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Servicio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="form-editar-servicio">
                        <input type="hidden" id="editar-id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre del Servicio *</label>
                                <input type="text" class="form-control" id="editar-nombre" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Precio ($) *</label>
                                <input type="number" class="form-control" id="editar-precio" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duración (minutos) *</label>
                                <input type="number" class="form-control" id="editar-duracion" min="15" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-select" id="editar-activo">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" id="editar-descripcion" rows="4"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="actualizarServicio()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class GestionServicios {
            constructor() {
                this.apiBase = '../api.php';
                this.cargarServicios();
            }

            async cargarServicios(filtroEstado = '') {
                try {
                    const response = await fetch(`${this.apiBase}/servicios`);
                    const result = await response.json();
                    
                    if (result.success) {
                        let servicios = result.data;
                        
                        // Aplicar filtros
                        if (filtroEstado !== '') {
                            servicios = servicios.filter(servicio => servicio.activo == filtroEstado);
                        }
                        
                        this.mostrarServicios(servicios);
                    } else {
                        this.mostrarError('Error cargando servicios: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar servicios');
                }
            }

            mostrarServicios(servicios) {
                const container = document.getElementById('servicios-container');
                
                if (!servicios || servicios.length === 0) {
                    container.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-scissors fa-3x text-muted mb-3"></i>
                            <p>No se encontraron servicios</p>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = servicios.map(servicio => `
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card service-card h-100 ${servicio.activo ? '' : 'border-warning'}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title">${servicio.nombre}</h5>
                                    <span class="badge ${servicio.activo ? 'bg-success' : 'bg-warning'}">
                                        ${servicio.activo ? 'Activo' : 'Inactivo'}
                                    </span>
                                </div>
                                <p class="card-text text-muted">${servicio.descripcion || 'Sin descripción'}</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="h5 text-dark">$${servicio.precio}</span>
                                    <small class="text-muted">${servicio.duracion} min</small>
                                </div>
                                <div class="btn-group w-100">
                                    <button class="btn btn-outline-primary btn-sm" onclick="gestionServicios.editarServicio(${servicio.id})">
                                        <i class="fas fa-edit"></i> Editar
                                    </button>
                                    ${servicio.activo ? 
                                        `<button class="btn btn-outline-danger btn-sm" onclick="gestionServicios.eliminarServicio(${servicio.id})">
                                            <i class="fas fa-times"></i> Desactivar
                                        </button>` :
                                        `<button class="btn btn-outline-success btn-sm" onclick="gestionServicios.activarServicio(${servicio.id})">
                                            <i class="fas fa-check"></i> Activar
                                        </button>`
                                    }
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            async crearServicio() {
                const formData = {
                    nombre: document.getElementById('nombre').value,
                    descripcion: document.getElementById('descripcion').value,
                    precio: parseFloat(document.getElementById('precio').value),
                    duracion: parseInt(document.getElementById('duracion').value),
                    activo: parseInt(document.getElementById('activo').value)
                };

                // Validación
                if (!formData.nombre || !formData.precio || !formData.duracion) {
                    this.mostrarError('Por favor complete todos los campos requeridos');
                    return;
                }

                try {
                    const response = await fetch(`${this.apiBase}/servicios`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarExito('Servicio creado exitosamente');
                        document.getElementById('form-crear-servicio').reset();
                        $('#crearServicioModal').modal('hide');
                        this.cargarServicios();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al crear servicio');
                }
            }

            async editarServicio(servicioId) {
                try {
                    const response = await fetch(`${this.apiBase}/servicios/${servicioId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const servicio = result.data;
                        this.cargarFormularioEdicion(servicio);
                        $('#editarServicioModal').modal('show');
                    } else {
                        this.mostrarError('Error cargando servicio: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar servicio');
                }
            }

            cargarFormularioEdicion(servicio) {
                document.getElementById('editar-id').value = servicio.id;
                document.getElementById('editar-nombre').value = servicio.nombre;
                document.getElementById('editar-descripcion').value = servicio.descripcion || '';
                document.getElementById('editar-precio').value = servicio.precio;
                document.getElementById('editar-duracion').value = servicio.duracion;
                document.getElementById('editar-activo').value = servicio.activo ? '1' : '0';
            }

            async actualizarServicio() {
                const servicioId = document.getElementById('editar-id').value;
                const formData = {
                    nombre: document.getElementById('editar-nombre').value,
                    descripcion: document.getElementById('editar-descripcion').value,
                    precio: parseFloat(document.getElementById('editar-precio').value),
                    duracion: parseInt(document.getElementById('editar-duracion').value),
                    activo: parseInt(document.getElementById('editar-activo').value)
                };

                try {
                    const response = await fetch(`${this.apiBase}/servicios/${servicioId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarExito('Servicio actualizado exitosamente');
                        $('#editarServicioModal').modal('hide');
                        this.cargarServicios();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al actualizar servicio');
                }
            }

            async eliminarServicio(servicioId) {
                if (!confirm('¿Está seguro de que desea desactivar este servicio?')) {
                    return;
                }

                try {
                    const response = await fetch(`${this.apiBase}/servicios/${servicioId}`, {
                        method: 'DELETE'
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarExito('Servicio desactivado exitosamente');
                        this.cargarServicios();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al desactivar servicio');
                }
            }

            async activarServicio(servicioId) {
                try {
                    const response = await fetch(`${this.apiBase}/servicios/${servicioId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ activo: 1 })
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarExito('Servicio activado exitosamente');
                        this.cargarServicios();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al activar servicio');
                }
            }

            mostrarExito(mensaje) {
                this.mostrarMensaje(mensaje, 'success');
            }

            mostrarError(mensaje) {
                this.mostrarMensaje(mensaje, 'danger');
            }

            mostrarMensaje(mensaje, tipo) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${tipo} alert-dismissible fade show`;
                alertDiv.innerHTML = `
                    ${mensaje}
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

        // Funciones globales para los botones
        function cargarServicios() {
            const filtroEstado = document.getElementById('filtro-estado').value;
            gestionServicios.cargarServicios(filtroEstado);
        }

        function crearServicio() {
            gestionServicios.crearServicio();
        }

        function actualizarServicio() {
            gestionServicios.actualizarServicio();
        }

        // Inicializar cuando el DOM esté listo
        const gestionServicios = new GestionServicios();
    </script>
</body>
</html>