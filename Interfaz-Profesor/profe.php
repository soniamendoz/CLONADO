<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="profe.css">
    <title>Document</title>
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

    <div class="nav__item" data-page="inicio">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <rect x="1" y="1" width="6" height="6" rx="1"/>
        <rect x="9" y="1" width="6" height="6" rx="1"/>
        <rect x="1" y="9" width="6" height="6" rx="1"/>
        <rect x="9" y="9" width="6" height="6" rx="1"/>
      </svg>
      Inicio
    </div>

    <div class="nav__item" data-page="mis-materias">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h6M5 11h4"/>
      </svg>
      Mis Materias
    </div>

    <div class="nav__item" data-page="alumnos">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="6" cy="5" r="3"/>
        <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
      </svg>
      Alumnos
    </div>

    <div class="nav__item" data-page="examenes">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <rect x="2" y="3" width="12" height="11" rx="1"/>
        <path d="M5 3V1M11 3V1M2 7h12"/>
      </svg>
      Exámenes
    </div>
  </div>

  <!-- GESTIÓN -->
  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Gestión</p>

    <div class="nav__item" data-page="temas">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h4M5 11h3"/>
      </svg>
      Temas a Evaluar
    </div>

    <div class="nav__item" data-page="notas">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h6M5 11h4"/>
        <path d="M11 11l2 2 2-2"/>
      </svg>
      Registrar Notas
    </div>
  </div>

  <!-- PERSONAL -->
  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Personal</p>

    <div class="nav__item" data-page="perfil">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="8" cy="5" r="3"/>
        <path d="M2 14c0-3 2.7-5 6-5s6 2 6 5"/>
      </svg>
      Mi Perfil
    </div>

    <div class="nav__item nav__item--peligro">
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
    <div class="usuario__avatar">PP</div>
    <div>
      <div class="usuario__nombre">Profe Perea</div>
      <div class="usuario__rol">Base de datos</div>
    </div>
  </div>

</nav>



<!-- ========== CONTENIDO PRINCIPAL ========== -->
<div class="main-content page active" id="page-inicio">

  <!-- HEADER con campanita -->
  <div class="page-header">
    <h1 class="page-titulo">Inicio</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <!-- SALUDO -->
  <div class="saludo-card">
    <div>
      <h2 class="saludo-card__nombre">¡Hola, Prof. García!</h2>
      <p class="saludo-card__fecha">Martes, 6 de mayo de 2026 · Turno Tarde</p>
    </div>
    <div class="saludo-card__stats">
      <div class="stat-item">
        <span class="stat-item__numero">3</span>
        <span class="stat-item__label">MATERIAS</span>
      </div>
      <div class="stat-item">
        <span class="stat-item__numero">18</span>
        <span class="stat-item__label">ALUMNOS INSCRIPTOS</span>
      </div>
      <div class="stat-item">
        <span class="stat-item__numero">2</span>
        <span class="stat-item__label">EXÁMENES PRÓXIMOS</span>
      </div>
    </div>
  </div>

  <!-- GRILLA FILA 1: Mis Materias + Próximos Exámenes -->
  <div class="inicio-grilla">

    <!-- Panel Mis Materias -->
    <div class="panel">
      <div class="panel__cabecera">
        <span class="panel__titulo">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0; opacity:0.8; vertical-align:middle;">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h6M5 11h4"/>
         </svg>
          Mis Materias
         </span>
        <a href="#" class="panel__ver-todo" onclick="navegarA('mis-materias'); return false;">Ver todo</a>
      </div>
      <div class="panel__lista">

        <div class="materia-row" onclick="irASeccion('alumnos', 'Matemática')">
          <div class="materia-row__barra" style="background:#f08a3c;"></div>
          <div class="materia-row__info">
            <span class="materia-row__nombre">Matemática</span>
            <span class="materia-row__sub">4° Año · 8 alumnos inscriptos</span>
          </div>
          <span class="chip chip--naranja">8 alumnos</span>
        </div>

        <div class="materia-row" onclick="irASeccion('alumnos', 'Física')">
          <div class="materia-row__barra" style="background:#4a8cf0;"></div>
          <div class="materia-row__info">
            <span class="materia-row__nombre">Física</span>
            <span class="materia-row__sub">4° Año · 6 alumnos inscriptos</span>
          </div>
          <span class="chip chip--azul">6 alumnos</span>
        </div>

        <div class="materia-row" onclick="irASeccion('alumnos', 'Álgebra')">
          <div class="materia-row__barra" style="background:#4acf7a;"></div>
          <div class="materia-row__info">
            <span class="materia-row__nombre">Álgebra</span>
            <span class="materia-row__sub">5° Año · 4 alumnos inscriptos</span>
          </div>
          <span class="chip chip--verde">4 alumnos</span>
        </div>

      </div>
    </div>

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

  </div><!-- fin inicio-grilla fila 1 -->

  <!-- GRILLA FILA 2: solo Notas Recientes (ocupa mitad derecha) -->
  <div class="inicio-grilla inicio-grilla--fila2">

    <!-- Panel Notas Recientes -->
    <div class="panel">
      <div class="panel__cabecera">
        <span class="panel__titulo">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0; opacity:0.8; vertical-align:middle;">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h6M5 11h4"/>
        <path d="M11 11l2 2 2-2"/>
         </svg>
          Notas Recientes
        </span>
        <a href="#" class="panel__ver-todo" onclick="navegarA('notas'); return false;">Ver todo</a>
      </div>
      <div class="panel__lista">

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#f08a3c;">LR</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Lucía Rodríguez</span>
            <span class="nota-row__sub">Matemática · 04 ABR</span>
          </div>
          <span class="nota-row__numero nota-row__numero--buena">9</span>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#4a8cf0;">MP</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Martín Pérez</span>
            <span class="nota-row__sub">Matemática · 04 ABR</span>
          </div>
          <span class="nota-row__numero nota-row__numero--media">6</span>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#4acf7a;">AS</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Ana Suárez</span>
            <span class="nota-row__sub">Física · 18 ABR</span>
          </div>
          <span class="nota-row__numero nota-row__numero--baja">3</span>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#9b59b6;">JL</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Juan López</span>
            <span class="nota-row__sub">Álgebra · 02 MAY</span>
          </div>
          <span class="nota-row__numero nota-row__numero--sin">—</span>
        </div>

      </div>
    </div>

  </div><!-- fin inicio-grilla fila 2 -->

