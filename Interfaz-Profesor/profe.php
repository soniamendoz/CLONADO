<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="profe.css">
    <title>Interfaz Profesor</title>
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



<!-- ========== SECCIÓN ALUMNOS ========== -->
<div class="main-content page" id="page-alumnos">
  <div class="page-header">
    <h1 class="page-titulo">Alumnos Inscriptos</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <!-- FILTROS + BUSCADOR -->
  <div class="alumnos-toolbar">
    <div class="alumnos-filtros">
      <button class="filtro-btn filtro-btn--activo" data-materia="todas">Todas las materias</button>
      <button class="filtro-btn" data-materia="Matemática">
        <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
          <path d="M5 5h6M5 8h6M5 11h4"/>
        </svg>
        Matemática
      </button>
      <button class="filtro-btn" data-materia="Física">
        <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="8" cy="8" r="3"/>
          <path d="M8 1v2M8 13v2M1 8h2M13 8h2"/>
        </svg>
        Física
      </button>
      <button class="filtro-btn" data-materia="Álgebra">
        <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
          <path d="M5 5h6M5 8h4M5 11h3"/>
        </svg>
        Álgebra
      </button>
    </div>
    <div class="alumnos-buscador">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="buscador-icono">
        <circle cx="6.5" cy="6.5" r="4.5"/>
        <path d="M10 10l3 3"/>
      </svg>
      <input type="text" class="buscador-input" id="buscador-alumno" placeholder="Buscar alumno...">
    </div>
  </div>

  <!-- TABLA -->
  <div class="alumnos-tabla-wrap">
    <table class="alumnos-tabla">
      <thead>
        <tr>
          <th>Alumno</th>
          <th>DNI</th>
          <th>Año</th>
          <th>Materia</th>
          <th>Turno</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="tabla-alumnos-body">
        <!-- Generado por JS -->
      </tbody>
    </table>
    <!-- PAGINACION -->
    <div class="alumnos-paginacion">
      <span class="paginacion-info" id="paginacion-info">Mostrando 1 a 10 de 12 alumnos inscriptos</span>
      <div class="paginacion-botones" id="paginacion-botones"></div>
    </div>
  </div>

  <!-- MODAL DETALLE -->
  <div class="modal-overlay" id="modal-overlay" onclick="cerrarModal()">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <span class="modal-titulo">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="8" cy="5" r="3"/>
            <path d="M2 14c0-3 2.7-5 6-5s6 2 6 5"/>
          </svg>
          Detalle del Alumno
        </span>
        <button class="modal-cerrar" onclick="cerrarModal()">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M2 2l12 12M14 2L2 14"/>
          </svg>
        </button>
      </div>
      <div class="modal-avatar-wrap">
        <div class="modal-avatar" id="modal-avatar"></div>
        <div class="modal-nombre" id="modal-nombre"></div>
        <div class="modal-dni" id="modal-dni"></div>
      </div>
      <div class="modal-datos">
        <div class="modal-dato-row">
          <span class="modal-dato-label">Materia</span>
          <span class="modal-dato-valor" id="modal-materia"></span>
        </div>
        <div class="modal-dato-row">
          <span class="modal-dato-label">Año</span>
          <span class="modal-dato-valor" id="modal-anio"></span>
        </div>
        <div class="modal-dato-row">
          <span class="modal-dato-label">Turno</span>
          <span class="modal-dato-valor" id="modal-turno"></span>
        </div>
        <div class="modal-dato-row">
          <span class="modal-dato-label">Nota del examen</span>
          <span class="modal-dato-valor modal-nota" id="modal-nota"></span>
        </div>
      </div>
      <div class="modal-footer">
        <button class="modal-btn-cerrar" onclick="cerrarModal()">Cerrar</button>
      </div>
    </div>
  </div>

</div>




<!-- ========== SECCIÓN EXÁMENES ========== -->
<div class="main-content page" id="page-examenes">
  <div class="page-header">
    <h1 class="page-titulo">Exámenes</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <!-- FILTROS -->
  <div class="examenes-filtros">
    <button class="filtro-examen filtro-examen--activo" data-filtro="todos">Todos</button>
    <button class="filtro-examen" data-filtro="proximo">Próximos</button>
    <button class="filtro-examen" data-filtro="finalizado">Finalizados</button>
  </div>

  <!-- TABLA -->
  <div class="alumnos-tabla-wrap">
    <table class="alumnos-tabla">
      <thead>
        <tr>
          <th>Fecha</th>
          <th>Materia</th>
          <th>Aula</th>
          <th>Horario</th>
          <th>Alumnos</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody id="tabla-examenes-body"></tbody>
    </table>
    <div class="alumnos-paginacion">
      <span class="paginacion-info" id="examenes-info"></span>
      <div class="paginacion-botones" id="examenes-botones"></div>
    </div>
  </div>

  <!-- MODAL NUEVO EXAMEN -->
  <div class="modal-overlay" id="modal-examen-overlay" onclick="cerrarModalExamen()">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <span class="modal-titulo">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="2" y="3" width="12" height="11" rx="1"/>
            <path d="M5 3V1M11 3V1M2 7h12"/>
          </svg>
          Nuevo Examen
        </span>
        <button class="modal-cerrar" onclick="cerrarModalExamen()">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M2 2l12 12M14 2L2 14"/>
          </svg>
        </button>
      </div>

      <div class="modal-datos" style="margin-bottom:1rem;">

        <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:1rem;">
          <label style="font-size:12px;color:#7a5a45;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Materia</label>
          <select id="examen-materia" class="tema-select">
            <option value="Matemática">Matemática · 4° Año</option>
            <option value="Física">Física · 4° Año</option>
            <option value="Álgebra">Álgebra · 5° Año</option>
          </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:1rem;">
          <div style="display:flex;flex-direction:column;gap:6px;">
            <label style="font-size:12px;color:#7a5a45;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Fecha del Examen</label>
            <input type="date" id="examen-fecha" class="tema-input-field">
          </div>
          <div style="display:flex;flex-direction:column;gap:6px;">
            <label style="font-size:12px;color:#7a5a45;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Horario</label>
            <input type="time" id="examen-hora" class="tema-input-field">
          </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:6px;">
          <label style="font-size:12px;color:#7a5a45;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Aula</label>
          <input type="text" id="examen-aula" class="tema-input-field" placeholder="Ej: Aula 12">
        </div>

      </div>

      <div class="modal-footer" style="justify-content:space-between;">
        <button class="modal-btn-cerrar" onclick="cerrarModalExamen()">Cancelar</button>
        <button class="btn-agregar-tema" onclick="agregarExamen()">Crear Examen</button>
      </div>
    </div>
  </div>

  <!-- TOAST -->
  <div class="toast-agregado" id="toast-examen-agregado">
    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M2 8l4 4 8-8"/>
    </svg>
    Examen creado
  </div>

