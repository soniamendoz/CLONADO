<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="alumno.css">
    <title>Interfaz Alumno</title>
</head>
<body>
    
<!---------- BARRA LATERAL (NAV) ---------->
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
    <div class="nav__item" data-target="page-inicio" onclick="navegarA('page-inicio')">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <rect x="1" y="1" width="6" height="6" rx="1"/>
        <rect x="9" y="1" width="6" height="6" rx="1"/>
        <rect x="1" y="9" width="6" height="6" rx="1"/>
        <rect x="9" y="9" width="6" height="6" rx="1"/>
      </svg>
      Inicio
    </div>

    <!-- Materias Previas -->
    <div class="nav__item" data-target="page-materias-previas" onclick="navegarA('page-materias-previas')">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h6M5 11h4"/>
      </svg>
      Materias Previas
    </div>

    <!-- Exámenes -->
    <div class="nav__item" data-target="page-examenes" onclick="navegarA('page-examenes')">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <rect x="2" y="3" width="12" height="11" rx="1"/>
        <path d="M5 3V1M11 3V1M2 7h12"/>
      </svg>
      Exámenes
    </div>


    <!-- Resultados -->
    <div class="nav__item" data-target="page-resultados" onclick="navegarA('page-resultados')">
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
    <div class="nav__item" data-target="page-perfil" onclick="navegarA('page-perfil')">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="8" cy="5" r="3"/>
        <path d="M2 14c0-3 2.7-5 6-5s6 2 6 5"/>
      </svg>
      Mi Perfil
    </div>

    <!-- Cerrar Sesión -->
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
    <div class="usuario__avatar">LR</div>
    <div>
      <div class="usuario__nombre">Lucia Rodriguez</div>
      <div class="usuario__rol">5° Año</div>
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
      <h2 class="saludo-card__nombre">¡Hola, Lucía!</h2>
      <p class="saludo-card__fecha">Lunes, 18 de mayo de 2026 · Turno Tarde</p>
    </div>
    <div class="saludo-card__stats">
      <div class="stat-item">
        <span class="stat-item__numero">2</span>
        <span class="stat-item__label">PREVIAS INSCRIPTAS</span>
      </div>
      <div class="stat-item">
        <span class="stat-item__numero">—</span>
        <span class="stat-item__label">DÍAS AL PRÓX. EXAMEN</span>
      </div>
    </div>
  </div>

  <!-- GRILLA: Mis Previas + Próximos Exámenes -->
  <div class="inicio-grilla">

    <!-- Panel Mis Previas -->
    <div class="panel">
      <div class="panel__cabecera">
        <span class="panel__titulo">
          <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0;opacity:0.8;vertical-align:middle;margin-right:6px;">
            <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
            <path d="M5 5h6M5 8h6M5 11h4"/>
          </svg>
          Mis Previas
        </span>
        <a href="#" class="panel__ver-todo" onclick="navegarA('page-materias-previas'); return false;">Ver todo</a>
      </div>

      <div class="panel__lista">
        <div class="previa-row">
          <div class="previa-row__barra"></div>
          <div class="previa-row__info">
            <span class="previa-row__nombre">Matemática</span>
            <span class="previa-row__sub">4° Año · Prof. García</span>
          </div>
          <span class="chip chip--inscripta">Inscripta</span>
        </div>

        <div class="previa-row">
          <div class="previa-row__barra"></div>
          <div class="previa-row__info">
            <span class="previa-row__nombre">Física</span>
            <span class="previa-row__sub">4° Año · Prof. Molina</span>
          </div>
          <span class="chip chip--inscripta">Inscripta</span>
        </div>
      </div>

      <!-- Barra de cupos -->
      <div class="cupos">
        <div class="cupos__encabezado">
          <span class="cupos__label">Cupos utilizados</span>
          <span class="cupos__numero">2 / 2</span>
        </div>
        <div class="cupos__barra-bg">
          <div class="cupos__barra-fill"></div>
        </div>
        <p class="cupos__aviso">Cupo máximo alcanzado</p>
      </div>
    </div>

    <!-- Panel Próximos Exámenes -->
    <div class="panel">
      <div class="panel__cabecera">
        <span class="panel__titulo">
          <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0;opacity:0.8;vertical-align:middle;margin-right:6px;">
            <rect x="2" y="3" width="12" height="11" rx="1"/>
            <path d="M5 3V1M11 3V1M2 7h12"/>
          </svg>
          Próximos Exámenes
        </span>
        <a href="#" class="panel__ver-todo" onclick="navegarA('page-examenes'); return false;">Ver todo</a>
      </div>

      <div class="panel__lista">
        <div class="examen-row">
          <div class="examen-row__fecha">
            <span class="examen-row__dia">04</span>
            <span class="examen-row__mes">ABR</span>
          </div>
          <div class="examen-row__info">
            <span class="examen-row__nombre">Matemática (Previa)</span>
            <span class="examen-row__sub">08:00 hs · Aula 12 · Prof. García</span>
          </div>
          <span class="chip chip--dias">0 días</span>
        </div>

        <div class="examen-row">
          <div class="examen-row__fecha">
            <span class="examen-row__dia">18</span>
            <span class="examen-row__mes">ABR</span>
          </div>
          <div class="examen-row__info">
            <span class="examen-row__nombre">Física (Previa)</span>
            <span class="examen-row__sub">10:00 hs · Aula 7 · Prof. Molina</span>
          </div>
          <span class="chip chip--dias">0 días</span>
        </div>
      </div>
    </div>

  </div>
