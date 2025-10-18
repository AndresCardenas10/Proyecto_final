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
    <title>Mi Calendario - Barbería Moderna</title>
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
        .calendar-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0;
        }
        .calendar-day {
            border: 1px solid #dee2e6;
            min-height: 120px;
            padding: 5px;
            transition: all 0.3s ease;
        }
        .calendar-day:hover {
            background-color: #f8f9fa;
            transform: scale(1.02);
        }
        .calendar-day.today {
            background-color: #e3f2fd;
            border: 2px solid #2196f3;
        }
        .calendar-day.has-appointments {
            background-color: #fff3cd;
            position: relative;
        }
        .calendar-day.has-appointments::after {
            content: '';
            position: absolute;
            top: 5px;
            right: 5px;
            width: 8px;
            height: 8px;
            background-color: #ffc107;
            border-radius: 50%;
        }
        .calendar-day.other-month {
            background-color: #f8f9fa;
            color: #6c757d;
        }
        .appointment-badge {
            font-size: 0.7em;
            margin: 1px;
        }
        .calendar-nav {
            background-color: #f8f9fa;
            border-radius: 0 0 10px 10px;
            padding: 15px;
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
                    <a class="nav-link active" href="calendario.php">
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
                    <h2>Mi Calendario</h2>
                    <div>
                        <span class="badge bg-info me-2">Barbero</span>
                        <span class="text-muted"><?= $user['email'] ?></span>
                    </div>
                </div>

                <!-- Controles del Calendario -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <h4 id="mes-actual" class="mb-0"></h4>
                                <small id="ano-actual" class="text-muted"></small>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-primary" onclick="calendario.mesAnterior()">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary" onclick="calendario.hoy()">
                                        Hoy
                                    </button>
                                    <button class="btn btn-outline-primary" onclick="calendario.mesSiguiente()">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-info active" data-vista="mes">
                                        <i class="fas fa-calendar-alt"></i> Mes
                                    </button>
                                    <button class="btn btn-outline-info" data-vista="semana">
                                        <i class="fas fa-calendar-week"></i> Semana
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Leyenda -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body py-2">
                                <div class="d-flex justify-content-center">
                                    <div class="me-3">
                                        <span class="badge bg-warning me-1">●</span>
                                        <small>Pendiente</small>
                                    </div>
                                    <div class="me-3">
                                        <span class="badge bg-success me-1">●</span>
                                        <small>Confirmada</small>
                                    </div>
                                    <div class="me-3">
                                        <span class="badge bg-info me-1">●</span>
                                        <small>En Progreso</small>
                                    </div>
                                    <div class="me-3">
                                        <span class="badge bg-primary me-1">●</span>
                                        <small>Completada</small>
                                    </div>
                                    <div>
                                        <span class="badge bg-danger me-1">●</span>
                                        <small>Cancelada</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calendario Mensual -->
                <div class="card">
                    <div class="calendar-header">
                        <div class="row text-center fw-bold">
                            <div class="col p-2">Lunes</div>
                            <div class="col p-2">Martes</div>
                            <div class="col p-2">Miércoles</div>
                            <div class="col p-2">Jueves</div>
                            <div class="col p-2">Viernes</div>
                            <div class="col p-2">Sábado</div>
                            <div class="col p-2">Domingo</div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div id="calendario-mensual" class="row g-0">
                            <!-- El calendario se generará aquí dinámicamente -->
                        </div>
                    </div>
                </div>

                <!-- Estadísticas Rápidas -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 id="total-mes" class="text-primary">0</h3>
                                <small class="text-muted">Citas este mes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 id="pendientes-mes" class="text-warning">0</h3>
                                <small class="text-muted">Pendientes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 id="ingresos-mes" class="text-success">$0</h3>
                                <small class="text-muted">Ingresos mes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h3 id="proximas-citas" class="text-info">0</h3>
                                <small class="text-muted">Próximas 7 días</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalles del Día -->
    <div class="modal fade" id="detallesDiaModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="titulo-dia"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="citas-del-dia">
                        <!-- Citas del día se cargarán aquí -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        class CalendarioBarbero {
            constructor() {
                this.apiBase = '../api.php';
                this.barberoId = <?= $user['id'] ?>;
                this.fechaActual = new Date();
                this.citas = [];
                this.meses = [
                    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ];
                this.diasSemana = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
                this.init();
            }

            init() {
                this.cargarCitas();
                this.generarCalendario();
                this.setupEventListeners();
            }

            setupEventListeners() {
                // Cambiar vista
                document.querySelectorAll('[data-vista]').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        document.querySelectorAll('[data-vista]').forEach(b => b.classList.remove('active'));
                        e.target.classList.add('active');
                        // Aquí se puede implementar cambio de vista
                    });
                });
            }

            async cargarCitas() {
                try {
                    const response = await fetch(`${this.apiBase}/barberos/${this.barberoId}/reservas`);
                    const result = await response.json();
                    
                    if (result.success) {
                        this.citas = result.data;
                        this.generarCalendario();
                        this.actualizarEstadisticas();
                    } else {
                        this.mostrarError('Error cargando citas: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión al cargar citas');
                }
            }

            generarCalendario() {
                const año = this.fechaActual.getFullYear();
                const mes = this.fechaActual.getMonth();
                
                // Actualizar encabezado
                document.getElementById('mes-actual').textContent = this.meses[mes];
                document.getElementById('ano-actual').textContent = año;

                // Obtener primer día del mes y último día
                const primerDia = new Date(año, mes, 1);
                const ultimoDia = new Date(año, mes + 1, 0);
                const diasEnMes = ultimoDia.getDate();
                
                // Día de la semana del primer día (0 = Domingo, 1 = Lunes, etc.)
                let primerDiaSemana = primerDia.getDay();
                // Ajustar para que la semana empiece en Lunes
                primerDiaSemana = primerDiaSemana === 0 ? 6 : primerDiaSemana - 1;

                const calendario = document.getElementById('calendario-mensual');
                calendario.innerHTML = '';

                // Días del mes anterior
                const mesAnterior = new Date(año, mes, 0);
                const diasMesAnterior = mesAnterior.getDate();
                
                let html = '';
                let diaActual = 1;

                // Generar 6 semanas (42 días) para cubrir todos los casos
                for (let i = 0; i < 42; i++) {
                    if (i % 7 === 0 && i > 0) {
                        html += '</div><div class="row g-0">';
                    }

                    if (i < primerDiaSemana) {
                        // Días del mes anterior
                        const dia = diasMesAnterior - primerDiaSemana + i + 1;
                        html += this.generarDiaCalendario(dia, true);
                    } else if (diaActual > diasEnMes) {
                        // Días del mes siguiente
                        const dia = diaActual - diasEnMes;
                        html += this.generarDiaCalendario(dia, false, true);
                        diaActual++;
                    } else {
                        // Días del mes actual
                        const fecha = new Date(año, mes, diaActual);
                        const esHoy = this.esHoy(fecha);
                        const tieneCitas = this.tieneCitasEnFecha(this.formatearFecha(fecha));
                        html += this.generarDiaCalendario(diaActual, false, false, esHoy, tieneCitas, fecha);
                        diaActual++;
                    }
                }

                calendario.innerHTML = html;
            }

            generarDiaCalendario(dia, esMesAnterior = false, esMesSiguiente = false, esHoy = false, tieneCitas = false, fecha = null) {
                const clases = ['calendar-day'];
                
                if (esMesAnterior || esMesSiguiente) {
                    clases.push('other-month');
                }
                
                if (esHoy) {
                    clases.push('today');
                }
                
                if (tieneCitas && !esMesAnterior && !esMesSiguiente) {
                    clases.push('has-appointments');
                }

                const fechaStr = fecha ? this.formatearFecha(fecha) : '';
                const citasDelDia = fecha ? this.obtenerCitasDelDia(fechaStr) : [];

                return `
                    <div class="col ${clases.join(' ')}" 
                         ${fecha ? `onclick="calendario.mostrarDetallesDia('${fechaStr}')" style="cursor: pointer;"` : ''}>
                        <div class="p-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <span class="fw-bold">${dia}</span>
                                ${tieneCitas ? '<span class="badge bg-warning appointment-badge">' + citasDelDia.length + '</span>' : ''}
                            </div>
                            <div class="mt-1">
                                ${citasDelDia.slice(0, 2).map(cita => `
                                    <div class="badge ${this.getStatusBadge(cita.estado)} appointment-badge" 
                                         title="${cita.cliente_nombre} - ${cita.hora}">
                                        ${cita.hora}
                                    </div>
                                `).join('')}
                                ${citasDelDia.length > 2 ? '<small class="text-muted">+' + (citasDelDia.length - 2) + ' más</small>' : ''}
                            </div>
                        </div>
                    </div>
                `;
            }

            obtenerCitasDelDia(fecha) {
                return this.citas.filter(cita => cita.fecha === fecha);
            }

            tieneCitasEnFecha(fecha) {
                return this.citas.some(cita => cita.fecha === fecha);
            }

            esHoy(fecha) {
                const hoy = new Date();
                return fecha.getDate() === hoy.getDate() && 
                       fecha.getMonth() === hoy.getMonth() && 
                       fecha.getFullYear() === hoy.getFullYear();
            }

            formatearFecha(fecha) {
                return fecha.toISOString().split('T')[0];
            }

            mesAnterior() {
                this.fechaActual.setMonth(this.fechaActual.getMonth() - 1);
                this.generarCalendario();
                this.actualizarEstadisticas();
            }

            mesSiguiente() {
                this.fechaActual.setMonth(this.fechaActual.getMonth() + 1);
                this.generarCalendario();
                this.actualizarEstadisticas();
            }

            hoy() {
                this.fechaActual = new Date();
                this.generarCalendario();
                this.actualizarEstadisticas();
            }

            actualizarEstadisticas() {
                const año = this.fechaActual.getFullYear();
                const mes = this.fechaActual.getMonth();
                const primerDiaMes = new Date(año, mes, 1);
                const ultimoDiaMes = new Date(año, mes + 1, 0);

                const citasMes = this.citas.filter(cita => {
                    const fechaCita = new Date(cita.fecha);
                    return fechaCita >= primerDiaMes && fechaCita <= ultimoDiaMes;
                });

                const citasPendientes = citasMes.filter(cita => 
                    cita.estado === 'pendiente' || cita.estado === 'confirmada'
                ).length;

                const ingresos = citasMes
                    .filter(cita => cita.estado === 'completada')
                    .reduce((total, cita) => total + parseFloat(cita.servicio_precio || 0), 0);

                // Próximas 7 días
                const hoy = new Date();
                const en7Dias = new Date();
                en7Dias.setDate(hoy.getDate() + 7);
                
                const proximasCitas = this.citas.filter(cita => {
                    const fechaCita = new Date(cita.fecha);
                    return fechaCita >= hoy && fechaCita <= en7Dias && 
                           (cita.estado === 'pendiente' || cita.estado === 'confirmada');
                }).length;

                document.getElementById('total-mes').textContent = citasMes.length;
                document.getElementById('pendientes-mes').textContent = citasPendientes;
                document.getElementById('ingresos-mes').textContent = '$' + ingresos.toFixed(2);
                document.getElementById('proximas-citas').textContent = proximasCitas;
            }

            mostrarDetallesDia(fecha) {
                const citasDelDia = this.obtenerCitasDelDia(fecha);
                const fechaObj = new Date(fecha);
                const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                
                document.getElementById('titulo-dia').textContent = 
                    `Citas del ${fechaObj.toLocaleDateString('es-ES', opciones)}`;

                const contenido = document.getElementById('citas-del-dia');
                
                if (citasDelDia.length === 0) {
                    contenido.innerHTML = `
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                            <p>No hay citas programadas para este día.</p>
                        </div>
                    `;
                } else {
                    contenido.innerHTML = citasDelDia.map(cita => `
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <strong class="h5 text-primary">${cita.hora}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>${cita.cliente_nombre || 'Cliente'}</strong>
                                        <br>
                                        <small class="text-muted">${cita.cliente_telefono || 'N/A'}</small>
                                    </div>
                                    <div class="col-md-3">
                                        <span class="badge ${this.getStatusBadge(cita.estado)}">
                                            ${this.getStatusText(cita.estado)}
                                        </span>
                                        <br>
                                        <small>${cita.servicio_nombre}</small>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        ${this.getActionButtons(cita)}
                                        <button class="btn btn-sm btn-outline-info" 
                                                onclick="calendario.verDetallesCita(${cita.id})">
                                            <i class="fas fa-eye"></i>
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

                const modal = new bootstrap.Modal(document.getElementById('detallesDiaModal'));
                modal.show();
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
                        <button class="btn btn-sm btn-success me-1" 
                                onclick="calendario.cambiarEstado(${cita.id}, 'confirmada')">
                            <i class="fas fa-check"></i>
                        </button>
                    `;
                } else if (cita.estado === 'confirmada') {
                    return `
                        <button class="btn btn-sm btn-info me-1" 
                                onclick="calendario.cambiarEstado(${cita.id}, 'en_progreso')">
                            <i class="fas fa-play"></i>
                        </button>
                    `;
                } else if (cita.estado === 'en_progreso') {
                    return `
                        <button class="btn btn-sm btn-primary me-1" 
                                onclick="calendario.cambiarEstado(${cita.id}, 'completada')">
                            <i class="fas fa-check-double"></i>
                        </button>
                    `;
                }
                return '';
            }

            async cambiarEstado(reservaId, nuevoEstado) {
                if (!confirm(`¿Cambiar estado a "${this.getStatusText(nuevoEstado)}"?`)) {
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
                        const modal = bootstrap.Modal.getInstance(document.getElementById('detallesDiaModal'));
                        modal.hide();
                    } else {
                        this.mostrarError('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    this.mostrarError('Error de conexión');
                }
            }

            async verDetallesCita(reservaId) {
                try {
                    const response = await fetch(`${this.apiBase}/reservas/${reservaId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const cita = result.data;
                        alert(`Detalles de la cita:\n\nCliente: ${cita.cliente_nombre}\nServicio: ${cita.servicio_nombre}\nPrecio: $${cita.servicio_precio}\nEstado: ${this.getStatusText(cita.estado)}\nNotas: ${cita.notas || 'Ninguna'}`);
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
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

        // Inicializar calendario
        const calendario = new CalendarioBarbero();
    </script>
</body>
</html>