</div>
<!-- ========== FIN SECCIÓN INICIO ========== -->


<!-- ========== SECCIÓN ALUMNOS (placeholder) ========== -->
<div class="main-content page" id="page-alumnos">
  <div class="page-header">
    <h1 class="page-titulo">Alumnos — <span id="alumnos-materia-nombre">Matemática</span></h1>
    <div class="page-header__linea"></div>
  </div>
  <p style="color:#7a5a45; padding:10px 0;">Acá irá el listado de alumnos.</p>
</div>


<!-- ========== SECCIÓN EXÁMENES (placeholder) ========== -->
<div class="main-content page" id="page-examenes">
  <div class="page-header">
    <h1 class="page-titulo">Exámenes</h1>
    <div class="page-header__linea"></div>
  </div>
  <p style="color:#7a5a45; padding:10px 0;">Acá irá el listado de exámenes.</p>
</div>

<!-- ========== SECCIÓN TEMAS A EVALUAR (placeholder) ========== -->
<div class="main-content page" id="page-temas">
  <div class="page-header">
    <h1 class="page-titulo">Temas a Evaluar</h1>
    <div class="page-header__linea"></div>
  </div>
  <p style="color:#7a5a45; padding:10px 0;">Acá irán los temas a evaluar.</p>
</div>

<!-- ========== SECCIÓN REGISTRAR NOTAS (placeholder) ========== -->
<div class="main-content page" id="page-notas">
  <div class="page-header">
    <h1 class="page-titulo">Registrar Notas</h1>
    <div class="page-header__linea"></div>
  </div>
  <p style="color:#7a5a45; padding:10px 0;">Acá irá el registro de notas.</p>
</div>

<!-- ========== SECCIÓN MI PERFIL (placeholder) ========== -->
<div class="main-content page" id="page-perfil">
  <div class="page-header">
    <h1 class="page-titulo">Mi Perfil</h1>
    <div class="page-header__linea"></div>
  </div>
  <p style="color:#7a5a45; padding:10px 0;">Acá irá el perfil del profesor.</p>
</div>


<!-- ========== JS ========== -->
<script>
  function mostrarPagina(pageId) {
    document.querySelectorAll('.page').forEach(function(p) {
      p.classList.remove('active');
    });
    var pagina = document.getElementById('page-' + pageId);
    if (pagina) pagina.classList.add('active');
  }

  function activarNav(pageId) {
    document.querySelectorAll('.nav__item').forEach(function(i) {
      i.classList.remove('nav__item--activo');
      if (i.dataset.page === pageId) i.classList.add('nav__item--activo');
    });
  }

  function navegarA(pageId) {
    activarNav(pageId);
    mostrarPagina(pageId);
  }

  function irASeccion(pageId, nombreMateria) {
    var el = document.getElementById('alumnos-materia-nombre');
    if (el) el.textContent = nombreMateria;
    navegarA(pageId);
  }

  document.querySelectorAll('.nav__item[data-page]').forEach(function(item) {
    item.addEventListener('click', function() {
      navegarA(this.dataset.page);
    });
  });

  navegarA('inicio');
