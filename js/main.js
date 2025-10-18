/**
 * JavaScript principal para Barbería Moderna - COMPLETO CON SISTEMA DE TESTIMONIOS
 * INCLUYE: Interfaz completa para que clientes dejen testimonios
 */

class BarberiaApp {
    constructor() {
        this.apiBase = window.location.origin + '/proyecto/api.php';

        this.init();
    }

    init() {
        // ✅ NUEVO: Sincronizar con PHP session primero
        this.syncWithPHPSession();
        
        this.loadServicios();
        this.loadBarberos();
        this.loadTestimonios();
        this.loadBarberTeam();
        this.setupEventListeners();
        this.checkAuthStatus();
        this.setupNavigation();
        this.setupRealTimeValidation();
        
        // Cargar sistema de testimonios si estamos en la página correcta
        if (window.location.pathname.includes('testimonios.php') || 
            window.location.pathname.includes('dashboard.php')) {
            this.setupTestimoniosSystem();
            this.loadEstadoTestimonios(); // NUEVO: Cargar estado de testimonios
        }
    }

    // ✅ NUEVO: Sincronizar con PHP Session
    syncWithPHPSession() {
        // Si hay sesión PHP disponible, sincronizar con localStorage
        if (window.PHP_SESSION && window.PHP_SESSION.user) {
            console.log('🔄 Sincronizando con PHP Session:', window.PHP_SESSION.user);
            localStorage.setItem('currentUser', JSON.stringify(window.PHP_SESSION.user));
        }
    }

