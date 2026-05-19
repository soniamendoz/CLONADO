<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secretario</title>
    <link rel="stylesheet" href="SECRE.CSS">
</head>
<body>
    <nav class="barra-lateral">

  <!-- Logo -->
  <div class="logo">
    <img src="../assets/logo.png" alt="Logo EduPrevias" class="logo__imagen">
    <span class="logo__nombre">EduPrevias</span>
  </div>

  <!-- PRINCIPAL -->
  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Principal</p>

    <!-- Inicio -->
    <div class="nav__item">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <rect x="1" y="1" width="6" height="6" rx="1"/>
        <rect x="9" y="1" width="6" height="6" rx="1"/>
        <rect x="1" y="9" width="6" height="6" rx="1"/>
        <rect x="9" y="9" width="6" height="6" rx="1"/>
      </svg>
      Inicio
    </div>

    <!-- Alumnos -->
    <div class="nav__item">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="6" cy="5" r="3"/>
        <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
      </svg>
      Alumnos
    </div>

    <!-- Mesa de Exámen -->
    <div class="nav__item">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <rect x="2" y="3" width="12" height="11" rx="1"/>
        <path d="M5 3V1M11 3V1M2 7h12"/>
      </svg>
      Mesa de Exámen
    </div>

    <!-- Inscripción -->
    <div class="nav__item">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h6M5 11h4"/>
        <path d="M11 10l1 1 2-2"/>
      </svg>
      Inscripción
    </div>

    <!-- Resultados -->
    <div class="nav__item">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 13h10"/>
        <path d="M5 10V6"/>
        <path d="M8 10V3"/>
        <path d="M11 10V8"/>
      </svg>
      Resultados
    </div>
  </div>

  <!-- PERSONAL -->
  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Personal</p>

    <!-- Mi Perfil -->
    <div class="nav__item">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="8" cy="5" r="3"/>
        <path d="M2 14c0-3 2.7-5 6-5s6 2 6 5"/>
      </svg>
      Mi Perfil
    </div>

    <!-- Cerrar Sesión -->
    <div class="nav_item nav_item--peligro">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M6 2H3a1 1 0 00-1 1v10a1 1 0 001 1h3"/>
        <path d="M10 11l3-3-3-3"/>
        <path d="M13 8H6"/>
      </svg>
      Cerrar Sesión
    </div>
  </div>

  <div class="espaciador"></div>

  <!-- Usuario -->
  <div class="usuario">
    <div class="usuario__avatar">AD</div>
    <div>
      <div class="usuario__nombre">Administrador</div>
      <div class="usuario__rol">Panel administrativo</div>
    </div>
  </div>

</nav>
</body>
</html>