</div>



<!-- ========== SECCIÓN MATERIAS PREVIAS ========== -->
<div class="main-content page" id="page-materias-previas">

  <div class="page-header">
  <h1 class="page-titulo">Materias Previas</h1>
  <div class="page-header__linea"></div>
  <button class="btn-campana" title="Notificaciones">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
      <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
      <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
    </svg>
    <span class="btn-campana__dot"></span>
  </button>
  <button class="btn-nuevo-tema" style="right: 50px;">
    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14" style="vertical-align:middle; margin-right:4px;">
      <path d="M8 2v12M2 8h12"/>
    </svg>
    Inscribirme a Previa
  </button>
</div>

  <!-- BANNER INFORMATIVO -->
  <div class="banner-info">
    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="15" height="15" style="flex-shrink:0; color:#f08a3c;">
      <circle cx="8" cy="8" r="6"/>
      <path d="M8 7v4M8 5.5v.5"/>
    </svg>
    <p>Podés inscribirte a un máximo de <strong>2 materias previas</strong>. Llevás 2/2 utilizadas.</p>
  </div>

  <!-- CUADRO: Mis Inscripciones -->
  <div class="panel mp-panel">
    <h3 class="mp-subtitulo">Mis Inscripciones</h3>
    <div class="panel__lista" id="lista-inscripciones">

      <div class="inscripcion-row" id="insc-matematica">
        <div class="inscripcion-row__barra" style="background:#f08a3c;"></div>
        <div class="inscripcion-row__info">
          <span class="inscripcion-row__nombre">Matemática</span>
          <span class="inscripcion-row__sub">4° Año · Prof. García</span>
        </div>
        <div class="inscripcion-row__acciones">
          <span class="chip chip--inscripta">Inscripta</span>
          <button class="btn-desinscribir" onclick="desinscribir('insc-matematica', 'card-matematica')">Desinscribir</button>
        </div>
      </div>

      <div class="inscripcion-row" id="insc-fisica">
        <div class="inscripcion-row__barra" style="background:#4a8cf0;"></div>
        <div class="inscripcion-row__info">
          <span class="inscripcion-row__nombre">Física</span>
          <span class="inscripcion-row__sub">4° Año · Prof. Molina</span>
        </div>
        <div class="inscripcion-row__acciones">
          <span class="chip chip--inscripta">Inscripta</span>
          <button class="btn-desinscribir" onclick="desinscribir('insc-fisica', 'card-fisica')">Desinscribir</button>
        </div>
      </div>

    </div>
  </div>

  <!-- CUADRO: Todas las materias disponibles -->
  <div class="panel mp-panel" style="margin-top:1.25rem;">
    <div class="mp-disponibles-header">
      <h3 class="mp-subtitulo">Todas las materias disponibles</h3>
      <span class="mp-hint">Seleccioná para inscribirte</span>
    </div>
    <div class="mp-cards-grid">

      <!-- Matemática — inscripta -->
