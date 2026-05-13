<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preceptor</title>
    <link rel="stylesheet" href="PRECE.CSS">
</head>
<body>

<!====== NAV LATERAL =======>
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
<div class="main-content page active" id="page-inicio">

  <!-- HEADER -->
  <div class="header">
    <h1>Inicio</h1>

    <!-- CAMPANITA -->
        <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <div class="saludo-card">
    <div>
      <h2>¡Hola, María!</h2>
      <p>Lunes, 23 de marzo de 2026 · Turno tarde</p>
    </div>

    <div class="filtros">
  <select class="select-curso">
    <option value="">Todos los cursos</option>
    <option>1° Año</option>
    <option>2° Año</option>
    <option>3° Año</option>
    <option>4° Año</option>
    <option>5° Año</option>
    <option>6° Año</option>
  </select>
</div>
  </div>

  
<!-- ESTADISTICAS -->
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

<div class="inicio-grilla">

<!-- Panel Próximos Exámenes -->
 <div class="panel">
   <div class="panel__cabecera">
    <span class="panel__titulo">
     <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0; opacity:0.8; vertical-align:middle;">
     <rect x="2" y="3" width="12" height="11" rx="1"/>
     <path d="M5 3V1M11 3V1M2 7h12"/>
       </svg>
         Próximos Exámenes
       </span>
      <a href="#" class="panel__ver-todo" onclick="navegarA('examenes'); return false;">Ver todo</a>
    </div>
    <div class="panel__lista">

     <div class="examen-row">
        <div class="examen-row__fecha">
          <span class="examen-row__dia">04</span>
          <span class="examen-row__mes">ABR</span>
          </div>
          <div class="examen-row__info">
            <span class="examen-row__nombre">Matemática (Previa)</span>
            <span class="examen-row__sub">08:00 hs · Aula 12 · 8 alumnos</span>
          </div>
          <span class="chip chip--naranja">13 días</span>
        </div>

        <div class="examen-row">
          <div class="examen-row__fecha">
            <span class="examen-row__dia">18</span>
            <span class="examen-row__mes">ABR</span>
          </div>
          <div class="examen-row__info">
            <span class="examen-row__nombre">Física (Previa)</span>
            <span class="examen-row__sub">10:00 hs · Aula 7 · 6 alumnos</span>
          </div>
          <span class="chip chip--azul">27 días</span>
        </div>

        <div class="examen-row">
          <div class="examen-row__fecha">
            <span class="examen-row__dia">02</span>
            <span class="examen-row__mes">MAY</span>
          </div>
          <div class="examen-row__info">
            <span class="examen-row__nombre">Álgebra (Previa)</span>
            <span class="examen-row__sub">09:00 hs · Aula 3 · 4 alumnos</span>
          </div>
          <span class="chip chip--verde">41 días</span>
        </div>

      </div>
    </div>
<!-- Notas resientes -->
     <div class="panel">
      <div class="panel__cabecera">
        <span class="panel__titulo">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0; opacity:0.8; vertical-align:middle;">
          <circle cx="6" cy="5" r="3"/>
          <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
        </svg>
          Alumnos inscriptos recientemente
        </span>
        <a href="#" class="panel__ver-todo" onclick="navegarA('Alumnos'); return false;">Ver todo</a>
      </div>

      <div class="panel__lista">

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#f08a3c;">LR</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Lucía Rodríguez</span>
            <span class="nota-row__sub">Matemática · 04 ABR</span>
          </div>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#4a8cf0;">MP</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Martín Pérez</span>
            <span class="nota-row__sub">Matemática · 04 ABR</span>
          </div>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#4acf7a;">AS</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Ana Suárez</span>
            <span class="nota-row__sub">Física · 18 ABR</span>
          </div>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#9b59b6;">JL</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Juan López</span>
            <span class="nota-row__sub">Álgebra · 02 MAY</span>
          </div>
        </div>

      </div>
    </div>

 </div>

</div>


<!====== SECCION MESAS DE EXAMEN =======>
<div class="main-content page" id="page-mesas-examen">

  <!-- HEADER -->
  <div class="header">

    <h1>Mesas de Examen</h1>

    <!-- DERECHA -->
    <div class="header-acciones">

      <!-- BOTON NUEVA -->
      <button class="btn-nueva">
        + Nueva Mesa
      </button>

      <!-- CAMPANITA -->
      <button class="btn-campana" title="Notificaciones">

        <svg viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             width="20"
             height="20">

          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>

          <path d="M13.73 21a2 2 0 0 1-3.46 0"/>

        </svg>

        <span class="btn-campana__dot"></span>

      </button>

    </div>

  </div>

</div>




 <!====== SECCION ALUMNOS =======>
<div class="main-content page" id="page-alumnos">

  <!-- HEADER -->
  <div class="header">
    <h1>Alumnos</h1>

    <!-- CAMPANITA -->
        <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button> 

  </div>
</div>
 

 <!====== SECCION REPORTES =======>
<div class="main-content page" id="page-reportes">

  <!-- HEADER -->
  <div class="header">
    <h1>Reportes</h1>

    <!-- CAMPANITA -->
        <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>

  </div>
</div>

 <!====== SECCION PERFIL =======>
<div class="main-content page" id="page-mi-perfil">

  <!-- HEADER -->
  <div class="header">
    <h1>Mi Perfil</h1>

    <!-- CAMPANITA -->
        <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>

  </div>
</div>


<script>
function switchPage(page, el) {

  // Quitar active del menú
  document.querySelectorAll('.nav__item').forEach(item => {
    item.classList.remove('active');
  });

  // Activar item seleccionado
  el.classList.add('active');

  // Ocultar páginas
  document.querySelectorAll('.page').forEach(seccion => {
    seccion.classList.remove('active');
  });

  // Mostrar página seleccionada
  const pagina = document.getElementById('page-' + page);

  if (pagina) {
    pagina.classList.add('active');
  }
}


</script>
</body>
</html>