    // 🔧 CONFIGURACIÓN DE EVENTOS
    setupEventListeners() {
        // Formulario de reserva
        const reservaForm = document.getElementById('reserva-form');
        if (reservaForm) {
            reservaForm.addEventListener('submit', (e) => this.handleReserva(e));
        }

        // Formulario de testimonio
        const testimonioForm = document.getElementById('testimonio-form');
        if (testimonioForm) {
            testimonioForm.addEventListener('submit', (e) => this.handleTestimonio(e));
        }

        // Navegación suave
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Botón de logout
        const logoutBtn = document.querySelector('a[href="pages/logout.php"]');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.logout();
            });
        }
    }

    // ⭐ SISTEMA COMPLETO DE TESTIMONIOS
    setupTestimoniosSystem() {
        // Cargar reservas completadas sin calificar
        this.loadReservasSinCalificar();
        
        // Configurar estrellas de calificación
        this.setupRatingStars();
        
        // Cargar testimonios del usuario
        this.loadMisTestimonios();
    }

    // NUEVO: Función para cargar estado de testimonios en el dashboard
    async loadEstadoTestimonios() {
        try {
            const container = document.getElementById('estado-testimonios');
            if (!container) return;

            const response = await this.apiCall('reservas-completadas-sin-calificar');
            const reservasSinCalificar = response.data || [];
            
            if (reservasSinCalificar.length > 0) {
                container.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Tienes ${reservasSinCalificar.length} reserva(s) pendientes por calificar</strong>
                        <br><small>¡Comparte tu experiencia y ayuda a la comunidad!</small>
                    </div>
                `;
            } else {
                container.innerHTML = `
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <strong>No tienes reservas pendientes por calificar</strong>
                        <br><small>Cuando completes un servicio, podrás dejar tu testimonio aquí.</small>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error cargando estado de testimonios:', error);
            const container = document.getElementById('estado-testimonios');
            if (container) {
                container.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Error cargando estado</strong>
                        <br><small>No se pudo verificar el estado de testimonios.</small>
                    </div>
                `;
            }
        }
    }

    async loadReservasSinCalificar() {
        try {
            const container = document.getElementById('reservas-sin-calificar');
            if (!container) return;

            const response = await this.apiCall('reservas-completadas-sin-calificar');
            
            if (response.data && response.data.length > 0) {
                container.innerHTML = this.createReservasList(response.data);
            } else {
                container.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <p>No tienes reservas pendientes por calificar</p>
                        <small class="text-muted">Cuando completes un servicio, podrás dejar tu testimonio aquí</small>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error cargando reservas sin calificar:', error);
        }
    }

    createReservasList(reservas) {
        return reservas.map(reserva => `
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="card-title">${reserva.servicio_nombre}</h6>
                            <p class="card-text mb-1">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> Barbero: ${reserva.barbero_nombre}<br>
                                    <i class="fas fa-calendar"></i> Fecha: ${this.formatDate(reserva.fecha)}<br>
                                    <i class="fas fa-clock"></i> Hora: ${reserva.hora}<br>
                                    <i class="fas fa-dollar-sign"></i> Precio: $${reserva.servicio_precio}
                                </small>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button class="btn btn-warning btn-sm" onclick="barberiaApp.mostrarFormularioTestimonio(${reserva.id})">
                                <i class="fas fa-star"></i> Dejar Testimonio
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    mostrarFormularioTestimonio(reservaId) {
        // Crear modal para testimonio
        const modalHTML = `
            <div class="modal fade" id="testimonioModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Dejar Testimonio</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="testimonio-modal-form">
                                <input type="hidden" name="reserva_id" value="${reservaId}">
                                <div class="mb-3">
                                    <label class="form-label">Calificación</label>
                                    <div class="rating-stars mb-2">
                                        ${[1,2,3,4,5].map(i => 
                                            `<span class="star" data-rating="${i}">★</span>`
                                        ).join('')}
                                    </div>
                                    <small class="text-muted">Selecciona de 1 a 5 estrellas</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tu Experiencia</label>
                                    <textarea name="comentario" class="form-control" rows="4" 
                                              placeholder="Comparte tu experiencia con el servicio... (mínimo 10 caracteres)" 
                                              required></textarea>
                                    <div class="form-text">Tu testimonio ayudará a otros clientes a elegir nuestros servicios.</div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-warning" onclick="barberiaApp.enviarTestimonio()">
                                <i class="fas fa-paper-plane"></i> Enviar Testimonio
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Agregar modal al DOM si no existe
        let modal = document.getElementById('testimonioModal');
        if (!modal) {
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            this.setupRatingStars(); // Re-configurar estrellas
        }

        // Mostrar modal
        const testimonioModal = new bootstrap.Modal(document.getElementById('testimonioModal'));
        testimonioModal.show();
    }

    setupRatingStars() {
        // Configurar comportamiento de las estrellas
        document.querySelectorAll('.rating-stars .star').forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                const container = this.closest('.rating-stars');
                
                // Remover clases activas
                container.querySelectorAll('.star').forEach(s => {
                    s.classList.remove('active');
                });
                
                // Activar estrellas hasta la seleccionada
                container.querySelectorAll('.star').forEach(s => {
                    if (parseInt(s.getAttribute('data-rating')) <= rating) {
                        s.classList.add('active');
                    }
                });
            });
        });
    }

    async enviarTestimonio() {
        const form = document.getElementById('testimonio-modal-form');
        const formData = new FormData(form);
        
        const reservaId = formData.get('reserva_id');
        const calificacion = document.querySelector('.rating-stars .star.active')?.getAttribute('data-rating');
        const comentario = formData.get('comentario');

        if (!calificacion) {
            this.showError('Por favor selecciona una calificación');
            return;
        }

        if (!comentario || comentario.length < 10) {
            this.showError('El comentario debe tener al menos 10 caracteres');
            return;
        }

        try {
            this.showLoading(true);
            const response = await this.apiCall(`reservas/${reservaId}/calificar`, {
                method: 'PUT',
                body: JSON.stringify({
                    calificacion: parseInt(calificacion),
                    comentario_calificacion: comentario
                })
            });

            if (response.success) {
                this.showSuccess('¡Gracias por tu testimonio!');
                
                // Cerrar modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('testimonioModal'));
                modal.hide();
                
                // Recargar listas
                this.loadReservasSinCalificar();
                this.loadMisTestimonios();
                this.loadTestimonios(); // Recargar testimonios en la página principal
                this.loadEstadoTestimonios(); // NUEVO: Actualizar estado en dashboard
            } else {
                this.showError(response.message);
            }
        } catch (error) {
            console.error('Error enviando testimonio:', error);
            this.showError('Error al enviar testimonio');
        } finally {
            this.showLoading(false);
        }
    }

    async loadMisTestimonios() {
        try {
            const container = document.getElementById('mis-testimonios');
            if (!container) return;

            const response = await this.apiCall('mis-reservas');
            const testimonios = response.data.filter(r => 
                r.calificacion && r.comentario_calificacion
            );

            if (testimonios.length > 0) {
                container.innerHTML = this.createMisTestimoniosList(testimonios);
            } else {
                container.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-comment fa-3x text-muted mb-3"></i>
                        <p>Aún no has dejado testimonios</p>
                        <small class="text-muted">Tus testimonios aparecerán aquí</small>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error cargando mis testimonios:', error);
        }
    }

    createMisTestimoniosList(testimonios) {
        return `
            <div class="row">
                ${testimonios.map(testimonio => `
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="card-title mb-1">${testimonio.servicio_nombre}</h6>
                                        <small class="text-muted">Con ${testimonio.barbero_nombre}</small>
                                    </div>
                                    <div class="text-warning">
                                        ${this.generateStars(testimonio.calificacion)}
                                    </div>
                                </div>
                                <p class="card-text">"${testimonio.comentario_calificacion}"</p>
                                <div class="mt-auto">
                                    <small class="text-muted">
                                        ${this.formatDate(testimonio.fecha)} a las ${testimonio.hora}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('')}
            </div>
        `;
    }

    async handleTestimonio(event) {
        event.preventDefault();
        
        const formData = {
            calificacion: document.querySelector('input[name="calificacion"]:checked')?.value,
            comentario: document.getElementById('comentario-testimonio').value,
            servicio_id: document.getElementById('servicio-testimonio').value,
            barbero_id: document.getElementById('barbero-testimonio').value
        };

        if (!formData.calificacion || !formData.comentario || !formData.servicio_id) {
            this.showError('Por favor completa todos los campos requeridos');
            return;
        }

        if (formData.comentario.length < 10) {
            this.showError('El comentario debe tener al menos 10 caracteres');
            return;
        }

        try {
            this.showLoading(true);
            const response = await this.apiCall('crear-testimonio', {
                method: 'POST',
                body: JSON.stringify(formData)
            });

            if (response.success) {
                this.showSuccess('¡Testimonio enviado exitosamente!');
                document.getElementById('testimonio-form').reset();
                this.loadTestimonios(); // Recargar testimonios en la página principal
                this.loadEstadoTestimonios(); // NUEVO: Actualizar estado en dashboard
            } else {
                this.showError(response.message);
            }
        } catch (error) {
            console.error('Error:', error);
            this.showError('Error al enviar testimonio');
        } finally {
            this.showLoading(false);
        }
    }

    // 🕐 MÉTODOS PARA VERIFICACIÓN DE DISPONIBILIDAD
    async verificarDisponibilidad(barberoId, fecha, hora, duracion) {
    console.log('🔍 DEBUG Disponibilidad - Input:', { barberoId, fecha, hora, duracion });

    try {
        const response = await this.apiCall('verificar-disponibilidad', {
            method: 'POST',
            body: JSON.stringify({
                barbero_id: barberoId,
                fecha: fecha,
                hora: hora,
                duracion: duracion
            })
        });

        console.log('📊 DEBUG Disponibilidad - Respuesta completa:', response);

        // 🔧 Normalizar salida según estructura real del backend
        const disponible = response?.data?.disponible === true;
        const razon = response?.data?.razon || null;
        const hora_normalizada = response?.data?.hora_normalizada || null;
        const mensaje = response?.message || '';

        return {
            disponible,
            razon,
            hora_normalizada,
            message: mensaje
        };

    } catch (error) {
        console.error('❌ DEBUG Disponibilidad - Error:', error);
        return { 
            disponible: false, 
            razon: 'error',
            message: error.message 
        };
    }
}

    // NUEVO: Método para obtener barberos disponibles por fecha/hora
    async obtenerBarberosDisponibles(fecha, hora) {
        try {
            const response = await this.apiCall('barberos-disponibles', {
                method: 'POST',
                body: JSON.stringify({
                    fecha: fecha,
                    hora: hora
                })
            });
            
            return response.data || [];
        } catch (error) {
            console.error('Error obteniendo barberos disponibles:', error);
            return [];
        }
    }

    // NUEVO: Método para actualizar barberos disponibles en tiempo real
    async actualizarBarberosDisponibles(fecha, hora) {
        try {
            console.log('🔄 Actualizando barberos disponibles:', { fecha, hora });
            
            const barberosDisponibles = await this.obtenerBarberosDisponibles(fecha, hora);
            const barberoSelect = document.getElementById('barbero-select');
            
            if (barberoSelect && barberosDisponibles.length > 0) {
                // Guardar el barbero seleccionado actualmente
                const barberoSeleccionado = barberoSelect.value;
                
                // Actualizar opciones
                barberoSelect.innerHTML = '<option value="">Seleccionar barbero...</option>' +
                    barberosDisponibles.map(barbero => 
                        `<option value="${barbero.id}" ${barbero.id == barberoSeleccionado ? 'selected' : ''}>
                            ${barbero.nombre} - ${barbero.tipo_horario || 'Disponible'}
                        </option>`
                    ).join('');
                
                console.log('✅ Barberos disponibles actualizados:', barberosDisponibles.length);
            }
        } catch (error) {
            console.error('❌ Error actualizando barberos disponibles:', error);
        }
    }

    setupRealTimeValidation() {
        const fechaInput = document.getElementById('fecha');
        const horaInput = document.getElementById('hora');
        const barberoSelect = document.getElementById('barbero-select');
        const servicioSelect = document.getElementById('servicio-select');
        
        if (fechaInput && horaInput && barberoSelect && servicioSelect) {
            const validateAvailability = async () => {
                const barberoId = barberoSelect.value;
                const fecha = fechaInput.value;
                const hora = horaInput.value;
                const servicioSeleccionado = servicioSelect.options[servicioSelect.selectedIndex];
                const duracion = servicioSeleccionado.getAttribute('data-duracion');
                
                console.log('🔄 Validando disponibilidad en tiempo real:', {
                    barberoId, fecha, hora, duracion
                });
                
                // Actualizar lista de barberos disponibles
                if (fecha && hora) {
                    await this.actualizarBarberosDisponibles(fecha, hora);
                }
                
                if (barberoId && fecha && hora && duracion) {
                    const disponibilidad = await this.verificarDisponibilidad(barberoId, fecha, hora, duracion);
                    this.mostrarEstadoDisponibilidad(disponibilidad);
                }
            };
            
            fechaInput.addEventListener('change', validateAvailability);
            horaInput.addEventListener('change', validateAvailability);
            barberoSelect.addEventListener('change', validateAvailability);
            servicioSelect.addEventListener('change', validateAvailability);
            
            // Validar inicialmente si hay valores
            setTimeout(validateAvailability, 1000);
        }
    }

    mostrarEstadoDisponibilidad(disponibilidad) {
        let mensajeDiv = document.getElementById('disponibilidad-mensaje');
        if (!mensajeDiv) {
            mensajeDiv = document.createElement('div');
            mensajeDiv.id = 'disponibilidad-mensaje';
            document.getElementById('reserva-form').appendChild(mensajeDiv);
        }
        
        let mensaje = '';
        let tipo = 'success';
        let icono = 'check-circle';
        
        if (disponibilidad.disponible) {
            mensaje = '✅ Horario disponible para reserva';
            tipo = 'success';
            icono = 'check-circle';
        } else {
            switch(disponibilidad.razon) {
                case 'fuera_horario':
                    mensaje = '❌ Fuera del horario laboral (9:00 AM - 8:00 PM)';
                    break;
                case 'reserva_existente':
                    mensaje = '❌ Este horario ya está reservado. Por favor selecciona otro horario.';
                    break;
                case 'formato_hora_invalido':
                    mensaje = '❌ Formato de hora inválido. Usa formato HH:MM (ej: 14:30)';
                    break;
                case 'fuera_horario_laboral':
                    mensaje = '❌ El barbero no trabaja en este horario';
                    break;
                case 'dia_especial':
                    mensaje = '❌ El barbero no está disponible en esta fecha';
                    break;
                case 'no_disponible':
                    mensaje = '❌ El barbero no está disponible en este horario';
                    break;
                case 'error':
                    mensaje = '❌ Error al verificar disponibilidad. Intenta nuevamente.';
                    break;
                default:
                    mensaje = '❌ Horario no disponible';
            }
            tipo = 'danger';
            icono = 'exclamation-circle';
        }
        
        mensajeDiv.innerHTML = `
            <div class="alert alert-${tipo} mt-3">
                <i class="fas fa-${icono}"></i>
                ${mensaje}
                ${disponibilidad.hora_normalizada ? 
                    `<br><small>Hora normalizada: ${disponibilidad.hora_normalizada}</small>` : ''}
            </div>
        `;
    }

    // 🧭 CONFIGURACIÓN DE NAVEGACIÓN MEJORADA (mantener igual)
    setupNavigation() {
        const user = this.getCurrentUser();
        const userMenu = document.getElementById('user-menu');
        const loginBtn = document.getElementById('login-btn');
        
        console.log('Usuario en navegación:', user);
        
        if (user && user.nombre) {
            if (loginBtn) loginBtn.style.display = 'none';
            if (userMenu) {
                userMenu.style.display = 'block';
                userMenu.innerHTML = `
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> ${user.nombre}
                        </a>
                        <ul class="dropdown-menu">
                            <li><span class="dropdown-item-text">
                                <small class="text-muted">Rol: ${this.getRoleText(user.rol)}</small>
                            </span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="${this.getDashboardLink(user.rol)}">
                                    <i class="fas fa-tachometer-alt"></i> Mi Panel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" onclick="barberiaApp.logout()">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                `;
            }

            const reservaLoginMessage = document.getElementById('reserva-login-message');
            if (reservaLoginMessage) {
                reservaLoginMessage.innerHTML = `
                    <small class="text-success">
                        <i class="fas fa-check-circle"></i> Conectado como ${user.nombre}
                        <br><small>(${this.getRoleText(user.rol)})</small>
                    </small>
                `;
            }
        } else {
            if (loginBtn) loginBtn.style.display = 'block';
            if (userMenu) {
                userMenu.style.display = 'none';
                userMenu.innerHTML = '';
            }
            
            const reservaLoginMessage = document.getElementById('reserva-login-message');
            if (reservaLoginMessage) {
                reservaLoginMessage.innerHTML = 'Para reservar necesitas <a href="pages/login.php">iniciar sesión</a>';
            }
        }
    }

    async logout() {
    try {
        if (!confirm('¿Estás seguro de que deseas cerrar sesión?')) {
            return;
        }

        // Limpiar almacenamiento local
        localStorage.removeItem('currentUser');
        sessionStorage.removeItem('currentUser');
        
        // Hacer llamada al API para logout
        try {
            await this.apiCall('logout', {
                method: 'GET'
            });
        } catch (error) {
            console.log('Logout API call failed, continuing with client-side logout');
        }
        
        // Redirigir al logout.php que maneja la sesión del servidor
        window.location.href = 'pages/logout.php';
        
    } catch (error) {
        console.error('Error al cerrar sesión:', error);
        // Forzar redirección incluso si hay error
        window.location.href = 'pages/logout.php';
    }
}

    // 🎯 OBTENER ENLACE DEL DASHBOARD SEGÚN ROL (mantener igual)
    getDashboardLink(rol) {
        const links = {
            'admin': 'admin/dashboard.php',
            'barbero': 'barbero/dashboard.php',
            'cliente': 'cliente/dashboard.php'
        };
        return links[rol] || 'index.php';
    }

    getRoleText(rol) {
        const roles = {
            'admin': 'Administrador',
            'barbero': 'Barbero',
            'cliente': 'Cliente'
        };
        return roles[rol] || rol;
    }

    // ✅ CORREGIDO: Obtener usuario sincronizado con PHP
    getCurrentUser() {
        try {
            // 1. Verificar si hay sesión PHP sincronizada
            if (window.PHP_SESSION && window.PHP_SESSION.user) {
                console.log('✅ Usuario obtenido de PHP session:', window.PHP_SESSION.user);
                return window.PHP_SESSION.user;
            }
            
            // 2. Fallback a storage local (para compatibilidad)
            const userData = localStorage.getItem('currentUser') || sessionStorage.getItem('currentUser');
            if (userData) {
                const user = JSON.parse(userData);
                console.log('🔹 Usuario obtenido del storage:', user);
                return user;
            }
            
            console.log('❌ No hay usuario autenticado');
            return null;
        } catch (error) {
            console.error('Error al obtener usuario:', error);
            return null;
        }
    }

    // 🛎 MÉTODOS PARA CARGAR DATOS (mantener igual)
    async loadServicios() {
        try {
            const response = await this.apiCall('servicios-activos');
            this.displayServicios(response.data);
            this.populateServicioSelect(response.data);
        } catch (error) {
            console.error('Error cargando servicios:', error);
            this.showError('Error cargando servicios. Por favor, recarga la página.');
        }
    }

    async loadBarberos() {
        try {
            const response = await this.apiCall('barberos');
            this.populateBarberoSelect(response.data);
        } catch (error) {
            console.error('Error cargando barberos:', error);
        }
    }

    async loadTestimonios() {
        try {
            const response = await this.apiCall('testimonios');
            this.displayTestimonios(response.data);
        } catch (error) {
            console.error('Error cargando testimonios:', error);
        }
    }

    async loadBarberTeam() {
        try {
            const response = await this.apiCall('barberos');
            if (response.success) {
                this.displayBarberTeam(response.data);
            }
        } catch (error) {
            console.error('Error cargando equipo:', error);
        }
    }

    // 🎠 MÉTODOS PARA EL CARRUSEL DE SERVICIOS (mantener igual)
    displayServicios(servicios) {
        const container = document.getElementById('servicios-container');
        if (!container) return;

        if (!servicios || servicios.length === 0) {
            container.innerHTML = `
                <div class="col-12 text-center py-4">
                    <i class="fas fa-scissors fa-3x text-muted mb-3"></i>
                    <p>No hay servicios disponibles en este momento</p>
                    <small class="text-muted">Por favor, intenta más tarde</small>
                </div>
            `;
            return;
        }

        container.innerHTML = this.createServicesCarousel(servicios);
        
        setTimeout(() => {
            this.initializeCarousel();
        }, 100);
    }

    createServicesCarousel(servicios) {
        const serviceGroups = [];
        for (let i = 0; i < servicios.length; i += 3) {
            serviceGroups.push(servicios.slice(i, i + 3));
        }

        const indicators = serviceGroups.map((_, index) => `
            <button type="button" data-bs-target="#servicesCarousel" 
                    data-bs-slide-to="${index}" 
                    class="${index === 0 ? 'active' : ''}" 
                    aria-label="Slide ${index + 1}">
            </button>
        `).join('');

        const slides = serviceGroups.map((group, index) => `
            <div class="carousel-item ${index === 0 ? 'active' : ''}">
                <div class="row justify-content-center">
                    ${group.map(servicio => this.createServiceCard(servicio)).join('')}
                </div>
            </div>
        `).join('');

        return `
            <div class="services-carousel">
                <div id="servicesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-indicators">
                        ${indicators}
                    </div>
                    <div class="carousel-inner">
                        ${slides}
                    </div>
                    <button class="carousel-control-prev" type="button" 
                            data-bs-target="#servicesCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" 
                            data-bs-target="#servicesCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                </div>
            </div>
        `;
    }

    createServiceCard(servicio) {
        const imageUrl = this.getServiceImage(servicio.id);
        const shortDescription = this.truncateDescription(servicio.descripcion, 120);
        
        return `
            <div class="col-md-4">
                <div class="card carousel-service-card">
                    <div class="service-image" style="background-image: url('${imageUrl}')">
                        <div class="service-overlay"></div>
                    </div>
                    <div class="service-content">
                        <h5 class="service-title">${servicio.nombre}</h5>
                        <p class="service-description">${shortDescription}</p>
                        <div class="service-details">
                            <div class="service-price">$${servicio.precio}</div>
                            <div class="service-duration">
                                <i class="fas fa-clock"></i> ${servicio.duracion} min
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    getServiceImage(serviceId) {
        // Imágenes de servicios de barbería (Unsplash)
        const serviceImages = {
            1: 'https://images.unsplash.com/photo-1599351431202-1e0f0137899a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            2: 'https://images.unsplash.com/photo-1622286342621-4bd786c5887d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            3: 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            4: 'https://images.unsplash.com/photo-1512486130939-2c4f79935e4f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            5: 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            6: 'https://images.unsplash.com/photo-1596704013708-5d7e4c7aad33?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            7: 'https://images.unsplash.com/photo-1605497788044-5a32b0a64f37?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            8: 'https://images.unsplash.com/photo-1562322140-8baeececf3df?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            9: 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            10: 'https://images.unsplash.com/photo-1595078475328-1ab05d0a6a0e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            11: 'https://images.unsplash.com/photo-1600948836101-f9ffda59de50?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            12: 'https://images.unsplash.com/photo-1599351431202-1e0f0137899a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            13: 'https://images.unsplash.com/photo-1622286342621-4bd786c5887d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            14: 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            15: 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
        };
        
        return serviceImages[serviceId] || 'https://images.unsplash.com/photo-1599351431202-1e0f0137899a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
    }

    truncateDescription(description, maxLength) {
        if (!description) return 'Servicio profesional de barbería con atención personalizada.';
        
        if (description.length <= maxLength) return description;
        
        return description.substring(0, maxLength) + '...';
    }

    initializeCarousel() {
        const carousel = document.getElementById('servicesCarousel');
        if (carousel) {
            console.log('Carrusel de servicios inicializado');
            
            carousel.addEventListener('mouseenter', () => {
                const bsCarousel = bootstrap.Carousel.getInstance(carousel);
                if (bsCarousel) {
                    bsCarousel.pause();
                }
            });
            
            carousel.addEventListener('mouseleave', () => {
                const bsCarousel = bootstrap.Carousel.getInstance(carousel);
                if (bsCarousel) {
                    bsCarousel.cycle();
                }
            });
        }
    }

    // 🎨 MÉTODOS PARA MOSTRAR DATOS EN UI
    displayTestimonios(testimonios) {
        const container = document.getElementById('testimonios-container');
        if (!container) return;

        if (!testimonios || testimonios.length === 0) {
            container.innerHTML = `
                <div class="col-12 text-center py-4">
                    <i class="fas fa-star fa-3x text-muted mb-3"></i>
                    <p>No hay testimonios aún</p>
                    <small class="text-muted">Sé el primero en dejar tu opinión</small>
                </div>
            `;
            return;
        }

        const testimoniosMostrar = testimonios.slice(0, 6);
        
        container.innerHTML = testimoniosMostrar.map(testimonio => `
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card testimonial-card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            ${this.generateStars(testimonio.calificacion)}
                            <span class="ms-2 text-muted">${this.formatDate(testimonio.created_at)}</span>
                        </div>
                        <p class="card-text">"${testimonio.comentario_calificacion}"</p>
                        <div class="mt-auto">
                            <small class="text-muted">- ${testimonio.cliente_nombre}</small>
                            <br>
                            <small class="text-primary">${testimonio.servicio_nombre}</small>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }

    displayBarberTeam(barberos) {
        const container = document.getElementById('equipo-barberos');
        if (!container) return;
        
        if (!barberos || barberos.length === 0) {
            container.innerHTML = `
                <div class="col-12 text-center py-4">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <p>No hay barberos disponibles</p>
                </div>
            `;
            return;
        }

        container.innerHTML = barberos.map(barbero => `
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-user-circle fa-4x text-warning"></i>
                        </div>
                        <h5 class="card-title">${barbero.nombre}</h5>
                        <p class="text-muted">Barbero Profesional</p>
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fas fa-envelope"></i> ${barbero.email}<br>
                                <i class="fas fa-phone"></i> ${barbero.telefono || 'No disponible'}
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        `).join('');
    }

    populateServicioSelect(servicios) {
        const select = document.getElementById('servicio-select');
        if (select) {
            select.innerHTML = '<option value="">Seleccionar servicio...</option>' +
                servicios.map(servicio => 
                    `<option value="${servicio.id}" data-duracion="${servicio.duracion}">
                        ${servicio.nombre} - $${servicio.precio} (${servicio.duracion}min)
                    </option>`
                ).join('');
        }
    }

    populateBarberoSelect(barberos) {
        const select = document.getElementById('barbero-select');
        if (select) {
            select.innerHTML = '<option value="">Seleccionar barbero...</option>' +
                barberos.map(barbero => 
                    `<option value="${barbero.id}">${barbero.nombre}</option>`
                ).join('');
        }
    }

    async handleReserva(event) {
    event.preventDefault();
    
    const usuarioLogueado = this.getCurrentUser();
    if (!usuarioLogueado) {
        this.showError('Por favor, inicia sesión para realizar una reserva.');
        setTimeout(() => {
            window.location.href = 'pages/login.php';
        }, 2000);
        return;
    }

    // 🔧 CORRECCIÓN: Obtener y normalizar la hora del input
    let horaInput = document.getElementById('hora').value;
    
    // Si la hora viene en formato 12h (como "10:00 a. m."), convertir a 24h
    if (horaInput.includes('a. m.') || horaInput.includes('p. m.')) {
        // Convertir formato 12h a 24h
        const [time, modifier] = horaInput.split(' ');
        let [hours, minutes] = time.split(':');
        
        hours = parseInt(hours);
        minutes = parseInt(minutes) || 0;
        
        if (modifier === 'p. m.' && hours < 12) {
            hours = hours + 12;
        } else if (modifier === 'a. m.' && hours == 12) {
            hours = 0;
        }
        
        // Formatear a HH:MM
        horaInput = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
        
        console.log('🕐 DEBUG - Hora convertida:', horaInput);
    }

    const formData = {
        cliente_id: usuarioLogueado.id,
        barbero_id: document.getElementById('barbero-select').value,
        servicio_id: document.getElementById('servicio-select').value,
        fecha: document.getElementById('fecha').value,
        hora: horaInput, // Usar la hora convertida
        notas: document.getElementById('notas').value
    };

    // ✅ DEBUG: Mostrar datos antes de enviar
    console.log('📤 DEBUG handleReserva - Datos a enviar:', formData);

    if (!formData.barbero_id || !formData.servicio_id || !formData.fecha || !formData.hora) {
        this.showError('Por favor completa todos los campos requeridos');
        return;
    }

    const selectedDate = new Date(formData.fecha);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        this.showError('No puedes reservar en fechas pasadas');
        return;
    }

    const horaReserva = parseInt(formData.hora.split(':')[0]);
    if (horaReserva < 9 || horaReserva > 20) {
        this.showError('El horario de atención es de 9:00 AM a 8:00 PM');
        return;
    }

    const servicioSelect = document.getElementById('servicio-select');
    const servicioSeleccionado = servicioSelect.options[servicioSelect.selectedIndex];
    const duracionServicio = servicioSeleccionado.getAttribute('data-duracion');
    
    // ✅ DEBUG: Antes de verificar disponibilidad
    console.log('🔍 DEBUG - Verificando disponibilidad con:', {
        barbero: formData.barbero_id,
        fecha: formData.fecha,
        hora: formData.hora,
        duracion: duracionServicio
    });
    
    const disponibilidad = await this.verificarDisponibilidad(
        formData.barbero_id,
        formData.fecha,
        formData.hora,
        duracionServicio
    );
    
    // ✅ DEBUG: Resultado de disponibilidad
    console.log('📋 DEBUG - Resultado disponibilidad:', disponibilidad);
    
    if (disponibilidad.disponible !== true) {
        let mensajeError = '';
        switch(disponibilidad.razon) {
            case 'fuera_horario':
                mensajeError = 'El barbero no trabaja en este horario. Por favor selecciona otro horario.';
                break;
            case 'dia_especial':
                mensajeError = 'El barbero no está disponible en esta fecha.';
                break;
            case 'reserva_existente':
                mensajeError = 'Este horario ya está reservado. Por favor selecciona otro horario.';
                break;
            case 'no_disponible':
                mensajeError = 'El barbero no está disponible en este horario.';
                break;
            case 'formato_hora_invalido':
                mensajeError = 'Formato de hora inválido. Por favor selecciona una hora válida.';
                break;
            default:
                mensajeError = 'El barbero no está disponible en este horario.';
        }
        this.showError(mensajeError);
        return;
    }

    try {
        this.showLoading(true);
        const response = await this.apiCall('reservas', {
            method: 'POST',
            body: JSON.stringify(formData)
        });

        if (response.success) {
            this.showSuccess('¡Reserva creada exitosamente! Te esperamos en la barbería.');
            document.getElementById('reserva-form').reset();
            
            const mensajeDiv = document.getElementById('disponibilidad-mensaje');
            if (mensajeDiv) mensajeDiv.innerHTML = '';
            
            setTimeout(() => {
                const user = this.getCurrentUser();
                if (user && user.rol === 'cliente') {
                    window.location.href = this.getDashboardLink(user.rol);
                }
            }, 2000);
        } else {
            this.showError(response.message || 'Error al crear reserva');
        }
    } catch (error) {
        console.error('Error:', error);
        this.showError('Error de conexión. Por favor, intenta nuevamente.');
    } finally {
        this.showLoading(false);
    }
}

    // ✅ CORREGIDO: API Call con credenciales para mantener sesión PHP
    async apiCall(endpoint, options = {}) {
        // Usar parámetro GET en lugar de path en la URL
        const url = `${this.apiBase}?path=${encodeURIComponent(endpoint)}`;
        
        console.log(`🔄 API Call: ${endpoint}`, url); // Debug
        
        const fetchOptions = Object.assign({}, options);
        
        // ✅ INCLUIR CREDENCIALES para mantener sesión PHP
        fetchOptions.credentials = 'include';
        
        // Configurar body y headers para JSON
        if (fetchOptions.body && typeof fetchOptions.body === 'object') {
            fetchOptions.body = JSON.stringify(fetchOptions.body);
            fetchOptions.headers = {
                'Content-Type': 'application/json',
                ...fetchOptions.headers
            };
        }

        if (!fetchOptions.method) {
            fetchOptions.method = fetchOptions.body ? 'POST' : 'GET';
        }

        try {
            const resp = await fetch(url, fetchOptions);
            
            if (!resp.ok) {
                const text = await resp.text().catch(() => '');
                throw new Error(`HTTP ${resp.status}: ${resp.statusText} - ${text}`);
            }

            const contentType = resp.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                return await resp.json();
            } else {
                const text = await resp.text();
                try { 
                    return JSON.parse(text); 
                } catch { 
                    return { success: true, data: text }; 
                }
            }
        } catch (error) {
            console.error(`❌ API Error (${endpoint}):`, error);
            this.showError(`Error de conexión: ${error.message}`);
            throw error;
        }
    }

    // ⭐ MÉTODOS AUXILIARES
    generateStars(rating) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += `<i class="fas fa-star ${i <= rating ? 'text-warning' : 'text-light'}"></i>`;
        }
        return stars;
    }

    formatDate(dateString) {
        try {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('es-ES', options);
        } catch (error) {
            return 'Fecha no disponible';
        }
    }

    // 🔄 MANEJO DE LOADING STATES (mantener igual)
    showLoading(state = true) {
        let loader = document.getElementById('global-loader');
        
        if (state && !loader) {
            loader = this.createLoader();
        }
        
        if (loader) {
            loader.style.display = state ? 'flex' : 'none';
        }
    }

    createLoader() {
        const loader = document.createElement('div');
        loader.id = 'global-loader';
        loader.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            color: white;
        `;
        loader.innerHTML = `
            <div class="spinner-border text-warning" style="width: 3rem; height: 3rem;"></div>
            <p class="mt-3">Procesando...</p>
        `;
        document.body.appendChild(loader);
        return loader;
    }

    // 💬 SISTEMA DE NOTIFICACIONES (mantener igual)
    showError(message) {
        this.showNotification(message, 'danger', 'exclamation-triangle');
    }

    showSuccess(message) {
        this.showNotification(message, 'success', 'check-circle');
    }

    showWarning(message) {
        this.showNotification(message, 'warning', 'exclamation-circle');
    }

    showNotification(message, type, icon = 'info-circle') {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${icon} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        const toastContainer = document.getElementById('toast-container') || this.createToastContainer();
        toastContainer.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast, { delay: 5000 });
        bsToast.show();
        
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }

    // ✅ CORREGIDO: Verificación mejorada de autenticación
    checkAuthStatus() {
        const user = this.getCurrentUser();
        const status = user ? 'Logueado' : 'No logueado';
        console.log('🔐 Estado de autenticación:', status, user);
        
        this.setupNavigation();
        
        // Redirigir si está logueado y en páginas de login/registro
        if (user && this.isAuthPage()) {
            setTimeout(() => {
                window.location.href = this.getDashboardLink(user.rol);
            }, 1000);
        }
    }

    // ✅ NUEVO: Verificar si está en página de autenticación
    isAuthPage() {
        const currentPath = window.location.pathname;
        return currentPath.includes('login.php') || 
               currentPath.includes('registro.php') ||
               currentPath.includes('register.php');
    }
}

// Hacer global para los eventos onclick
const barberiaApp = new BarberiaApp();

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    console.log('Barbería Moderna - Sistema inicializado');
    
    // Agregar estilos para el sistema de testimonios
    const style = document.createElement('style');
    style.textContent = `
        .rating-stars {
            display: flex;
            gap: 5px;
        }
        .rating-stars .star {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }
        .rating-stars .star:hover,
        .rating-stars .star.active {
            color: #ffc107;
        }
        .rating-stars .star:hover ~ .star {
            color: #ddd;
        }
        .testimonio-card {
            border-left: 4px solid #ffc107;
            transition: transform 0.2s;
        }
        .testimonio-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    `;
    document.head.appendChild(style);
    
    window.addEventListener('error', (event) => {
        console.error('Error global:', event.error);
    });
    
    window.addEventListener('unhandledrejection', (event) => {
        console.error('Promise rechazada no manejada:', event.reason);
    });
});

// Función global para verificar autenticación
function checkAuthentication() {
    return barberiaApp.getCurrentUser();
}

// Función global para redirigir al login
function redirectToLogin() {
    window.location.href = 'pages/login.php';
}