<div class="mp-card" id="card-matematica">
  <div class="mp-card__top">
    <span class="mp-card__nombre">Matemática</span>
    <span class="chip chip--inscripta" id="badge-card-matematica">Inscripta</span>
  </div>
  <p class="mp-card__sub">4° Año · Prof. García</p>
  <div class="mp-card__detalle">
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <rect x="2" y="3" width="12" height="11" rx="1"/>
        <path d="M5 3V1M11 3V1M2 7h12"/>
      </svg>
      Examen: 04 ABR · 08:00 hs
    </span>
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <path d="M8 2a6 6 0 100 12A6 6 0 008 2z"/>
        <path d="M8 5v3l2 2"/>
      </svg>
      Aula 12
    </span>
  </div>
  <button class="btn-autorizacion" id="btn-card-matematica">Ver Autorización</button>
</div>

<!-- Física — inscripta -->
<div class="mp-card" id="card-fisica">
  <div class="mp-card__top">
    <span class="mp-card__nombre">Física</span>
    <span class="chip chip--inscripta" id="badge-card-fisica">Inscripta</span>
  </div>
  <p class="mp-card__sub">4° Año · Prof. Molina</p>
  <div class="mp-card__detalle">
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <rect x="2" y="3" width="12" height="11" rx="1"/>
        <path d="M5 3V1M11 3V1M2 7h12"/>
      </svg>
      Examen: 18 ABR · 10:00 hs
    </span>
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <path d="M8 2a6 6 0 100 12A6 6 0 008 2z"/>
        <path d="M8 5v3l2 2"/>
      </svg>
      Aula 7
    </span>
  </div>
  <button class="btn-autorizacion" id="btn-card-fisica">Ver Autorización</button>
</div>

<!-- Química — cupo lleno -->
<div class="mp-card mp-card--inactiva" id="card-quimica">
  <div class="mp-card__top">
    <span class="mp-card__nombre">Química</span>
  </div>
  <p class="mp-card__sub">3° Año · Prof. Romero</p>
  <div class="mp-card__detalle">
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <rect x="2" y="3" width="12" height="11" rx="1"/>
        <path d="M5 3V1M11 3V1M2 7h12"/>
      </svg>
      Examen: 10 MAY · 09:00 hs
    </span>
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <path d="M8 2a6 6 0 100 12A6 6 0 008 2z"/>
        <path d="M8 5v3l2 2"/>
      </svg>
      Aula 3
    </span>
  </div>
  <button class="btn-cupo-lleno" id="btn-card-quimica">Cupo lleno</button>
</div>