</script>

<!-- ========== SECCIÓN MIS MATERIAS ========== -->
<div class="main-content page" id="page-mis-materias">
  <div class="page-header">
    <h1 class="page-titulo">Mis Materias</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <!-- GRILLA DE MATERIAS -->
  <div class="materias-grilla">

    <!-- Card Matemática -->
    <div class="materia-card materia-card--naranja">
      <div class="materia-card__top">
        <span class="materia-card__anio">4° Año</span>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:0.5;">
          <path d="M3 6h18M3 12h18M3 18h12"/>
        </svg>
      </div>
      <h3 class="materia-card__nombre">Matemática</h3>
      <p class="materia-card__sub">Prof. García · Turno Tarde</p>
      <div class="materia-card__stats">
        <div class="materia-card__stat-row">
          <span>Alumnos inscriptos</span>
          <span>8</span>
        </div>
        <div class="materia-card__stat-row">
          <span>Temas cargados</span>
          <span>5</span>
        </div>
        <div class="materia-card__stat-row">
          <span>Notas registradas</span>
          <span>6/8</span>
        </div>
      </div>
      <div class="materia-card__barra-wrap">
        <div class="materia-card__barra" style="width:75%; background:#f08a3c;"></div>
      </div>
      <p class="materia-card__pct">75% completo</p>
      <div class="materia-card__acciones">
        <button class="materia-card__btn" onclick="navegarA('alumnos')">
          <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="6" cy="5" r="3"/>
            <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
          </svg>
          Alumnos
        </button>
        <button class="materia-card__btn" onclick="navegarA('temas')">
          <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
            <path d="M5 5h6M5 8h4M5 11h3"/>
          </svg>
          Temas
        </button>
      </div>
    </div>

    <!-- Card Física -->
    <div class="materia-card materia-card--azul">
      <div class="materia-card__top">
        <span class="materia-card__anio">4° Año</span>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:0.5;">
          <circle cx="12" cy="12" r="4"/>
          <path d="M12 2v2M12 20v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M2 12h2M20 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
        </svg>
      </div>
      <h3 class="materia-card__nombre">Física</h3>
      <p class="materia-card__sub">Prof. García · Turno Tarde</p>
      <div class="materia-card__stats">
        <div class="materia-card__stat-row">
          <span>Alumnos inscriptos</span>
          <span>6</span>
        </div>
        <div class="materia-card__stat-row">
          <span>Temas cargados</span>
          <span>3</span>
        </div>
        <div class="materia-card__stat-row">
          <span>Notas registradas</span>
          <span>1/6</span>
        </div>
      </div>
      <div class="materia-card__barra-wrap">
        <div class="materia-card__barra" style="width:17%; background:#4a8cf0;"></div>
      </div>
      <p class="materia-card__pct">17% completo</p>
      <div class="materia-card__acciones">
        <button class="materia-card__btn" onclick="navegarA('alumnos')">
          <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="6" cy="5" r="3"/>
            <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
          </svg>
          Alumnos
        </button>
        <button class="materia-card__btn" onclick="navegarA('temas')">
          <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
            <path d="M5 5h6M5 8h4M5 11h3"/>
          </svg>
          Temas
        </button>
      </div>
    </div>

    <!-- Card Álgebra -->
    <div class="materia-card materia-card--verde">
      <div class="materia-card__top">
        <span class="materia-card__anio">5° Año</span>
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:0.5;">
          <path d="M4 7h16M4 12h10M4 17h7"/>
          <path d="M15 14l3 3 3-3"/>
        </svg>
      </div>
      <h3 class="materia-card__nombre">Álgebra</h3>
      <p class="materia-card__sub">Prof. García · Turno Tarde</p>
      <div class="materia-card__stats">
        <div class="materia-card__stat-row">
          <span>Alumnos inscriptos</span>
          <span>4</span>
        </div>
        <div class="materia-card__stat-row">
          <span>Temas cargados</span>
          <span>0</span>
        </div>
        <div class="materia-card__stat-row">
          <span>Notas registradas</span>
          <span>0/4</span>
        </div>
      </div>
      <div class="materia-card__barra-wrap">
        <div class="materia-card__barra" style="width:0%; background:#4acf7a;"></div>
      </div>
      <p class="materia-card__pct">Sin iniciar</p>
      <div class="materia-card__acciones">
        <button class="materia-card__btn" onclick="navegarA('alumnos')">
          <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="6" cy="5" r="3"/>
            <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
          </svg>
          Alumnos
        </button>
        <button class="materia-card__btn" onclick="navegarA('temas')">
          <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
            <path d="M5 5h6M5 8h4M5 11h3"/>
          </svg>
          Temas
        </button>
      </div>
    </div>

  </div>
</div>

</body>
</html>

