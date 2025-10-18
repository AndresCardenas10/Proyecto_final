<?php
// Archivo: barberia/cliente/testimonios.php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'cliente') {
    header('Location: ../index.php');
    exit;
}

$usuario = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Testimonios - Barbería Moderna</title>
    
    <!-- Estilos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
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
        .testimonio-card {
            border-left: 4px solid #ffc107;
            transition: transform 0.2s;
        }
        .testimonio-card:hover {
            transform: translateY(-2px);
        }
        .nav-pills .nav-link.active {
            background-color: #ffc107;
            border-color: #ffc107;
        }
        .service-image {
            height: 120px;
            background-size: cover;
            background-position: center;
            border-radius: 8px 8px 0 0;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-cut"></i> Barbería Moderna
            </a>
            
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-warning" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> Hola, <?= htmlspecialchars($usuario['nombre']) ?>
                        </a>
                        
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="dashboard.php">
                                    <i class="fas fa-tachometer-alt"></i> Mi Panel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="testimonios.php">
                                    <i class="fas fa-star"></i> Mis Testimonios
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="../pages/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container mt-5 pt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="fas fa-star text-warning"></i> Mis Testimonios
                </h1>
                
                <!-- Pestañas de Navegación -->
                <ul class="nav nav-pills mb-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="dejar-testimonio-tab" data-bs-toggle="tab" 
                                data-bs-target="#dejar-testimonio" type="button" role="tab">
                            <i class="fas fa-edit"></i> Dejar Testimonio
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="mis-testimonios-tab" data-bs-toggle="tab" 
                                data-bs-target="#mis-testimonios" type="button" role="tab">
                            <i class="fas fa-history"></i> Mis Testimonios
                        </button>
                    </li>
                </ul>

                <!-- Contenido de Pestañas -->
                <div class="tab-content" id="myTabContent">
                    
                    <!-- Pestaña 1: Dejar Testimonio -->
                    <div class="tab-pane fade show active" id="dejar-testimonio" role="tabpanel">
                        <div class="card">
                            <div class="card-header bg-warning text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-edit"></i> Dejar Tu Testimonio
                                </h5>
                            </div>
                            
                            <div class="card-body">
                                <p class="text-muted mb-4">
                                    Comparte tu experiencia con nuestros servicios. Tu opinión ayuda a otros clientes 
                                    y nos permite mejorar continuamente.
                                </p>
                                
                                <h6 class="border-bottom pb-2">Reservas Completadas Sin Calificar</h6>
                                
                                <div id="reservas-sin-calificar" class="mb-4">
                                    <div class="text-center py-4">
                                        <div class="spinner-border text-warning" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                        <p class="mt-2">Cargando tus reservas...</p>
                                    </div>
                                </div>

                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> 
                                    <strong>¿Por qué dejar un testimonio?</strong><br>
                                    • Ayudas a otros clientes a tomar decisiones informadas<br>
                                    • Reconoces el trabajo de nuestros barberos<br>
                                    • Nos ayudas a mejorar nuestros servicios<br>
                                    • Contribuyes a construir una comunidad de confianza
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pestaña 2: Mis Testimonios -->
                    <div class="tab-pane fade" id="mis-testimonios" role="tabpanel">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-history"></i> Mis Testimonios Anteriores
                                </h5>
                            </div>
                            
                            <div class="card-body">
                                <div id="mis-testimonios-container">
                                    <div class="text-center py-4">
                                        <div class="spinner-border text-warning" role="status">
                                            <span class="visually-hidden">Cargando...</span>
                                        </div>
                                        <p class="mt-2">Cargando tus testimonios...</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Testimonios Públicos (Opcional) -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Testimonios de Clientes</h2>
            <div id="testimonios-container" class="row"></div>
        </div>
    </section>

    <!-- Toast Container -->
    <div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3"></div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
    
    <script>
    // Script adicional para manejar testimonios
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar el sistema de testimonios
        if (typeof barberiaApp !== 'undefined') {
            barberiaApp.setupTestimoniosSystem();
        }
        
        // Manejar cambio de pestañas
        const triggerTabList = [].slice.call(document.querySelectorAll('#myTab button'));
        triggerTabList.forEach(function (triggerEl) {
            var tabTrigger = new bootstrap.Tab(triggerEl);
            
            triggerEl.addEventListener('click', function (event) {
                event.preventDefault();
                tabTrigger.show();
            });
        });

        // Solución temporal: prevenir errores si las funciones JS buscan elementos que no existen
        setTimeout(() => {
            const serviciosContainer = document.getElementById('servicios-container');
            const equipoBarberos = document.getElementById('equipo-barberos');
            
            if (!serviciosContainer) {
                console.log('Contenedor de servicios no encontrado - omitiendo carga');
            }
            if (!equipoBarberos) {
                console.log('Contenedor de equipo no encontrado - omitiendo carga');
            }
        }, 100);
    });
    </script>
</body>
</html>