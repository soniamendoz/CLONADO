<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nav Lateral</title>
<link rel="stylesheet" href="prece.css">
</head>

<body>
 <nav class="barra-lateral">

    <!-- Logo -->
    <div class="logo">
     <img src="../assets/logo.png" alt="Logo EduPrevias" class="logo__imagen">
     <span class="logo__nombre">EduPrevias</span>
    </div>

    <!-- Grupo principal -->
    <div class="nav__grupo">
      <p class="nav__seccion-titulo">Principal</p>

      <div class="nav__item" onclick="switchPage('inicio', this)">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="1" y="1" width="6" height="6" rx="1"/>
          <rect x="9" y="1" width="6" height="6" rx="1"/>
          <rect x="1" y="9" width="6" height="6" rx="1"/>
          <rect x="9" y="9" width="6" height="6" rx="1"/>
        </svg>
        Inicio
      </div>

      <div class="nav__item" onclick="switchPage('mesas-examen', this)">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="2" y="3" width="12" height="11" rx="1"/>
          <path d="M5 3V1M11 3V1M2 7h12"/>
        </svg>
        Mesas de Examen
      </div>

      <div class="nav__item" onclick="switchPage('alumnos', this)">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="6" cy="5" r="3"/>
          <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
        </svg>
        Alumnos
      </div>

      <div class="nav__item" onclick="switchPage('reportes', this)">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M3 1h10a1 1 0 011 1v12a1 1 0 01-1 1H3a1 1 0 01-1-1V2a1 1 0 011-1z"/>
          <path d="M5 5h6M5 8h6M5 11h4"/>
        </svg>
        Reportes
      </div>
    </div>

    <!-- Grupo personal -->
    <div class="nav__grupo">
      <p class="nav__seccion-titulo">Personal</p>

      <div class="nav__item" onclick="switchPage('mi-perfil', this)">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="8" cy="5" r="3"/>
          <path d="M2 14c0-3 2.7-5 6-5s6 2 6 5"/>
        </svg>
        Mi Perfil
      </div>

      <div class="nav__item nav__item--peligro" onclick="switchPage('cerrar-sesion', this)">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M6 2H3a1 1 0 00-1 1v10a1 1 0 001 1h3M10 11l3-3-3-3M13 8H6"/>
        </svg>
        Cerrar sesión
      </div>
    </div>

    <div class="espaciador"></div>

    <!-- Usuario -->
    <div class="usuario">
      <div class="usuario__avatar">MG</div>
      <div>
        <div class="usuario__nombre">María García</div>
        <div class="usuario__rol">Preceptora · Turno Mañ... </div>
    </div>

  </nav>

  <!====== SECCION INICIO =======>
  <div class="main-content" id="PAGINA-INICIO">

  <!-- HEADER -->
  <div class="header">
    <h1>Inicio</h1>
  </div>

  <!-- SALUDO -->
  <div class="saludo-card">
    <div>
      <h2>¡Hola, María!</h2>
      <p>Lunes, 23 de marzo de 2026 · Turno tarde</p>
    </div>

    <div class="filtros">
      <button>Todos los cursos</button>
      <button>Periodo actual</button>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats">
    <div class="card azul">
      <p>Alumnos inscriptos</p>
      <h3>128</h3>
    </div>

    <div class="card rojo">
      <p>Alumnos dados de baja</p>
      <h3>12</h3>
    </div>

    <div class="card verde">
      <p>Alumnos presentados</p>
      <h3>95</h3>
    </div>

    <div class="card violeta">
      <p>Alumnos aprobados</p>
      <h3>78</h3>
    </div>
  </div>

  <!-- MESAS -->
  <div class="mesas">
    <h3>Mesas de Examen</h3>

    <div class="mesas-grid">

      <div class="mesa-card">
        <h4 class="morado">Mesa 1: Matemáticas</h4>
        <p>Viernes 10:00 · Matemáticas 2°</p>
        <div class="datos">
          <span>Presentados <b>34</b></span>
          <span>Aprobados <b>28</b></span>
        </div>
      </div>

      <div class="mesa-card">
        <h4 class="celeste">Mesa 2: Física</h4>
        <p>Sábado 09:30 · Física 2°</p>
        <div class="datos">
          <span>Presentados <b>29</b></span>
          <span>Aprobados <b>23</b></span>
        </div>
      </div>

      <div class="mesa-card">
        <h4 class="verde">Mesa 3: Química</h4>
        <p>Viernes 14:00 · Química 2°</p>
        <div class="datos">
          <span>Presentados <b>26</b></span>
          <span>Aprobados <b>20</b></span>
        </div>
      </div>

    </div>
  </div>

</div>

</body>
</html>