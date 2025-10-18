<?php
// includes/navbar.php
session_start();
?>

<!-- Barra de Navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <!-- Logo y Marca -->
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-cut"></i> Barbería Moderna
        </a>
        
        <!-- Botón para móviles -->
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
  <span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">
  <ul class="navbar-nav ms-auto">
    <li class="nav-item"><a class="nav-link" href="/index.php">Inicio</a></li>
    <!-- demás items -->
  </ul>
</div>

        <!-- Menú de Navegación -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- Menú principal -->
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">
                        <i class="fas fa-home"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../index.php#servicios">
                        <i class="fas fa-scissors"></i> Servicios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../index.php#reservas">
                        <i class="fas fa-calendar-check"></i> Reservas
                    </a>
                </li>
            </ul>
            
            <!-- Menú del Usuario -->
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['user'])): ?>
                    <!-- Usuario logueado -->
                    <?php if ($_SESSION['user']['rol'] === 'cliente'): ?>
                        <!-- Menú específico para CLIENTES -->
                        <li class="nav-item">
                            <a class="nav-link" href="../cliente/dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Mi Panel
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../cliente/testimonios.php">
                                <i class="fas fa-star"></i> Mis Testimonios
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../cliente/perfil.php">
                                <i class="fas fa-user"></i> Mi Perfil
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Dropdown de Usuario -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user']['nombre']) ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <span class="dropdown-item-text">
                                    <small class="text-muted">
                                        <i class="fas fa-envelope"></i> <?= htmlspecialchars($_SESSION['user']['email']) ?>
                                    </small>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="../pages/logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Usuario NO logueado -->
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/login.php">
                            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/registro.php">
                            <i class="fas fa-user-plus"></i> Registrarse
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Espacio para compensar el navbar fixed -->
<div style="height: 76px;"></div>