<!-- Historia — cupo lleno -->
<div class="mp-card mp-card--inactiva" id="card-historia">
  <div class="mp-card__top">
    <span class="mp-card__nombre">Historia</span>
  </div>
  <p class="mp-card__sub">3° Año · Prof. Díaz</p>
  <div class="mp-card__detalle">
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <rect x="2" y="3" width="12" height="11" rx="1"/>
        <path d="M5 3V1M11 3V1M2 7h12"/>
      </svg>
      Examen: 20 MAY · 11:00 hs
    </span>
    <span class="mp-card__dato">
      <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="12" height="12">
        <path d="M8 2a6 6 0 100 12A6 6 0 008 2z"/>
        <path d="M8 5v3l2 2"/>
      </svg>
      Aula 9
    </span>
  </div>
  <button class="btn-cupo-lleno" id="btn-card-historia">Cupo lleno</button>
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

  <!-- PANEL: Mis Próximos Exámenes -->
  <div class="panel">
    <div class="panel__cabecera">
      <span class="panel__titulo">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0;opacity:0.8;vertical-align:middle;margin-right:6px;">
          <rect x="2" y="3" width="12" height="11" rx="1"/>
          <path d="M5 3V1M11 3V1M2 7h12"/>
        </svg>
        Mis Próximos Exámenes
      </span>
    </div>

    <!-- Encabezado de tabla -->
    <div class="examenes-tabla-header">
      <span>FECHA</span>
      <span>MATERIA</span>
      <span>DOCENTE</span>
      <span>AULA</span>
      <span>HORARIO</span>
      <span>ESTADO</span>
    </div>

    <div class="panel__lista">
      <div class="examen-tabla-row">
        <span class="examen-row__dia-bold">04 ABR</span>
        <span class="examen-tabla-row__nombre">Matemática (Previa)</span>
        <span class="examen-tabla-row__sub">Prof. García</span>
        <span class="examen-tabla-row__sub">Aula 12</span>
        <span class="examen-tabla-row__sub">08:00 hs</span>
        <span class="chip chip--dias">0 días</span>
      </div>

      <div class="examen-tabla-row">
        <span class="examen-row__dia-bold">18 ABR</span>
        <span class="examen-tabla-row__nombre">Física (Previa)</span>
        <span class="examen-tabla-row__sub">Prof. Molina</span>
        <span class="examen-tabla-row__sub">Aula 7</span>
        <span class="examen-tabla-row__sub">10:00 hs</span>
        <span class="chip chip--dias">0 días</span>
      </div>
    </div>
  </div>

</div>




<!-- ========== SECCIÓN RESULTADOS ========== -->
<div class="main-content page" id="page-resultados">

  <div class="page-header">
    <h1 class="page-titulo">Resultados</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <!-- PANEL: Historial de Notas -->
  <div class="panel">
    <div class="panel__cabecera">
      <span class="panel__titulo">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="flex-shrink:0;opacity:0.8;vertical-align:middle;margin-right:6px;">
          <path d="M3 13h10"/>
          <path d="M5 10V6"/>
          <path d="M8 10V3"/>
          <path d="M11 10V8"/>
        </svg>
        Historial de Notas
      </span>
    </div>

    <div class="panel__lista">

      <!-- Matemática -->
      <div class="resultado-row">
        <div class="resultado-row__info">
          <span class="resultado-row__nombre">Matemática (Previa)</span>
          <span class="resultado-row__sub">4° Año · Prof. García</span>
          <span class="resultado-row__fecha">
            <svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2" y="3" width="12" height="11" rx="1"/>
              <path d="M5 3V1M11 3V1M2 7h12"/>
            </svg>
            04 ABR 2026
          </span>
        </div>
        <div class="resultado-row__derecha">
          <span class="resultado-nota resultado-nota--pendiente">—</span>
          <span class="resultado-badge resultado-badge--pendiente">Pendiente</span>
        </div>
      </div>

      <!-- Física -->
      <div class="resultado-row">
        <div class="resultado-row__info">
          <span class="resultado-row__nombre">Física (Previa)</span>
          <span class="resultado-row__sub">4° Año · Prof. Molina</span>
          <span class="resultado-row__fecha">
            <svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2" y="3" width="12" height="11" rx="1"/>
              <path d="M5 3V1M11 3V1M2 7h12"/>
            </svg>
            18 ABR 2026
          </span>
        </div>
        <div class="resultado-row__derecha">
          <span class="resultado-nota resultado-nota--pendiente">—</span>
          <span class="resultado-badge resultado-badge--pendiente">Pendiente</span>
        </div>
      </div>

    </div>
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
    <div class="perfil-avatar">LR</div>
    <div class="perfil-info">
      <h2 class="perfil-nombre">Lucía Rodríguez</h2>
      <p class="perfil-sub">Estudiante · EduPrevias</p>
    </div>
  </div>

  <!-- GRILLA DE DATOS -->
  <div class="perfil-grilla">

    <div class="perfil-dato">
      <span class="perfil-dato__label">Nombre Completo</span>
      <span class="perfil-dato__valor">Lucía Rodríguez</span>
    </div>

    <div class="perfil-dato">
      <span class="perfil-dato__label">DNI</span>
      <span class="perfil-dato__valor">30.456.789</span>
    </div>

    <div class="perfil-dato">
      <span class="perfil-dato__label">Correo Electrónico</span>
      <span class="perfil-dato__valor">lucia.rodriguez@gmail.com</span>
    </div>

    <div class="perfil-dato">
      <span class="perfil-dato__label">Teléfono</span>
      <span class="perfil-dato__valor">+54 9 11 5678-9012</span>
    </div>

  </div>