</div>





<!-- ========== SECCIÓN TEMAS A EVALUAR ========== -->
<div class="main-content page" id="page-temas">
  <div class="page-header">
    <h1 class="page-titulo">Temas a Evaluar</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
    <button class="btn-nuevo-tema" onclick="abrirModalTema()">+ Nuevo Tema</button>
  </div>

  <!-- GRILLA DE MATERIAS CON TEMAS -->
  <div class="temas-grilla" id="temas-grilla">

    <!-- Card Matemática -->
    <div class="tema-card">
      <div class="tema-card__cabecera">
        <div class="tema-card__titulo-wrap">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color:#f08a3c; flex-shrink:0;">
            <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
            <path d="M5 5h6M5 8h6M5 11h4"/>
          </svg>
          <span class="tema-card__materia">Matemática</span>
          <span class="tema-card__anio tema-card__anio--naranja">4° Año</span>
        </div>
      </div>
      <ul class="tema-lista" id="lista-Matemática">
        <li class="tema-item" data-materia="Matemática">
          <span class="tema-num">1</span>
          <span class="tema-texto">Ecuaciones de segundo grado</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
        <li class="tema-item" data-materia="Matemática">
          <span class="tema-num">2</span>
          <span class="tema-texto">Sistemas de ecuaciones lineales</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
        <li class="tema-item" data-materia="Matemática">
          <span class="tema-num">3</span>
          <span class="tema-texto">Funciones cuadráticas y su representación</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
        <li class="tema-item" data-materia="Matemática">
          <span class="tema-num">4</span>
          <span class="tema-texto">Trigonometría básica (seno, coseno, tangente)</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
        <li class="tema-item" data-materia="Matemática">
          <span class="tema-num">5</span>
          <span class="tema-texto">Números complejos</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
      </ul>
      <div class="tema-card__footer">
        <span class="tema-count" id="count-Matemática">5 temas cargados</span>
        <span class="tema-examen tema-examen--naranja">Examen: 04 ABR</span>
      </div>
    </div>

    <!-- Card Física -->
    <div class="tema-card">
      <div class="tema-card__cabecera">
        <div class="tema-card__titulo-wrap">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color:#4a8cf0; flex-shrink:0;">
            <circle cx="8" cy="8" r="3"/>
            <path d="M8 1v2M8 13v2M1 8h2M13 8h2"/>
          </svg>
          <span class="tema-card__materia">Física</span>
          <span class="tema-card__anio tema-card__anio--azul">4° Año</span>
        </div>
      </div>
      <ul class="tema-lista" id="lista-Física">
        <li class="tema-item" data-materia="Física">
          <span class="tema-num">1</span>
          <span class="tema-texto">Cinemática: movimiento rectilíneo uniforme</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
        <li class="tema-item" data-materia="Física">
          <span class="tema-num">2</span>
          <span class="tema-texto">Leyes de Newton</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
        <li class="tema-item" data-materia="Física">
          <span class="tema-num">3</span>
          <span class="tema-texto">Energía cinética y potencial</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
      </ul>
      <div class="tema-card__footer">
        <span class="tema-count" id="count-Física">3 temas cargados</span>
        <span class="tema-examen tema-examen--azul">Examen: 18 ABR</span>
      </div>
    </div>

    <!-- Card Álgebra -->
    <div class="tema-card">
      <div class="tema-card__cabecera">
        <div class="tema-card__titulo-wrap">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="color:#4acf7a; flex-shrink:0;">
            <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
            <path d="M5 5h6M5 8h4M5 11h3"/>
          </svg>
          <span class="tema-card__materia">Álgebra</span>
          <span class="tema-card__anio tema-card__anio--verde">5° Año</span>
        </div>
      </div>
      <ul class="tema-lista" id="lista-Álgebra">
        <li class="tema-item" data-materia="Álgebra">
          <span class="tema-num">1</span>
          <span class="tema-texto">Logaritmos</span>
          <button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 2l12 12M14 2L2 14"/>
            </svg>
          </button>
        </li>
      </ul>
      <div class="tema-card__footer">
        <span class="tema-count" id="count-Álgebra">1 tema cargado</span>
        <span class="tema-examen tema-examen--verde">Examen: 02 MAY</span>
      </div>
    </div>

  </div>

  <!-- TOAST: Tema eliminado -->
  <div class="toast-eliminado" id="toast-eliminado">
    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
      <path d="M2 4h12M5 4V2h6v2M6 7v5M10 7v5M3 4l1 9a1 1 0 001 1h6a1 1 0 001-1l1-9"/>
    </svg>
    Tema eliminado
  </div>

   <!-- TOAST: Tema agregado -->
  <div class="toast-agregado" id="toast-agregado">
  <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
    <path d="M2 8l4 4 8-8"/>
  </svg>
  Tema agregado
  </div>

  <!-- MODAL AGREGAR TEMA -->
  <div class="modal-overlay" id="modal-tema-overlay" onclick="cerrarModalTema()">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <span class="modal-titulo">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
            <path d="M5 5h6M5 8h4M5 11h3"/>
          </svg>
          Agregar Tema
        </span>
        <button class="modal-cerrar" onclick="cerrarModalTema()">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M2 2l12 12M14 2L2 14"/>
          </svg>
        </button>
      </div>
      <div class="modal-datos" style="margin-bottom:1.2rem;">
        <div style="display:flex; flex-direction:column; gap:6px; margin-bottom:1rem;">
          <label style="font-size:12px; color:#7a5a45; font-weight:600;">Materia</label>
          <select id="tema-materia-select" class="tema-select">
            <option value="Matemática">Matemática</option>
            <option value="Física">Física</option>
            <option value="Álgebra">Álgebra</option>
          </select>
        </div>
        <div style="display:flex; flex-direction:column; gap:6px;">
          <label style="font-size:12px; color:#7a5a45; font-weight:600;">Tema a Evaluar</label>
          <input type="text" id="tema-input" class="tema-input-field" placeholder="Ej: Ecuaciones de segundo grado...">
        </div>
      </div>
      <div class="modal-footer" style="justify-content:space-between;">
        <button class="modal-btn-cerrar" onclick="cerrarModalTema()">Cancelar</button>
        <button class="btn-agregar-tema" onclick="agregarTema()">Agregar Tema</button>
      </div>
    </div>
  </div>
