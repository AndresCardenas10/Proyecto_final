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
    <title>Gestión de Usuarios - Barbería Moderna</title>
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
        .user-role-badge {
            font-size: 0.75em;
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
                    <a class="nav-link active" href="gestion-usuarios.php">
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
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Gestión de Usuarios</h2>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#crearUsuarioModal">
                        <i class="fas fa-plus"></i> Crear Usuario
                    </button>
                </div>

                <!-- Filtros -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Filtrar por Rol</label>
                                <select class="form-select" id="filtro-rol">
                                    <option value="">Todos los roles</option>
                                    <option value="cliente">Clientes</option>
                                    <option value="barbero">Barberos</option>
                                    <option value="admin">Administradores</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Buscar por nombre</label>
                                <input type="text" class="form-control" id="buscar-nombre" placeholder="Nombre del usuario...">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary w-100" onclick="cargarUsuarios()">
                                    <i class="fas fa-search"></i> Buscar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Usuarios -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Lista de Usuarios</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Rol</th>
                                        <th>Fecha Registro</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-usuarios">
                                    <!-- Los usuarios se cargarán aquí -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear Usuario -->
    <div class="modal fade" id="crearUsuarioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="form-crear-usuario">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teléfono *</label>
                            <input type="tel" class="form-control" id="telefono" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña *</label>
                            <input type="password" class="form-control" id="password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rol *</label>
                            <select class="form-select" id="rol" required>
                                <option value="">Seleccionar rol...</option>
                                <option value="cliente">Cliente</option>
                                <option value="barbero">Barbero</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="crearUsuario()">Crear Usuario</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar Usuario -->
    <div class="modal fade" id="editarUsuarioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="form-editar-usuario">
                        <input type="hidden" id="editar-id">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="editar-nombre" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" id="editar-email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teléfono *</label>
                            <input type="tel" class="form-control" id="editar-telefono" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nueva Contraseña (dejar vacío para no cambiar)</label>
                            <input type="password" class="form-control" id="editar-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rol *</label>
                            <select class="form-select" id="editar-rol" required>
                                <option value="cliente">Cliente</option>
                                <option value="barbero">Barbero</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="editar-activo">
                            <label class="form-check-label" for="editar-activo">Usuario Activo</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning" onclick="actualizarUsuario()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class GestionUsuarios {
            constructor() {
                this.apiBase = '../api.php';
                this.cargarUsuarios();
            }

            async cargarUsuarios(filtroRol = '', buscarNombre = '') {
                try {
                    const response = await fetch(`${this.apiBase}/usuarios`);
                    const result = await response.json();
                    
                    if (result.success) {
                        let usuarios = result.data;
                        
                        // Aplicar filtros
                        if (filtroRol) {
                            usuarios = usuarios.filter(user => user.rol === filtroRol);
                        }
                        
                        if (buscarNombre) {
                            usuarios = usuarios.filter(user => 
                                user.nombre.toLowerCase().includes(buscarNombre.toLowerCase())
                            );
                        }
                        
                        this.mostrarUsuarios(usuarios);
                    } else {
                        this.mostrarError('Error cargando usuarios: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar usuarios');
                }
            }

            mostrarUsuarios(usuarios) {
                const container = document.getElementById('tabla-usuarios');
                
                if (!usuarios || usuarios.length === 0) {
                    container.innerHTML = '<tr><td colspan="6" class="text-center">No se encontraron usuarios</td></tr>';
                    return;
                }

                container.innerHTML = usuarios.map(usuario => `
                    <tr>
                        <td>${usuario.nombre}</td>
                        <td>${usuario.email}</td>
                        <td>${usuario.telefono || 'N/A'}</td>
                        <td>
                            <span class="badge ${this.getRoleBadge(usuario.rol)} user-role-badge">
                                ${this.getRoleText(usuario.rol)}
                            </span>
                        </td>
                        <td>${this.formatearFecha(usuario.fecha_registro)}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="gestionUsuarios.editarUsuario(${usuario.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="gestionUsuarios.eliminarUsuario(${usuario.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }

            getRoleBadge(rol) {
                const badges = {
                    'admin': 'bg-danger',
                    'barbero': 'bg-warning',
                    'cliente': 'bg-info'
                };
                return badges[rol] || 'bg-secondary';
            }

            getRoleText(rol) {
                const texts = {
                    'admin': 'Administrador',
                    'barbero': 'Barbero',
                    'cliente': 'Cliente'
                };
                return texts[rol] || rol;
            }

            formatearFecha(fechaString) {
                return new Date(fechaString).toLocaleDateString('es-ES');
            }

            async crearUsuario() {
                const formData = {
                    nombre: document.getElementById('nombre').value,
                    email: document.getElementById('email').value,
                    telefono: document.getElementById('telefono').value,
                    password: document.getElementById('password').value,
                    rol: document.getElementById('rol').value
                };

                // Validación básica
                if (!formData.nombre || !formData.email || !formData.telefono || !formData.password || !formData.rol) {
                    this.mostrarError('Por favor complete todos los campos requeridos');
                    return;
                }

                try {
                    const response = await fetch(`${this.apiBase}/register`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarExito('Usuario creado exitosamente');
                        document.getElementById('form-crear-usuario').reset();
                        $('#crearUsuarioModal').modal('hide');
                        this.cargarUsuarios();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al crear usuario');
                }
            }

            async editarUsuario(userId) {
                try {
                    const response = await fetch(`${this.apiBase}/usuarios/${userId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const usuario = result.data;
                        this.cargarFormularioEdicion(usuario);
                        $('#editarUsuarioModal').modal('show');
                    } else {
                        this.mostrarError('Error cargando usuario: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar usuario');
                }
            }

            cargarFormularioEdicion(usuario) {
                document.getElementById('editar-id').value = usuario.id;
                document.getElementById('editar-nombre').value = usuario.nombre;
                document.getElementById('editar-email').value = usuario.email;
                document.getElementById('editar-telefono').value = usuario.telefono || '';
                document.getElementById('editar-rol').value = usuario.rol;
                document.getElementById('editar-activo').checked = true;
            }

            async actualizarUsuario() {
                const userId = document.getElementById('editar-id').value;
                const formData = {
                    nombre: document.getElementById('editar-nombre').value,
                    email: document.getElementById('editar-email').value,
                    telefono: document.getElementById('editar-telefono').value,
                    rol: document.getElementById('editar-rol').value,
                    activo: document.getElementById('editar-activo').checked ? 1 : 0
                };

                const nuevaPassword = document.getElementById('editar-password').value;
                if (nuevaPassword) {
                    formData.password = nuevaPassword;
                }

                try {
                    const response = await fetch(`${this.apiBase}/usuarios/${userId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarExito('Usuario actualizado exitosamente');
                        $('#editarUsuarioModal').modal('hide');
                        this.cargarUsuarios();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al actualizar usuario');
                }
            }

            async eliminarUsuario(userId) {
                if (!confirm('¿Está seguro de que desea eliminar este usuario? Esta acción no se puede deshacer.')) {
                    return;
                }

                try {
                    const response = await fetch(`${this.apiBase}/usuarios/${userId}`, {
                        method: 'DELETE'
                    });

                    const result = await response.json();

                    if (result.success) {
                        this.mostrarExito('Usuario eliminado exitosamente');
                        this.cargarUsuarios();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al eliminar usuario');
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
        function cargarUsuarios() {
            const filtroRol = document.getElementById('filtro-rol').value;
            const buscarNombre = document.getElementById('buscar-nombre').value;
            gestionUsuarios.cargarUsuarios(filtroRol, buscarNombre);
        }

        function crearUsuario() {
            gestionUsuarios.crearUsuario();
        }

        function actualizarUsuario() {
            gestionUsuarios.actualizarUsuario();
        }

        // Inicializar cuando el DOM esté listo
        const gestionUsuarios = new GestionUsuarios();
    </script>
</body>
</html>