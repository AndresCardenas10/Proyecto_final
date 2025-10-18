<?php

// Archivo: barberia/api.php  (al principio del archivo, antes de cualquier output)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Iniciar sesión al inicio del archivo
session_start();
?>
<script>
window.PHP_SESSION = <?php 
    echo json_encode([
        'user' => $_SESSION['user'] ?? null,
        'isLoggedIn' => isset($_SESSION['user'])
    ]); 
?>;
</script>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbería Moderna - Corte Clásico & Estilo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/carousel.css">
    <style>
        :root {
            --primary-color: #d4af37;
            --dark-color: #1a1a1a;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff;
        }
        
        .navbar-brand {
            font-weight: bold;
            color: var(--primary-color) !important;
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0;
            text-align: center;
        }
        
        .service-card {
            border: none;
            transition: transform 0.3s ease;
            margin-bottom: 20px;
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .testimonial-card {
            background: var(--light-color);
            border-left: 4px solid var(--primary-color);
            height: 100%;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        #user-menu {
            display: none;
        }
        
        .user-welcome {
            color: #d4af37;
            font-weight: 500;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-cut"></i> Barbería Moderna
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reservas">Reservas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonios">Testimonios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                    
                    <!-- Menú de usuario -->
                    <li class="nav-item" id="user-menu-container">
                        <?php if (isset($_SESSION['user'])): ?>
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle user-welcome" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle"></i> Hola, <?= htmlspecialchars($_SESSION['user']['nombre']) ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <?php if ($_SESSION['user']['rol'] === 'cliente'): ?>
                                        <li><a class="dropdown-item" href="cliente/dashboard.php">
                                            <i class="fas fa-tachometer-alt"></i> Mi Panel
                                        </a></li>
                                        <!-- NUEVO: Enlace a testimonios -->
                                        <li><a class="dropdown-item" href="cliente/testimonios.php">
                                            <i class="fas fa-star"></i> Mis Testimonios
                                        </a></li>
                                    <?php elseif ($_SESSION['user']['rol'] === 'barbero'): ?>
                                        <li><a class="dropdown-item" href="barbero/dashboard.php">
                                            <i class="fas fa-tachometer-alt"></i> Panel Barbero
                                        </a></li>
                                    <?php elseif ($_SESSION['user']['rol'] === 'admin'): ?>
                                        <li><a class="dropdown-item" href="admin/dashboard.php">
                                            <i class="fas fa-tachometer-alt"></i> Panel Admin
                                        </a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="pages/logout.php">
                                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                    </a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a class="nav-link btn btn-outline-warning btn-sm ms-2" href="pages/login.php" id="login-btn">
                                <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Estilo que Define tu Personalidad</h1>
            <p class="lead mb-4">Expertos en cortes clásicos y modernos. Más de 10 años de experiencia en el cuidado masculino.</p>
            
            <?php if (isset($_SESSION['user'])): ?>
                <?php if ($_SESSION['user']['rol'] === 'cliente'): ?>
                    <a href="cliente/dashboard.php" class="btn btn-warning btn-lg me-3">
                        <i class="fas fa-tachometer-alt"></i> Ir a Mi Panel
                    </a>
                    <a href="cliente/testimonios.php" class="btn btn-outline-light btn-lg me-3">
                        <i class="fas fa-star"></i> Dejar Testimonio
                    </a>
                <?php else: ?>
                    <a href="<?= $_SESSION['user']['rol'] ?>/dashboard.php" class="btn btn-warning btn-lg me-3">
                        <i class="fas fa-tachometer-alt"></i> Ir al Panel
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="#reservas" class="btn btn-warning btn-lg me-3">
                    <i class="fas fa-calendar-check"></i> Reservar Cita
                </a>
            <?php endif; ?>
            
            <a href="#servicios" class="btn btn-outline-light btn-lg">
                <i class="fas fa-scissors"></i> Ver Servicios
            </a>
        </div>
    </section>
    
    <!-- About Section -->
    <section id="sobre-nosotros" class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">Más de 10 Años de Tradición y Estilo</h2>
                    <p class="lead mb-4">
                        En <strong>Barbería Moderna</strong> combinamos las técnicas clásicas de la barbería tradicional 
                        con las últimas tendencias en cuidado masculino. Nuestro compromiso es ofrecerte una experiencia 
                        única que va más allá de un simple corte de cabello.
                    </p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-award text-warning fa-2x me-3"></i>
                                <div>
                                    <h5 class="mb-1">Expertos Certificados</h5>
                                    <p class="text-muted mb-0">Barberos con años de experiencia</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-star text-warning fa-2x me-3"></i>
                                <div>
                                    <h5 class="mb-1">Calidad Premium</h5>
                                    <p class="text-muted mb-0">Productos de primera calidad</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-clock text-warning fa-2x me-3"></i>
                                <div>
                                    <h5 class="mb-1">Puntualidad</h5>
                                    <p class="text-muted mb-0">Respetamos tu tiempo</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-users text-warning fa-2x me-3"></i>
                                <div>
                                    <h5 class="mb-1">Comunidad</h5>
                                    <p class="text-muted mb-0">Más de 500 clientes satisfechos</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-6 mb-4">
                            <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                 class="img-fluid rounded shadow" alt="Barbería interior">
                        </div>
                        <div class="col-6 mt-4">
                            <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                 class="img-fluid rounded shadow" alt="Trabajo de barbería">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nuestro Equipo -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Conoce a Nuestro Equipo</h2>
                <p class="lead">Barberos profesionales apasionados por su trabajo</p>
            </div>
            <div class="row" id="equipo-barberos">
                <!-- El equipo se cargará dinámicamente -->
                <div class="col-12 text-center">
                    <div class="spinner-border text-warning" role="status">
                        <span class="visually-hidden">Cargando equipo...</span>
                    </div>
                    <p class="mt-2">Cargando nuestro equipo...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stat-number" id="total-clientes">500+</div>
                    <p>Clientes Satisfechos</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number" id="total-servicios">11</div>
                    <p>Servicios Profesionales</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number" id="total-barberos">3</div>
                    <p>Barberos Expertos</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number" id="anos-experiencia">10+</div>
                    <p>Años de Experiencia</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="servicios" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Nuestros Servicios</h2>
                <p class="lead text-muted">Descubre nuestra gama completa de servicios profesionales</p>
            </div>
            
            <!-- Contenedor para el carrusel de servicios -->
            <div id="servicios-container">
                <!-- Los servicios se cargarán aquí dinámicamente por main.js -->
                <div class="text-center py-5">
                    <div class="spinner-border text-warning" role="status">
                        <span class="visually-hidden">Cargando servicios...</span>
                    </div>
                    <p class="mt-2">Cargando servicios...</p>
                </div>
            </div>
            
            <!-- Información adicional debajo del carrusel -->
            <div class="row mt-5">
                <div class="col-md-4 text-center">
                    <div class="feature-box">
                        <i class="fas fa-star fa-2x text-warning mb-3"></i>
                        <h5>Calidad Premium</h5>
                        <p class="text-muted">Productos de primera calidad y técnicas profesionales</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="feature-box">
                        <i class="fas fa-clock fa-2x text-warning mb-3"></i>
                        <h5>Puntualidad</h5>
                        <p class="text-muted">Respetamos tu tiempo con citas puntuales</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="feature-box">
                        <i class="fas fa-users fa-2x text-warning mb-3"></i>
                        <h5>Expertos</h5>
                        <p class="text-muted">Barberos certificados con años de experiencia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Section -->
    <section id="reservas" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Reserva tu Cita</h2>
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <form id="reserva-form">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Servicio *</label>
                                        <select class="form-select" id="servicio-select" required>
                                            <option value="">Seleccionar servicio...</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Barbero *</label>
                                        <select class="form-select" id="barbero-select" required>
                                            <option value="">Seleccionar barbero...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Fecha *</label>
                                        <input type="date" class="form-control" id="fecha" required min="<?= date('Y-m-d') ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Hora *</label>
                                        <input type="time" class="form-control" id="hora" required 
                                               min="09:00" max="20:00" step="1800" value="10:00">
                                        <small class="text-muted">Horario: 9:00 AM - 8:00 PM (intervalos de 30 min)</small>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Notas adicionales</label>
                                    <textarea class="form-control" id="notas" rows="3" placeholder="Especificaciones especiales, preferencias de estilo, etc..."></textarea>
                                </div>
                                <div class="text-center">
                                    <?php if (isset($_SESSION['user'])): ?>
                                        <button type="submit" class="btn btn-warning btn-lg">
                                            <i class="fas fa-calendar-plus"></i> Reservar Cita
                                        </button>
                                    <?php else: ?>
                                        <a href="pages/login.php" class="btn btn-warning btn-lg">
                                            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión para Reservar
                                        </a>
                                        <p class="mt-3 text-muted">
                                            ¿No tienes cuenta? <a href="pages/registro.php">Regístrate aquí</a>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonios" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Lo que Dicen Nuestros Clientes</h2>
            <div class="row" id="testimonios-container">
                <!-- Los testimonios se cargarán aquí con JavaScript -->
                <div class="col-12 text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando testimonios...</span>
                    </div>
                    <p class="mt-2">Cargando testimonios...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3>Contacto</h3>
                    <p><i class="fas fa-map-marker-alt text-warning"></i> Av. Principal 123, Ciudad</p>
                    <p><i class="fas fa-phone text-warning"></i> +1 234 567 890</p>
                    <p><i class="fas fa-envelope text-warning"></i> info@barberiamoderna.com</p>
                    
                    <h5 class="mt-4">Horarios</h5>
                    <p>Lunes - Viernes: 9:00 - 20:00<br>
                       Sábado: 9:00 - 18:00<br>
                       Domingo: Cerrado</p>
                       
                    <h5 class="mt-4">Síguenos</h5>
                    <div class="social-links">
                        <a href="https://www.facebook.com" class="text-dark me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="https://www.instagram.com" class="text-dark me-3"><i class="fab fa-instagram fa-2x"></i></a>
                        <a href="https://www.whatsapp.com/?lang=es" class="text-dark"><i class="fab fa-whatsapp fa-2x"></i></a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.81917535063985!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e67356080477!2sMonumen%20Nasional!5e0!3m2!1sen!2sid!4v1644488321910!5m2!1sen!2sid" 
                            width="100%" 
                            height="300" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                    
                    <div class="mt-4">
                        <h5>¿Por qué elegirnos?</h5>
                        <ul>
                            <li>Barberos certificados y con experiencia</li>
                            <li>Productos de primera calidad</li>
                            <li>Ambiente cómodo y relajante</li>
                            <li>Técnicas tradicionales y modernas</li>
                            <li>Atención personalizada</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Barbería Moderna</h5>
                    <p>Expertos en estilo y tradición desde 2010.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>&copy; 2024 Barbería Moderna. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Container para notificaciones -->
    <div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>