</div>




<!-- ========== SECCIÓN REGISTRAR NOTAS ========== -->
<div class="main-content page" id="page-notas">
  <div class="page-header">
    <h1 class="page-titulo">Registrar Notas</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <!-- SELECTOR MATERIA -->
  <div class="notas-selector-wrap">
    <div style="display:flex;flex-direction:column;gap:6px;">
      <label class="notas-label">Materia</label>
      <select id="notas-materia-select" class="tema-select" onchange="renderNotas()">
        <option value="Matemática">Matemática · 4° Año · 04 ABR 2026</option>
        <option value="Física">Física · 4° Año · 18 ABR 2026</option>
        <option value="Álgebra">Álgebra · 5° Año · 02 MAY 2026</option>
      </select>
    </div>
  </div>

  <!-- LEYENDA -->
  <div class="notas-leyenda">
    <span class="notas-leyenda__item">
      <span class="notas-leyenda__dot" style="background:#4acf7a;"></span>
      Aprobado (≥ 6)
    </span>
    <span class="notas-leyenda__item">
      <span class="notas-leyenda__dot" style="background:#cf4a4a;"></span>
      Desaprobado (< 5)
    </span>
    <span class="notas-leyenda__item">
      <span class="notas-leyenda__dot" style="background:#7a5a45;"></span>
      Sin nota
    </span>
  </div>

  <!-- TABLA DE NOTAS -->
  <div class="notas-tabla-wrap">
    <div class="notas-tabla-header" id="notas-tabla-header">
      <!-- Generado por JS -->
    </div>
    <table class="alumnos-tabla">
      <thead>
        <tr>
          <th>Alumno</th>
          <th>DNI</th>
          <th>Turno</th>
          <th>Nota (1-10)</th>
          <th>Estado</th>
          <th>Observaciones</th>
        </tr>
      </thead>
      <tbody id="tabla-notas-body"></tbody>
    </table>

    <!-- RESUMEN -->
    <div class="notas-resumen" id="notas-resumen"></div>
  </div>

</div>




<!-- ========== SECCIÓN MI PERFIL ========== -->
<div class="main-content page" id="page-perfil">
  <div class="page-header">
    <h1 class="page-titulo">Mi Perfil</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <!-- CARD PRINCIPAL -->
  <div class="perfil-card-principal">
    <div class="perfil-avatar">PP</div>
    <div class="perfil-info">
      <h2 class="perfil-nombre">Profe Perea</h2>
      <p class="perfil-sub">Profesor · EduPrevias</p>
    </div>
  </div>

  <!-- GRILLA DE DATOS -->
  <div class="perfil-grilla">

    <div class="perfil-dato">
      <span class="perfil-dato__label">Nombre Completo</span>
      <span class="perfil-dato__valor">Profe Perea</span>
    </div>

    <div class="perfil-dato">
      <span class="perfil-dato__label">DNI</span>
      <span class="perfil-dato__valor">30.456.789</span>
    </div>

    <div class="perfil-dato">
      <span class="perfil-dato__label">Correo Electrónico</span>
      <span class="perfil-dato__valor">profe.perea@escuela.edu</span>
    </div>

    <div class="perfil-dato">
      <span class="perfil-dato__label">Teléfono</span>
      <span class="perfil-dato__valor">+54 9 11 5678-9012</span>
    </div>

  </div>
