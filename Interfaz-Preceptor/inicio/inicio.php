<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="inicio.css">
</head>
<body>
    <div class="inicio">
        <h1>Inicio</h1>
    </div>
    <div class="tarjeta-bienvenida">
  <div class="bienvenida-texto">
    <h2 class="titulo">¡Hola, María! </h2>
    <p class="subtitulo">
      Lunes, 23 de marzo de 2026. Turno tarde
    </p>
  </div>

  <div class="filtros">
      <select>
        <option>Todos los cursos</option>
      </select>

      <select>
        <option>Periodo actual</option>
      </select>
    </div>
  </div>

  /* Estadísticas */
<div class="grid-estadisticas">

  <div class="card">
    <div class="icono azul"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users-icon lucide-users"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/></svg></div>
    <div>
      <p class="titulo-card">Alumnos inscriptos</p>
      <p class="numero">128</p>
    </div>
  </div>

  <div class="card">
    <div class="icono rojo"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-minus-icon lucide-user-minus"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="22" x2="16" y1="11" y2="11"/></svg></div>
    <div>
      <p class="titulo-card">Alumnos dados de baja</p>
      <p class="numero">12</p>
    </div>
  </div>

  <div class="card">
    <div class="icono verde"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user-check-icon lucide-user-check"><path d="m16 11 2 2 4-4"/><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
    <div>
      <p class="titulo-card">Alumnos presentados</p>
      <p class="numero">95</p>
    </div>
  </div>

  <div class="card">
    <div class="icono violeta"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-star-icon lucide-circle-star"><circle cx="12" cy="12" r="10"/><path d="M11.051 7.616a1 1 0 0 1 1.909.024l.737 1.452a1 1 0 0 0 .737.535l1.634.256a1 1 0 0 1 .588 1.806l-1.172 1.168a1 1 0 0 0-.282.866l.259 1.613a1 1 0 0 1-1.541 1.134l-1.465-.75a1 1 0 0 0-.912 0l-1.465.75a1 1 0 0 1-1.539-1.133l.258-1.613a1 1 0 0 0-.282-.867l-1.156-1.152a1 1 0 0 1 .572-1.822l1.633-.256a1 1 0 0 0 .737-.535z"/></svg></div>
    <div>
      <p class="titulo-card">Alumnos aprobados</p>
      <p class="numero">78</p>
    </div>
  </div>
</div>

/* Mesas de examen */
<div class="contenedor-mesas">

  <div class="header-mesas">
  
    <h3>Mesas de Examen</h3>
  </div>

  <div class="grid-mesas">

    <div class="mesa-card">
      <h4>Mesa 1: Matemáticas</h4>
      <p class="sub">Viernes 10:00 · Matemáticas 2°</p>

      <div class="fila">
        <span>Presentados</span>
        <span class="verde">34</span>
      </div>

      <div class="fila">
        <span>Aprobados</span>
        <span class="violeta">28</span>
      </div>
    </div>

    <div class="mesa-card">
      <h4>Mesa 2: Física</h4>
      <p class="sub">Sábado 09:30 · Física 2°</p>

      <div class="fila">
        <span>Presentados</span>
        <span class="verde">29</span>
      </div>

      <div class="fila">
        <span>Aprobados</span>
        <span class="violeta">23</span>
      </div>
    </div>

    <div class="mesa-card">
      <h4>Mesa 3: Química</h4>
      <p class="sub">Viernes 14:00 · Química 2°</p>

      <div class="fila">
        <span>Presentados</span>
        <span class="verde">26</span>
      </div>

      <div class="fila">
        <span>Aprobados</span>
        <span class="violeta">20</span>
      </div>
    </div>

  </div>

</div>

</div>
</body>
</html>