</div>




<!-- ========== SCRIPT ========== -->
<script>
  var cuposUsados = 2;
  var cuposMax = 2;

  // Estado de cada card: 'inscripta', 'disponible', 'cupo-lleno'
  var estadoCards = {
    'card-matematica': 'inscripta',
    'card-fisica':     'inscripta',
    'card-quimica':    'cupo-lleno',
    'card-historia':   'cupo-lleno'
  };

  // Qué fila del panel "Mis Inscripciones" corresponde a cada card
  var filaDeCard = {
    'card-matematica': 'insc-matematica',
    'card-fisica':     'insc-fisica',
    'card-quimica':    null,
    'card-historia':   null
  };

  function actualizarBannerCupos() {
    var banner = document.querySelector('.banner-info p');
    if (banner) {
      banner.innerHTML = 'Podés inscribirte a un máximo de <strong>' + cuposMax + ' materias previas</strong>. Llevás ' + cuposUsados + '/' + cuposMax + ' utilizadas.';
    }
    var fill = document.querySelector('.cupos__barra-fill');
    if (fill) fill.style.width = (cuposUsados / cuposMax * 100) + '%';
    var num = document.querySelector('.cupos__numero');
    if (num) num.textContent = cuposUsados + ' / ' + cuposMax;
    var aviso = document.querySelector('.cupos__aviso');
    if (aviso) {
      var libres = cuposMax - cuposUsados;
      aviso.textContent = libres === 0
        ? 'Cupo máximo alcanzado'
        : 'Tenés ' + libres + ' cupo' + (libres > 1 ? 's' : '') + ' disponible' + (libres > 1 ? 's' : '');
      aviso.style.color = libres === 0 ? '#f08a3c' : '#4acf7a';
    }

    // Actualizar también el stat de Inicio
    var statNumero = document.querySelector('.stat-item__numero');
    if (statNumero) statNumero.textContent = cuposUsados;

    // Si hay cupos libres, convertir "Cupo lleno" en "Inscribirme"
    // Si no hay cupos, convertir "Inscribirme" en "Cupo lleno"
    Object.keys(estadoCards).forEach(function(idCard) {
  if (estadoCards[idCard] === 'cupo-lleno' || estadoCards[idCard] === 'disponible') {
    var btn = document.getElementById('btn-' + idCard);
    if (!btn) return;
    if (cuposUsados < cuposMax) {
      btn.textContent = '+ Inscribirme';
      btn.className = 'btn-inscribirse';
      estadoCards[idCard] = 'disponible';
      document.getElementById(idCard).classList.remove('mp-card--inactiva');
      // Asignar onclick — esto es lo que faltaba
      (function(card, fila) {
        btn.onclick = function() { inscribirse(fila, card); };
      })(idCard, filaDeCard[idCard] || 'insc-' + idCard.replace('card-', ''));
    } else {
      btn.textContent = 'Cupo lleno';
      btn.className = 'btn-cupo-lleno';
      btn.onclick = null;
      estadoCards[idCard] = 'cupo-lleno';
      document.getElementById(idCard).classList.add('mp-card--inactiva');
    }
  }
});
  }

  function desinscribir(idFila, idCard) {
    // Ocultar fila en Mis Inscripciones
    var fila = document.getElementById(idFila);
    if (fila) fila.style.display = 'none';

    // Ocultar badge y cambiar botón en la card
    var card = document.getElementById(idCard);
    if (!card) return;
    var badge = card.querySelector('.chip--inscripta');
    if (badge) badge.style.display = 'none';

    var btn = document.getElementById('btn-' + idCard);
    if (btn) {
      btn.textContent = '+ Inscribirme';
      btn.className = 'btn-inscribirse';
      btn.onclick = function() { inscribirse(idFila, idCard); };
    }

    estadoCards[idCard] = 'disponible';
    card.classList.remove('mp-card--inactiva');
    cuposUsados--;
    actualizarBannerCupos();
  }

  function inscribirse(idFila, idCard) {
    if (cuposUsados >= cuposMax) {
      return; // no hace nada, el botón ya dice "Cupo lleno"
    }

    // Mostrar o crear fila en Mis Inscripciones
    var fila = document.getElementById(idFila);
    if (fila) {
      fila.style.display = '';
    } else {
      // Crear nueva fila para materias que no tenían fila previa
      var card = document.getElementById(idCard);
      var nombre = card.querySelector('.mp-card__nombre').textContent;
      var sub = card.querySelector('.mp-card__sub').textContent;
      var nuevaFila = document.createElement('div');
      nuevaFila.className = 'inscripcion-row';
      nuevaFila.id = idFila;
      nuevaFila.innerHTML =
        '<div class="inscripcion-row__barra" style="background:#7a5a45;"></div>' +
        '<div class="inscripcion-row__info">' +
          '<span class="inscripcion-row__nombre">' + nombre + '</span>' +
          '<span class="inscripcion-row__sub">' + sub + '</span>' +
        '</div>' +
        '<div class="inscripcion-row__acciones">' +
          '<span class="chip chip--inscripta">Inscripta</span>' +
          '<button class="btn-desinscribir" onclick="desinscribir(\'' + idFila + '\', \'' + idCard + '\')">Desinscribir</button>' +
        '</div>';
      document.getElementById('lista-inscripciones').appendChild(nuevaFila);
    }

    // Badge y botón en la card
    var card = document.getElementById(idCard);
    var top = card.querySelector('.mp-card__top');
    var badge = top.querySelector('.chip--inscripta');
    if (!badge) {
      badge = document.createElement('span');
      badge.className = 'chip chip--inscripta';
      top.appendChild(badge);
    }
    badge.style.display = '';
    badge.textContent = 'Inscripta';

    var btn = document.getElementById('btn-' + idCard);
    if (btn) {
      btn.textContent = 'Ver Autorización';
      btn.className = 'btn-autorizacion';
      btn.onclick = null;
    }

    estadoCards[idCard] = 'inscripta';
    card.classList.remove('mp-card--inactiva');
    cuposUsados++;
    actualizarBannerCupos();
  }

  // Asignar eventos a los botones de desinscribir del panel Mis Inscripciones
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('#insc-matematica .btn-desinscribir').onclick = function() {
      desinscribir('insc-matematica', 'card-matematica');
    };
    document.querySelector('#insc-fisica .btn-desinscribir').onclick = function() {
      desinscribir('insc-fisica', 'card-fisica');
    };

    navegarA('page-inicio');
    actualizarBannerCupos();
  });

  function navegarA(idPagina) {
    document.querySelectorAll('.page').forEach(function(p) {
      p.classList.remove('active');
    });
    var pagina = document.getElementById(idPagina);
    if (pagina) pagina.classList.add('active');

    document.querySelectorAll('.nav__item').forEach(function(item) {
      item.classList.remove('nav__item--activo');
    });
    var itemActivo = document.querySelector('.nav__item[data-target="' + idPagina + '"]');
    if (itemActivo) itemActivo.classList.add('nav__item--activo');
  }
</script>


</body>
</html>