</div>





<script>
  /* ===== DATOS DE ALUMNOS ===== */
  var alumnos = [
    { nombre:'Lucía Rodríguez',    iniciales:'LR', color:'#f08a3c', dni:'45.678.901', anio:'4° Año', materia:'Matemática', turno:'Tarde',  estado:'Inscripta', nota:9  },
    { nombre:'Martín Pérez',       iniciales:'MP', color:'#4a8cf0', dni:'46.123.456', anio:'4° Año', materia:'Matemática', turno:'Tarde',  estado:'Inscripto', nota:6  },
    { nombre:'Carlos Flores',      iniciales:'CF', color:'#4acf7a', dni:'44.987.654', anio:'4° Año', materia:'Matemática', turno:'Tarde',  estado:'Inscripto', nota:7  },
    { nombre:'Valentina González', iniciales:'VG', color:'#9b59b6', dni:'47.234.567', anio:'4° Año', materia:'Matemática', turno:'Tarde',  estado:'Inscripta', nota:8  },
    { nombre:'Ana Suárez',         iniciales:'AS', color:'#4acf7a', dni:'45.111.222', anio:'4° Año', materia:'Física',     turno:'Mañana', estado:'Inscripta', nota:3  },
    { nombre:'Roberto Díaz',       iniciales:'RD', color:'#f08a3c', dni:'46.555.333', anio:'4° Año', materia:'Física',     turno:'Tarde',  estado:'Inscripto', nota:5  },
    { nombre:'Juan López',         iniciales:'JL', color:'#9b59b6', dni:'47.888.999', anio:'5° Año', materia:'Álgebra',   turno:'Tarde',  estado:'Inscripto', nota:'—' },
    { nombre:'Sofía Martínez',     iniciales:'SM', color:'#e74c3c', dni:'48.012.345', anio:'5° Año', materia:'Álgebra',   turno:'Mañana', estado:'Inscripta', nota:'—' },
    { nombre:'Diego Romero',       iniciales:'DR', color:'#4a8cf0', dni:'45.321.654', anio:'4° Año', materia:'Matemática', turno:'Tarde', estado:'Inscripto', nota:4  },
    { nombre:'Camila Torres',      iniciales:'CT', color:'#f08a3c', dni:'46.789.012', anio:'4° Año', materia:'Física',    turno:'Tarde',  estado:'Inscripta', nota:9  },
    { nombre:'Nicolás Herrera',    iniciales:'NH', color:'#4acf7a', dni:'47.456.789', anio:'5° Año', materia:'Álgebra',   turno:'Mañana', estado:'Inscripto', nota:6  },
    { nombre:'Florencia Vega',     iniciales:'FV', color:'#9b59b6', dni:'48.123.456', anio:'5° Año', materia:'Álgebra',   turno:'Tarde',  estado:'Inscripta', nota:7  },
  ];

  var paginaActual = 1;
  var porPagina = 10;
  var filtroActual = 'todas';
  var busquedaActual = '';

  function alumnosFiltrados() {
    return alumnos.filter(function(a) {
      var matchMateria = filtroActual === 'todas' || a.materia === filtroActual;
      var matchBusqueda = a.nombre.toLowerCase().includes(busquedaActual.toLowerCase());
      return matchMateria && matchBusqueda;
    });
  }

  function colorMateria(m) {
    if (m === 'Matemática') return 'chip--naranja';
    if (m === 'Física')     return 'chip--azul';
    return 'chip--verde';
  }

  function renderTabla() {
    var lista = alumnosFiltrados();
    var total = lista.length;
    var totalPaginas = Math.ceil(total / porPagina);
    if (paginaActual > totalPaginas) paginaActual = 1;
    var desde = (paginaActual - 1) * porPagina;
    var hasta = Math.min(desde + porPagina, total);
    var pagina = lista.slice(desde, hasta);

    var tbody = document.getElementById('tabla-alumnos-body');
    if (!tbody) return;
    tbody.innerHTML = '';

    pagina.forEach(function(a, idx) {
      var tr = document.createElement('tr');
      tr.innerHTML =
        '<td><div class="tabla-alumno-celda">' +
          '<div class="nota-row__avatar" style="background:' + a.color + ';width:32px;height:32px;font-size:11px;">' + a.iniciales + '</div>' +
          '<span>' + a.nombre + '</span>' +
        '</div></td>' +
        '<td>' + a.dni + '</td>' +
        '<td>' + a.anio + '</td>' +
        '<td><span class="chip ' + colorMateria(a.materia) + '">' + a.materia + '</span></td>' +
        '<td>' + a.turno + '</td>' +
        '<td><span class="estado-badge">' +
          '<svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>' +
          ' ' + a.estado +
        '</span></td>' +
        '<td><button class="btn-ver" onclick="abrirModal(' + (desde + idx) + ', \'' + filtroActual + '\', \'' + busquedaActual + '\')">Ver</button></td>';
      tbody.appendChild(tr);
    });

    /* Info paginación */
    var info = document.getElementById('paginacion-info');
    if (info) info.textContent = total === 0
      ? 'Sin resultados'
      : 'Mostrando ' + (desde + 1) + ' a ' + hasta + ' de ' + total + ' alumnos inscriptos';

    /* Botones paginación */
    var cont = document.getElementById('paginacion-botones');
    if (!cont) return;
    cont.innerHTML = '';

    var btnAnterior = document.createElement('button');
    btnAnterior.className = 'pag-btn' + (paginaActual === 1 ? ' pag-btn--dis' : '');
    btnAnterior.textContent = 'Anterior';
    btnAnterior.disabled = paginaActual === 1;
    btnAnterior.onclick = function() { paginaActual--; renderTabla(); };
    cont.appendChild(btnAnterior);

    for (var i = 1; i <= totalPaginas; i++) {
      (function(num) {
        var b = document.createElement('button');
        b.className = 'pag-btn' + (num === paginaActual ? ' pag-btn--activo' : '');
        b.textContent = num;
        b.onclick = function() { paginaActual = num; renderTabla(); };
        cont.appendChild(b);
      })(i);
    }

    var btnSig = document.createElement('button');
    btnSig.className = 'pag-btn' + (paginaActual === totalPaginas || totalPaginas === 0 ? ' pag-btn--dis' : '');
    btnSig.textContent = 'Siguiente';
    btnSig.disabled = paginaActual === totalPaginas || totalPaginas === 0;
    btnSig.onclick = function() { paginaActual++; renderTabla(); };
    cont.appendChild(btnSig);
  }

  /* Filtros */
  document.addEventListener('click', function(e) {
    if (e.target.closest('.filtro-btn')) {
      var btn = e.target.closest('.filtro-btn');
      document.querySelectorAll('.filtro-btn').forEach(function(b) { b.classList.remove('filtro-btn--activo'); });
      btn.classList.add('filtro-btn--activo');
      filtroActual = btn.dataset.materia;
      paginaActual = 1;
      renderTabla();
    }
  });

  /* Buscador */
  document.addEventListener('input', function(e) {
    if (e.target.id === 'buscador-alumno') {
      busquedaActual = e.target.value;
      paginaActual = 1;
      renderTabla();
    }
  });

  /* Modal */
  var _listaModal = [];
  function abrirModal(idxGlobal, filtro, busqueda) {
    var lista = alumnos.filter(function(a) {
      var matchMateria = filtro === 'todas' || a.materia === filtro;
      var matchBusqueda = a.nombre.toLowerCase().includes(busqueda.toLowerCase());
      return matchMateria && matchBusqueda;
    });
    var a = lista[idxGlobal];
    if (!a) return;
    document.getElementById('modal-avatar').textContent = a.iniciales;
    document.getElementById('modal-avatar').style.background = a.color;
    document.getElementById('modal-nombre').textContent = a.nombre;
    document.getElementById('modal-dni').textContent = 'DNI: ' + a.dni;
    document.getElementById('modal-materia').textContent = a.materia;
    document.getElementById('modal-anio').textContent = a.anio;
    document.getElementById('modal-turno').textContent = a.turno;
    var notaEl = document.getElementById('modal-nota');
    notaEl.textContent = a.nota;
    notaEl.style.color = typeof a.nota === 'number' ? '#f08a3c' : '#7a5a45';
    document.getElementById('modal-overlay').classList.add('modal-overlay--activo');
  }

  function cerrarModal() {
    document.getElementById('modal-overlay').classList.remove('modal-overlay--activo');
  }

  /* ===== NAVEGACIÓN ===== */
  function mostrarPagina(pageId) {
    document.querySelectorAll('.page').forEach(function(p) { p.classList.remove('active'); });
    var pagina = document.getElementById('page-' + pageId);
    if (pagina) pagina.classList.add('active');
    if (pageId === 'alumnos') renderTabla();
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
    navegarA(pageId);
  }

  document.querySelectorAll('.nav__item[data-page]').forEach(function(item) {
    item.addEventListener('click', function() { navegarA(this.dataset.page); });
  });


  /* ===== TEMAS A EVALUAR ===== */
  function eliminarTema(btn) {
    var li = btn.closest('.tema-item');
    var materia = li.dataset.materia;
    li.remove();
    actualizarContador(materia);
    mostrarToast();
  }

  function actualizarContador(materia) {
    var lista = document.getElementById('lista-' + materia);
    var counter = document.getElementById('count-' + materia);
    if (!lista || !counter) return;
    var items = lista.querySelectorAll('.tema-item');
    // renumerar
    items.forEach(function(item, i) {
      item.querySelector('.tema-num').textContent = i + 1;
    });
    var n = items.length;
    counter.textContent = n === 1 ? '1 tema cargado' : n + ' temas cargados';
  }

  function mostrarToast() {
    var t = document.getElementById('toast-eliminado');
    t.classList.add('toast-visible');
    setTimeout(function() { t.classList.remove('toast-visible'); }, 2500);
  }

  function abrirModalTema() {
    document.getElementById('tema-input').value = '';
    document.getElementById('modal-tema-overlay').classList.add('modal-overlay--activo');
  }

  function cerrarModalTema() {
    document.getElementById('modal-tema-overlay').classList.remove('modal-overlay--activo');
  }

  function agregarTema() {
  var materia = document.getElementById('tema-materia-select').value;
  var texto = document.getElementById('tema-input').value.trim();
  if (!texto) return;
  var lista = document.getElementById('lista-' + materia);
  if (!lista) return;
  var n = lista.querySelectorAll('.tema-item').length + 1;
  var li = document.createElement('li');
  li.className = 'tema-item';
  li.dataset.materia = materia;
  li.innerHTML =
    '<span class="tema-num">' + n + '</span>' +
    '<span class="tema-texto">' + texto + '</span>' +
    '<button class="tema-eliminar" onclick="eliminarTema(this)" title="Eliminar">' +
      '<svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">' +
        '<path d="M2 2l12 12M14 2L2 14"/>' +
      '</svg>' +
    '</button>';
  lista.appendChild(li);
  actualizarContador(materia);
  cerrarModalTema();
  mostrarToastAgregado();
}

function mostrarToastAgregado() {
  var t = document.getElementById('toast-agregado');
  t.classList.add('toast-visible');
  setTimeout(function() { t.classList.remove('toast-visible'); }, 2500);
}



/* ===== EXÁMENES ===== */
  var examenes = [
    { fecha:'04 ABR 2026', fechaISO:'2026-04-04', materia:'Matemática', aula:'Aula 12', horario:'08:00 hs', alumnos:'8 inscriptos', estado:'proximo' },
    { fecha:'18 ABR 2026', fechaISO:'2026-04-18', materia:'Física',     aula:'Aula 7',  horario:'10:00 hs', alumnos:'6 inscriptos', estado:'proximo' },
    { fecha:'02 MAY 2026', fechaISO:'2026-05-02', materia:'Álgebra',    aula:'Aula 3',  horario:'09:00 hs', alumnos:'4 inscriptos', estado:'proximo' },
    { fecha:'15 MAR 2026', fechaISO:'2026-03-15', materia:'Matemática', aula:'Aula 12', horario:'08:00 hs', alumnos:'10 inscriptos', estado:'finalizado' },
    { fecha:'01 MAR 2026', fechaISO:'2026-03-01', materia:'Física',     aula:'Aula 7',  horario:'10:00 hs', alumnos:'7 inscriptos', estado:'finalizado' },
  ];

  var examenPagina = 1;
  var examenPorPagina = 6;
  var examenFiltro = 'todos';

  function examenesFiltrados() {
    return examenes.filter(function(e) {
      return examenFiltro === 'todos' || e.estado === examenFiltro;
    });
  }

  function colorMateriaExamen(m) {
    if (m === 'Matemática') return 'chip--naranja';
    if (m === 'Física')     return 'chip--azul';
    return 'chip--verde';
  }

  function renderExamenes() {
    var lista = examenesFiltrados();
    var total = lista.length;
    var totalPags = Math.ceil(total / examenPorPagina) || 1;
    if (examenPagina > totalPags) examenPagina = 1;
    var desde = (examenPagina - 1) * examenPorPagina;
    var hasta = Math.min(desde + examenPorPagina, total);
    var pagina = lista.slice(desde, hasta);

    var tbody = document.getElementById('tabla-examenes-body');
    if (!tbody) return;
    tbody.innerHTML = '';

    pagina.forEach(function(e) {
      var tr = document.createElement('tr');
      var estadoClass = e.estado === 'proximo' ? 'estado-proximo' : 'estado-finalizado';
      var estadoLabel = e.estado === 'proximo' ? 'Próximo' : 'Finalizado';
      tr.innerHTML =
        '<td style="font-weight:600;color:#f3c3a3;">' + e.fecha + '</td>' +
        '<td><span class="chip ' + colorMateriaExamen(e.materia) + '">' + e.materia + '</span></td>' +
        '<td>' + e.aula + '</td>' +
        '<td>' + e.horario + '</td>' +
        '<td>' + e.alumnos + '</td>' +
        '<td><span class="examen-estado ' + estadoClass + '">' + estadoLabel + '</span></td>';
      tbody.appendChild(tr);
    });

    var info = document.getElementById('examenes-info');
    if (info) info.textContent = total === 0 ? 'Sin resultados' : 'Mostrando ' + (desde + 1) + ' a ' + hasta + ' de ' + total + ' exámenes';

    var cont = document.getElementById('examenes-botones');
    if (!cont) return;
    cont.innerHTML = '';

    var btnAnt = document.createElement('button');
    btnAnt.className = 'pag-btn' + (examenPagina === 1 ? ' pag-btn--dis' : '');
    btnAnt.textContent = 'Anterior';
    btnAnt.disabled = examenPagina === 1;
    btnAnt.onclick = function() { examenPagina--; renderExamenes(); };
    cont.appendChild(btnAnt);

    for (var i = 1; i <= totalPags; i++) {
      (function(num) {
        var b = document.createElement('button');
        b.className = 'pag-btn' + (num === examenPagina ? ' pag-btn--activo' : '');
        b.textContent = num;
        b.onclick = function() { examenPagina = num; renderExamenes(); };
        cont.appendChild(b);
      })(i);
    }

    var btnSig = document.createElement('button');
    btnSig.className = 'pag-btn' + (examenPagina === totalPags ? ' pag-btn--dis' : '');
    btnSig.textContent = 'Siguiente';
    btnSig.disabled = examenPagina === totalPags;
    btnSig.onclick = function() { examenPagina++; renderExamenes(); };
    cont.appendChild(btnSig);
  }

  /* Filtros de exámenes */
  document.addEventListener('click', function(e) {
    if (e.target.closest('.filtro-examen')) {
      var btn = e.target.closest('.filtro-examen');
      document.querySelectorAll('.filtro-examen').forEach(function(b) { b.classList.remove('filtro-examen--activo'); });
      btn.classList.add('filtro-examen--activo');
      examenFiltro = btn.dataset.filtro;
      examenPagina = 1;
      renderExamenes();
    }
  });

  function abrirModalExamen() {
    document.getElementById('examen-aula').value = '';
    document.getElementById('examen-fecha').value = '';
    document.getElementById('examen-hora').value = '';
    document.getElementById('modal-examen-overlay').classList.add('modal-overlay--activo');
  }

  function cerrarModalExamen() {
    document.getElementById('modal-examen-overlay').classList.remove('modal-overlay--activo');
  }

  function agregarExamen() {
    var materia = document.getElementById('examen-materia').value;
    var fecha = document.getElementById('examen-fecha').value;
    var hora = document.getElementById('examen-hora').value;
    var aula = document.getElementById('examen-aula').value.trim();
    if (!fecha || !hora || !aula) return;

    var d = new Date(fecha + 'T00:00:00');
    var meses = ['ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];
    var fechaLabel = ('0' + (d.getDate()+1)).slice(-2) + ' ' + meses[d.getMonth()] + ' ' + d.getFullYear();

    examenes.unshift({
      fecha: fechaLabel,
      fechaISO: fecha,
      materia: materia.split(' ·')[0],
      aula: aula,
      horario: hora + ' hs',
      alumnos: '0 inscriptos',
      estado: 'proximo'
    });

    examenPagina = 1;
    renderExamenes();
    cerrarModalExamen();

    var t = document.getElementById('toast-examen-agregado');
    t.classList.add('toast-visible');
    setTimeout(function() { t.classList.remove('toast-visible'); }, 2500);
  }

  /* Render al navegar a exámenes */
  var _origMostrar = mostrarPagina;
  mostrarPagina = function(pageId) {
    _origMostrar(pageId);
    if (pageId === 'examenes') renderExamenes();
  };



  /* ===== REGISTRAR NOTAS ===== */
  var notasData = {
    'Matemática': [
      { nombre:'Lucía Rodríguez',   iniciales:'LR', color:'#f08a3c', dni:'45.678.901', turno:'Tarde',  nota:9,  obs:'Excelente desempeño' },
      { nombre:'Martín Pérez',      iniciales:'MP', color:'#4a8cf0', dni:'46.123.456', turno:'Tarde',  nota:6,  obs:'' },
      { nombre:'Carlos Flores',     iniciales:'CF', color:'#4acf7a', dni:'44.987.654', turno:'Tarde',  nota:4,  obs:'Justo el mínimo' },
      { nombre:'Valentina González',iniciales:'VG', color:'#9b59b6', dni:'47.234.567', turno:'Tarde',  nota:7,  obs:'' },
      { nombre:'Diego Romero',      iniciales:'DR', color:'#4a8cf0', dni:'45.321.654', turno:'Tarde',  nota:null, obs:'' },
    ],
    'Física': [
      { nombre:'Ana Suárez',   iniciales:'AS', color:'#4acf7a', dni:'45.111.222', turno:'Mañana', nota:3,  obs:'Necesita refuerzo' },
      { nombre:'Roberto Díaz', iniciales:'RD', color:'#f08a3c', dni:'46.555.333', turno:'Tarde',  nota:5,  obs:'' },
      { nombre:'Camila Torres',iniciales:'CT', color:'#f08a3c', dni:'46.789.012', turno:'Tarde',  nota:9,  obs:'' },
    ],
    'Álgebra': [
      { nombre:'Juan López',      iniciales:'JL', color:'#9b59b6', dni:'47.888.999', turno:'Tarde',  nota:null, obs:'' },
      { nombre:'Sofía Martínez',  iniciales:'SM', color:'#e74c3c', dni:'48.012.345', turno:'Mañana', nota:null, obs:'' },
      { nombre:'Nicolás Herrera', iniciales:'NH', color:'#4acf7a', dni:'47.456.789', turno:'Mañana', nota:6,  obs:'' },
      { nombre:'Florencia Vega',  iniciales:'FV', color:'#9b59b6', dni:'48.123.456', turno:'Tarde',  nota:7,  obs:'' },
    ]
  };

  function estadoNota(nota) {
    if (nota === null || nota === '') return { label:'Sin nota', clase:'estado-sin-nota', icon:'—' };
    var n = parseInt(nota);
    if (n >= 6) return { label:'Aprobado', clase:'estado-aprobado-nota', icon:'✓' };
    if (n === 5) return { label:'Regular', clase:'estado-regular-nota', icon:'~' };
    return { label:'Desaprobado', clase:'estado-desaprobado-nota', icon:'✕' };
  }

  function renderNotas() {
    var materia = document.getElementById('notas-materia-select').value;
    var alumnos = notasData[materia] || [];

    /* Header */
    var headerEl = document.getElementById('notas-tabla-header');
    var tituloMateria = materia + ' · Examen Previa · ';
    var exFecha = { 'Matemática':'04 ABR 2026', 'Física':'18 ABR 2026', 'Álgebra':'02 MAY 2026' };
    var iconMateria = materia === 'Matemática'
      ? '<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/><path d="M5 5h6M5 8h6M5 11h4"/></svg>'
      : materia === 'Física'
      ? '<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="3"/><path d="M8 1v2M8 13v2M1 8h2M13 8h2"/></svg>'
      : '<svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/><path d="M5 5h6M5 8h4M5 11h3"/></svg>';

    headerEl.innerHTML =
      '<div class="notas-tabla-titulo">' +
        iconMateria +
        '<span>' + tituloMateria + exFecha[materia] + '</span>' +
      '</div>' +
      '<span class="notas-badge-alumnos">' + alumnos.length + ' alumnos</span>';

    /* Tbody */
    var tbody = document.getElementById('tabla-notas-body');
    tbody.innerHTML = '';
    alumnos.forEach(function(a, idx) {
      var estado = estadoNota(a.nota);
      var tr = document.createElement('tr');
      tr.innerHTML =
        '<td><div class="tabla-alumno-celda">' +
          '<div class="nota-row__avatar" style="background:' + a.color + ';width:32px;height:32px;font-size:11px;">' + a.iniciales + '</div>' +
          '<span style="color:#f3c3a3;font-weight:500;">' + a.nombre + '</span>' +
        '</div></td>' +
        '<td>' + a.dni + '</td>' +
        '<td>' + a.turno + '</td>' +
        '<td>' +
          '<input type="number" min="1" max="10" class="nota-input" value="' + (a.nota !== null ? a.nota : '') + '" ' +
          'placeholder="—" data-materia="' + materia + '" data-idx="' + idx + '" ' +
          'onchange="actualizarNota(this)" oninput="actualizarNota(this)">' +
        '</td>' +
        '<td><span class="nota-estado ' + estado.clase + '">' + estado.icon + ' ' + estado.label + '</span></td>' +
        '<td><input type="text" class="obs-input" value="' + a.obs + '" placeholder="Opcional..." ' +
          'data-materia="' + materia + '" data-idx="' + idx + '" ' +
          'onchange="actualizarObs(this)"></td>';
      tbody.appendChild(tr);
    });

    renderResumen(materia);
  }

  function actualizarNota(input) {
    var materia = input.dataset.materia;
    var idx = parseInt(input.dataset.idx);
    var val = input.value.trim();
    notasData[materia][idx].nota = val === '' ? null : parseInt(val);
    /* actualizar estado en la misma fila */
    var estado = estadoNota(notasData[materia][idx].nota);
    var estadoEl = input.closest('tr').querySelector('.nota-estado');
    estadoEl.className = 'nota-estado ' + estado.clase;
    estadoEl.textContent = estado.icon + ' ' + estado.label;
    renderResumen(materia);
  }

  function actualizarObs(input) {
    var materia = input.dataset.materia;
    var idx = parseInt(input.dataset.idx);
    notasData[materia][idx].obs = input.value;
  }

  function renderResumen(materia) {
    var alumnos = notasData[materia] || [];
    var aprobados = alumnos.filter(function(a) { return a.nota !== null && a.nota >= 6; }).length;
    var desaprobados = alumnos.filter(function(a) { return a.nota !== null && a.nota < 6; }).length;
    var sinNota = alumnos.filter(function(a) { return a.nota === null; }).length;
    var total = alumnos.length;
    var conNota = alumnos.filter(function(a) { return a.nota !== null; });
    var promedio = conNota.length > 0
      ? (conNota.reduce(function(s,a){ return s + a.nota; }, 0) / conNota.length).toFixed(1)
      : '—';

    var resEl = document.getElementById('notas-resumen');
    resEl.innerHTML =
      '<div class="notas-resumen-card">' +
        '<span class="notas-resumen-label">Aprobados</span>' +
        '<span class="notas-resumen-val notas-resumen-val--verde">' + aprobados + ' / ' + total + '</span>' +
        '<svg width="22" height="22" viewBox="0 0 16 16" fill="none" stroke="#4acf7a" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>' +
      '</div>' +
      '<div class="notas-resumen-card">' +
        '<span class="notas-resumen-label">Desaprobados</span>' +
        '<span class="notas-resumen-val notas-resumen-val--rojo">' + desaprobados + ' / ' + total + '</span>' +
        '<svg width="22" height="22" viewBox="0 0 16 16" fill="none" stroke="#cf4a4a" stroke-width="2"><path d="M2 2l12 12M14 2L2 14"/></svg>' +
      '</div>' +
      '<div class="notas-resumen-card">' +
        '<span class="notas-resumen-label">Sin nota</span>' +
        '<span class="notas-resumen-val notas-resumen-val--gris">' + sinNota + ' / ' + total + '</span>' +
        '<svg width="22" height="22" viewBox="0 0 16 16" fill="none" stroke="#7a5a45" stroke-width="2"><circle cx="8" cy="8" r="6"/><path d="M8 5v4M8 11v1"/></svg>' +
      '</div>';
  }

  /* render al navegar */
  var _origMostrar2 = mostrarPagina;
  mostrarPagina = function(pageId) {
    _origMostrar2(pageId);
    if (pageId === 'notas') renderNotas();
  };



  navegarA('inicio');
</script>


</body>
</html>

