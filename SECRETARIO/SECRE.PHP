<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secretario</title>
  <link rel="stylesheet" href="SECRE.CSS">
</head>
<body>

<!-- NAV LATERAL -->
<nav class="barra-lateral">

  <div class="logo">
    <img src="../assets/logo.png" alt="Logo EduPrevias" class="logo__imagen">
    <span class="logo__nombre">EduPrevias</span>
  </div>

  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Principal</p>

    <div class="nav__item active" onclick="switchPage('inicio', this)">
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

     <div class="nav__item" onclick="switchPage('inscripcion', this)">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
        <path d="M5 5h6M5 8h6M5 11h4"/><path d="M11 10l1 1 2-2"/>
      </svg>
      Inscripcion
    </div>
  </div>

  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Personal</p>

    <div class="nav__item" onclick="switchPage('mi-perfil', this)">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="8" cy="5" r="3"/>
        <path d="M2 14c0-3 2.7-5 6-5s6 2 6 5"/>
      </svg>
      Mi Perfil
    </div>

    <div class="nav__item nav__item--peligro" onclick="confirmarCerrarSesion()">
      <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
        <path d="M6 2H3a1 1 0 00-1 1v10a1 1 0 001 1h3M10 11l3-3-3-3M13 8H6"/>
      </svg>
      Cerrar sesión
    </div>
  </div>

  <div class="espaciador"></div>

  <div class="usuario">
    <div class="usuario__avatar">JC</div>
    <div>
      <div class="usuario__nombre">Juan Castillo</div>
      <div class="usuario__rol">Secretario</div>
    </div>
  </div>

</nav>

<!-- ===================== SECCIÓN INICIO ===================== -->
<div class="main-content page active" id="page-inicio">
  <div class="header">
    <h1>Inicio</h1>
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
      <h2>¡Hola, Administrador!</h2>
      <p>Lunes, 23 de marzo de 2026</p>
    </div>
  </div>


  <!-- Tarjetas de estadísticas -->
  <div class="grid-estadisticas">

    <div class="card">
      <div class="icono azul">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
      </div>
      <div>
        <div class="titulo-card">Alumnos inscriptos</div>
        <div class="numero">128</div>
      </div>
    </div>

    <div class="card">
      <div class="icono rojo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <line x1="17" y1="11" x2="23" y2="17"/>
          <line x1="23" y1="11" x2="17" y2="17"/>
        </svg>
      </div>
      <div>
        <div class="titulo-card">Alumnos dados de baja</div>
        <div class="numero">12</div>
      </div>
    </div>

    <div class="card">
      <div class="icono verde">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <polyline points="16 11 18 13 22 9"/>
        </svg>
      </div>
      <div>
        <div class="titulo-card">Alumnos presentados</div>
        <div class="numero">95</div>
      </div>
    </div>

    <div class="card">
      <div class="icono violeta">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="20" height="20">
          <circle cx="12" cy="8" r="6"/>
          <path d="M8 14l-2 7 6-3 6 3-2-7"/>
        </svg>
      </div>
      <div>
        <div class="titulo-card">Alumnos aprobados</div>
        <div class="numero">78</div>
      </div>
    </div>

  </div>
  <!-- Fin tarjetas de estadísticas -->

  <!-- Grilla inferior: Próximos Exámenes + Alumnos inscriptos recientemente -->
  <div class="inicio-grilla">

    <!-- Panel: Próximos Exámenes -->
    <div class="panel">
      <div class="panel__cabecera">
        <span class="panel__titulo">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="14" height="14" style="vertical-align:middle; margin-right:6px;">
            <rect x="2" y="3" width="12" height="11" rx="1"/>
            <path d="M5 3V1M11 3V1M2 7h12"/>
          </svg>
          Próximos Exámenes
        </span>
        <a href="#" class="panel__ver-todo" onclick="navegarA('mesas-examen'); return false;">Ver todo</a>
      </div>
      <div class="panel__lista">

        <div class="examen-row">
          <div class="examen-row__fecha">
            <span class="examen-row__dia">04</span>
            <span class="examen-row__mes">ABR</span>
          </div>
          <div class="examen-row__info">
            <span class="examen-row__nombre">Matemática (Previa)</span>
            <span class="examen-row__sub">08:00 hs · Aula 12 · 6 alumnos</span>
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
    <!-- Fin panel Próximos Exámenes -->

    <!-- Panel: Alumnos inscriptos recientemente -->
    <div class="panel">
      <div class="panel__cabecera">
        <span class="panel__titulo">
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="14" height="14" style="vertical-align:middle; margin-right:6px;">
            <circle cx="6" cy="5" r="3"/>
            <path d="M1 14c0-3 2.2-5 5-5M10 9l2 2 3-3"/>
          </svg>
          Alumnos inscriptos recientemente
        </span>
        <a href="#" class="panel__ver-todo" onclick="navegarA('alumnos'); return false;">Ver todo</a>
      </div>
      <div class="panel__lista">

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#e67e22;">LR</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Lucía Rodríguez</span>
            <span class="nota-row__sub">Matemática · 04 ABR</span>
          </div>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#2980b9;">MP</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Martín Pérez</span>
            <span class="nota-row__sub">Matemática · 04 ABR</span>
          </div>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#27ae60;">AS</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Ana Suárez</span>
            <span class="nota-row__sub">Física · 18 ABR</span>
          </div>
        </div>

        <div class="nota-row">
          <div class="nota-row__avatar" style="background:#8e44ad;">JL</div>
          <div class="nota-row__info">
            <span class="nota-row__nombre">Juan López</span>
            <span class="nota-row__sub">Álgebra · 02 MAY</span>
          </div>
        </div>

      </div>
    </div>
    <!-- Fin panel Alumnos inscriptos recientemente -->

  </div>
  <!-- Fin grilla inferior -->

<div class="wrap">
  <div class="grilla-abajo">

    <!-- ACTIVIDADES RECIENTES -->
    <div class="panel-b">
      <div class="panel-cabecera">
        <span class="panel-titulo">
          <i class="ti ti-activity" aria-hidden="true"></i>
          Actividades recientes
        </span>
        <a href="#" class="ver-todo">Ver todo</a>
      </div>
      <div class="act-lista">

        <div class="act-row">
          <div class="act-icono-wrap naranja"><i class="ti ti-calendar-plus" aria-hidden="true"></i></div>
          <div class="act-body">
            <div class="act-texto">Se cargó una nueva mesa: <strong>Matemática (Previa)</strong> · Aula 12</div>
            <div class="act-tiempo"><i class="ti ti-clock" style="font-size:11px; vertical-align:-1px" aria-hidden="true"></i> Hace 5 minutos · María García</div>
          </div>
          <span class="act-badge badge-naranja">Nueva mesa</span>
        </div>

        <div class="act-row">
          <div class="act-icono-wrap rojo"><i class="ti ti-user-minus" aria-hidden="true"></i></div>
          <div class="act-body">
            <div class="act-texto"><strong>Carlos Méndez</strong> fue dado de baja de <strong>Física (Previa)</strong></div>
            <div class="act-tiempo"><i class="ti ti-clock" style="font-size:11px; vertical-align:-1px" aria-hidden="true"></i> Hace 23 minutos · María García</div>
          </div>
          <span class="act-badge badge-rojo">Baja</span>
        </div>

        <div class="act-row">
          <div class="act-icono-wrap verde"><i class="ti ti-user-plus" aria-hidden="true"></i></div>
          <div class="act-body">
            <div class="act-texto"><strong>Lucía Rodríguez</strong> se inscribió en <strong>Matemática (Previa)</strong></div>
            <div class="act-tiempo"><i class="ti ti-clock" style="font-size:11px; vertical-align:-1px" aria-hidden="true"></i> Hace 1 hora · Autogestión</div>
          </div>
          <span class="act-badge badge-verde">Inscripción</span>
        </div>

        <div class="act-row">
          <div class="act-icono-wrap azul"><i class="ti ti-pencil" aria-hidden="true"></i></div>
          <div class="act-body">
            <div class="act-texto">Prof. <strong>Roberto Vega</strong> subió notas de <strong>Álgebra</strong> · 4 alumnos calificados</div>
            <div class="act-tiempo"><i class="ti ti-clock" style="font-size:11px; vertical-align:-1px" aria-hidden="true"></i> Hace 2 horas · Roberto Vega</div>
          </div>
          <span class="act-badge badge-azul">Notas</span>
        </div>

        <div class="act-row">
          <div class="act-icono-wrap verde"><i class="ti ti-user-plus" aria-hidden="true"></i></div>
          <div class="act-body">
            <div class="act-texto"><strong>Ana Suárez</strong> se inscribió en <strong>Física (Previa)</strong></div>
            <div class="act-tiempo"><i class="ti ti-clock" style="font-size:11px; vertical-align:-1px" aria-hidden="true"></i> Hace 3 horas · Autogestión</div>
          </div>
          <span class="act-badge badge-verde">Inscripción</span>
        </div>

        <div class="act-row">
          <div class="act-icono-wrap violeta"><i class="ti ti-award" aria-hidden="true"></i></div>
          <div class="act-body">
            <div class="act-texto"><strong>Martín Pérez</strong> aprobó <strong>Matemática (Previa)</strong> con nota 7</div>
            <div class="act-tiempo"><i class="ti ti-clock" style="font-size:11px; vertical-align:-1px" aria-hidden="true"></i> Ayer 18:40 · Roberto Vega</div>
          </div>
          <span class="act-badge badge-violeta">Aprobado</span>
        </div>

      </div>
    </div>

  </div>
</div>
</div>



<!-- SECCIÓN MESAS DE EXAMEN -->
<div class="main-content page" id="page-mesas-examen">

  <div class="header">
    <h1>Mesas de Examen</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <div class="mesas-toolbar">
    <div class="mesas-filtros">
      <button class="filtro-btn filtro-btn--activo" data-estado="todas">Todas</button>
      <button class="filtro-btn" data-estado="Próxima">
        <svg width="10" height="10" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg>
        Próximas
      </button>
      <button class="filtro-btn" data-estado="Finalizada">
        <svg width="10" height="10" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>
        Finalizadas
      </button>
    </div>
    <div class="mesas-buscador">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="buscador-icono"><circle cx="6.5" cy="6.5" r="4.5"/><path d="M10 10l3 3"/></svg>
      <input type="text" class="buscador-input" id="buscador-mesa" placeholder="Buscar mesa o profesor...">
    </div>

    <button class="btn-nueva-mesa" onclick="abrirModalNuevaMesa()">
  <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M8 2v12M2 8h12"/></svg>
  Nueva Mesa
</button>
  </div>

  <div class="mesas-tabla-wrap">
    <table class="mesas-tabla">
      <thead>
        <tr>
          <th>Nombre de la Mesa</th>
          <th>Fecha</th>
          <th>Horario</th>
          <th>Estado</th>
          <th>Profesor a cargo</th>
          <th>Alumnos inscriptos</th>
        </tr>
      </thead>
      <tbody id="tabla-mesas-body"></tbody>
    </table>
    <div class="mesas-paginacion">
      <span class="paginacion-info" id="mesas-paginacion-info"></span>
      <div class="paginacion-botones" id="mesas-paginacion-botones"></div>
    </div>
  </div>
</div>

<!-- SECCIÓN ALUMNOS -->
<div class="main-content page" id="page-alumnos">

  <div class="header">
    <h1>Alumnos</h1>
    <div class="page-header__linea"></div>
    <button class="btn-campana" title="Notificaciones">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
      </svg>
      <span class="btn-campana__dot"></span>
    </button>
  </div>

  <div class="grid-estadisticas grid-estadisticas--dos">
    <div class="card card--clickable card--activo" id="card-inscriptos" onclick="mostrarTablaAlumnos('inscriptos')">
      <div class="icono azul"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/></svg></div>
      <div><p class="titulo-card">Alumnos inscriptos</p><p class="numero">128</p></div>
    </div>
    <div class="card card--clickable" id="card-baja" onclick="mostrarTablaAlumnos('baja')">
      <div class="icono rojo"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="22" x2="16" y1="11" y2="11"/></svg></div>
      <div><p class="titulo-card">Alumnos dados de baja</p><p class="numero">12</p></div>
    </div>
  </div>

  <div class="alumnos-toolbar" id="toolbar-inscriptos">
    <div class="alumnos-filtros">
      <div class="select-materia-wrap">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="select-materia-icono">
          <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
          <path d="M5 5h6M5 8h6M5 11h4"/>
        </svg>
        <select class="select-materia" id="select-materia-ins" onchange="cambiarMateriaAlumno(this.value)">
          <option value="todas">Todas las materias</option>
          <option value="Matemática">Matemática</option>
          <option value="Física">Física</option>
          <option value="Álgebra">Álgebra</option>
          <option value="Historia">Historia</option>
          <option value="Química">Química</option>
          <option value="Geografía">Geografía</option>
          <option value="Biología">Biología</option>
          <option value="Lengua">Lengua</option>
          <option value="Filosofía">Filosofía</option>
          <option value="Inglés">Inglés</option>
          <option value="Informática">Informática</option>
          <option value="Ed. Física">Ed. Física</option>
        </select>
        <svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" class="select-materia-flecha"><path d="M4 6l4 4 4-4"/></svg>
      </div>
    </div>
    <div class="alumnos-buscador">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="buscador-icono"><circle cx="6.5" cy="6.5" r="4.5"/><path d="M10 10l3 3"/></svg>
      <input type="text" class="buscador-input" id="buscador-alumno" placeholder="Buscar alumno...">
    </div>
  </div>

  <div class="alumnos-tabla-wrap" id="tabla-wrap-inscriptos">
    <table class="alumnos-tabla">
      <thead>
        <tr>
          <th>Alumno</th>
          <th>DNI</th>
          <th>Año</th>
          <th>Materia</th>
          <th>Fecha de inscripción</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="tabla-alumnos-body"></tbody>
    </table>
    <div class="alumnos-paginacion">
      <span class="paginacion-info" id="paginacion-info"></span>
      <div class="paginacion-botones" id="paginacion-botones"></div>
    </div>
  </div>

  <div class="alumnos-toolbar" id="toolbar-baja" style="display:none;">
    <div class="alumnos-filtros">
      <div class="select-materia-wrap">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="select-materia-icono">
          <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
          <path d="M5 5h6M5 8h6M5 11h4"/>
        </svg>
        <select class="select-materia" id="select-materia-baja" onchange="cambiarMateriaBaja(this.value)">
          <option value="todas">Todas las materias</option>
          <option value="Matemática">Matemática</option>
          <option value="Física">Física</option>
          <option value="Álgebra">Álgebra</option>
          <option value="Historia">Historia</option>
          <option value="Química">Química</option>
          <option value="Geografía">Geografía</option>
          <option value="Biología">Biología</option>
          <option value="Lengua">Lengua</option>
          <option value="Filosofía">Filosofía</option>
          <option value="Inglés">Inglés</option>
          <option value="Informática">Informática</option>
          <option value="Ed. Física">Ed. Física</option>
        </select>
        <svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" class="select-materia-flecha"><path d="M4 6l4 4 4-4"/></svg>
      </div>
    </div>
    <div class="alumnos-buscador">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="buscador-icono"><circle cx="6.5" cy="6.5" r="4.5"/><path d="M10 10l3 3"/></svg>
      <input type="text" class="buscador-input" id="buscador-baja" placeholder="Buscar alumno dado de baja...">
    </div>
  </div>

  <div class="alumnos-tabla-wrap" id="tabla-wrap-baja" style="display:none;">
    <table class="alumnos-tabla">
      <thead>
        <tr>
          <th>Alumno</th>
          <th>DNI</th>
          <th>Año</th>
          <th>Materia</th>
          <th>Fecha de baja</th>
          <th>Estado</th>
          <th>Motivo</th>
        </tr>
      </thead>
      <tbody id="tabla-baja-body"></tbody>
    </table>
    <div class="alumnos-paginacion">
      <span class="paginacion-info" id="paginacion-info-baja"></span>
      <div class="paginacion-botones" id="paginacion-botones-baja"></div>
    </div>
  </div>

  <!-- MODAL DETALLE ALUMNO -->
  <div class="modal-overlay" id="modal-overlay" onclick="cerrarModal()">
    <div class="modal-card" onclick="event.stopPropagation()">
      <div class="modal-header">
        <span class="modal-titulo">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="5" r="3"/><path d="M2 14c0-3 2.7-5 6-5s6 2 6 5"/></svg>
          Detalle del Alumno
        </span>
        <button class="modal-cerrar" onclick="cerrarModal()">
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 2l12 12M14 2L2 14"/></svg>
        </button>
      </div>
      <div class="modal-avatar-wrap">
        <div class="modal-avatar" id="modal-avatar"></div>
        <div class="modal-nombre" id="modal-nombre"></div>
        <div class="modal-dni" id="modal-dni"></div>
      </div>
      <div class="modal-datos">
        <div class="modal-dato-row"><span class="modal-dato-label">Materia</span><span class="modal-dato-valor" id="modal-materia"></span></div>
        <div class="modal-dato-row"><span class="modal-dato-label">Año</span><span class="modal-dato-valor" id="modal-anio"></span></div>
        <div class="modal-dato-row"><span class="modal-dato-label">Fecha de inscripción</span><span class="modal-dato-valor" id="modal-turno"></span></div>
        <div class="modal-dato-row"><span class="modal-dato-label">Nota del examen</span><span class="modal-dato-valor modal-nota" id="modal-nota"></span></div>
      </div>
      <div class="modal-footer">
        <button class="modal-btn-cerrar" onclick="cerrarModal()">Cerrar</button>
      </div>
    </div>
  </div>

</div>

<div class="main-content page" id="page-inscripcion">

  <div class="header">
    <h1>Inscripción</h1>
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


<!-- ========== SECCIÓN MI PERFIL ========== -->
<div class="main-content page" id="page-mi-perfil">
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


<!-- MODAL CERRAR SESIÓN -->
<div id="modal-sesion-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.88); z-index:9999; align-items:center; justify-content:center;" onclick="cancelarCerrarSesion()">
  <div class="modal-sesion-card" onclick="event.stopPropagation()">
    <div class="modal-sesion-icono">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="26" height="26">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </div>
    <div class="modal-sesion-titulo">¿Cerrar sesión?</div>
    <div class="modal-sesion-texto">¿Estás segura de que querés cerrar sesión? Tendrás que volver a ingresar tus datos para acceder.</div>
    <div class="modal-sesion-botones">
      <button class="btn-sesion-cancelar" onclick="cancelarCerrarSesion()">Cancelar</button>
      <button class="btn-sesion-confirmar" onclick="ejecutarCerrarSesion()">Sí, cerrar sesión</button>
    </div>
  </div>
</div>


<!-- MODAL NUEVA MESA DE EXAMEN -->
<div id="modal-nueva-mesa-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.85); z-index:9999; align-items:center; justify-content:center;" onclick="cerrarModalNuevaMesa()">
  <div style="background:#140c08; border:1px solid #f08a3c; border-radius:16px; padding:1.75rem; width:90%; max-width:500px; box-shadow:0 20px 60px rgba(0,0,0,0.6);" onclick="event.stopPropagation()">

    <div class="modal-header">
      <span class="modal-titulo">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="12" height="11" rx="1"/><path d="M5 3V1M11 3V1M2 7h12"/></svg>
        Nueva Mesa de Examen
      </span>
      <button class="modal-cerrar" onclick="cerrarModalNuevaMesa()">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 2l12 12M14 2L2 14"/></svg>
      </button>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">

      <!-- CURSO -->
      <div style="grid-column:1/-1;" id="nm-grp-curso">
        <label class="nm-label">Curso <span style="color:#f08a3c">*</span></label>
        <div class="select-materia-wrap" style="border-radius:8px; padding:9px 12px;">
          <select class="select-materia" id="nm-curso" style="width:100%;" onchange="nmOnCursoChange(this.value)">
            <option value="">Seleccioná un curso...</option>
            <option value="1A">1° Año — 1ra División</option>
            <option value="1B">1° Año — 2da División</option>
            <option value="2A">2° Año — 1ra División</option>
            <option value="2B">2° Año — 2da División</option>
            <option value="3A">3° Año — 1ra División</option>
            <option value="3B">3° Año — 2da División</option>
            <option value="4A">4° Año — 1ra División</option>
            <option value="4B">4° Año — 2da División</option>
            <option value="5A">5° Año — 1ra División</option>
            <option value="5B">5° Año — 2da División</option>
            <option value="6A">6° Año — 1ra División</option>
            <option value="6B">6° Año — 2da División</option>
          </select>
        </div>
        <span class="nm-error" id="nm-err-curso">Seleccioná un curso.</span>
      </div>

      <!-- MATERIA -->
      <div style="grid-column:1/-1;" id="nm-grp-materia">
        <label class="nm-label">Materia <span style="color:#f08a3c">*</span></label>
        <div class="select-materia-wrap" style="border-radius:8px; padding:9px 12px;">
          <select class="select-materia" id="nm-materia" style="width:100%;" disabled>
            <option value="">Primero seleccioná un curso...</option>
          </select>
        </div>
        <span style="font-size:11px;color:#7a5a45;" id="nm-hint-materia">Las materias dependen del curso elegido.</span>
        <span class="nm-error" id="nm-err-materia">Seleccioná una materia.</span>
      </div>

      <div style="grid-column:1/-1; height:1px; background:linear-gradient(to right,transparent,#2a1a12,transparent); margin:2px 0;"></div>

      <!-- FECHA -->
      <div id="nm-grp-fecha">
        <label class="nm-label">Fecha <span style="color:#f08a3c">*</span></label>
        <input type="date" id="nm-fecha" class="nm-input">
        <span class="nm-error" id="nm-err-fecha">Ingresá la fecha.</span>
      </div>

      <!-- HORARIO -->
      <div id="nm-grp-hora">
        <label class="nm-label">Horario <span style="color:#f08a3c">*</span></label>
        <input type="time" id="nm-hora" class="nm-input">
        <span class="nm-error" id="nm-err-hora">Ingresá el horario.</span>
      </div>

      <!-- AULA -->
      <div style="grid-column:1/-1;" id="nm-grp-aula">
        <label class="nm-label">Aula <span style="color:#f08a3c">*</span></label>
        <div class="select-materia-wrap" style="border-radius:8px; padding:9px 12px;">
          <select class="select-materia" id="nm-aula" style="width:100%;">
            <option value="">Seleccioná un aula...</option>
            <option>Aula 1</option><option>Aula 2</option><option>Aula 3</option>
            <option>Aula 4</option><option>Aula 5</option><option>Aula 6</option>
            <option>Aula 7</option><option>Aula 8</option><option>Aula 9</option>
            <option>Aula 10</option><option>Aula 11</option><option>Aula 12</option>
            <option>Lab. Informática</option><option>SUM</option><option>Gimnasio</option>
          </select>
        </div>
        <span class="nm-error" id="nm-err-aula">Seleccioná un aula.</span>
      </div>

    </div>

    <div id="nm-success" style="display:none; background:#0c2a1a; border:1px solid #104a25; border-radius:10px; padding:12px 16px; margin-top:14px; color:#4acf7a; font-size:13px; font-weight:600; align-items:center; gap:8px;">
      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>
      ¡Mesa creada correctamente!
    </div>

    <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:18px; padding-top:16px; border-top:1px solid #2a1a12;">
      <button class="modal-btn-cerrar" onclick="cerrarModalNuevaMesa()">Cancelar</button>
      <button class="btn-nueva-mesa" onclick="nmSubmit()">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M8 2v12M2 8h12"/></svg>
        Crear Mesa
      </button>
    </div>
  </div>
</div>


<script>

/* ===== NAVEGACIÓN ===== */
function switchPage(page, el) {
  document.querySelectorAll('.nav__item').forEach(function(item) { item.classList.remove('active'); });
  el.classList.add('active');
  document.querySelectorAll('.page').forEach(function(seccion) { seccion.classList.remove('active'); });
  var pagina = document.getElementById('page-' + page);
  if (pagina) pagina.classList.add('active');
}

function navegarA(page) {
  var items = document.querySelectorAll('.nav__item');
  items.forEach(function(item) {
    item.classList.remove('active');
    var texto = item.textContent.trim().toLowerCase();
    if (page === 'mesas-examen' && texto.includes('mesas')) item.classList.add('active');
    if (page === 'alumnos' && texto === 'alumnos') item.classList.add('active');
  });
  document.querySelectorAll('.page').forEach(function(s) { s.classList.remove('active'); });
  var p = document.getElementById('page-' + page);
  if (p) p.classList.add('active');
}

/* ===== CERRAR SESIÓN ===== */
function confirmarCerrarSesion() {
  var overlay = document.getElementById('modal-sesion-overlay');
  overlay.style.display = 'flex';
}

function cancelarCerrarSesion() {
  var overlay = document.getElementById('modal-sesion-overlay');
  overlay.style.display = 'none';
}

function ejecutarCerrarSesion() {
  cancelarCerrarSesion();
  alert('Sesión cerrada. ¡Hasta pronto, María!');
}


/* ===== DATOS DE MESAS ===== */
var mesas = [
  { nombre:'Matemática',  fecha:'04 ABR 2026', horario:'08:00 hs', estado:'Próxima',   prof:'Daniel Ruiz',    profIni:'DR', profColor:'#4a8cf0', alumnos:8  },
  { nombre:'Física',      fecha:'18 ABR 2026', horario:'10:00 hs', estado:'Próxima',   prof:'Laura Benítez',  profIni:'LB', profColor:'#4acf7a', alumnos:6  },
  { nombre:'Álgebra',     fecha:'02 MAY 2026', horario:'09:00 hs', estado:'Próxima',   prof:'Carlos Medina',  profIni:'CM', profColor:'#9b59b6', alumnos:4  },
  { nombre:'Historia',    fecha:'10 MAR 2026', horario:'11:00 hs', estado:'Finalizada',prof:'Ana Torres',     profIni:'AT', profColor:'#f08a3c', alumnos:11 },
  { nombre:'Química',     fecha:'15 MAR 2026', horario:'08:30 hs', estado:'Finalizada',prof:'Marcos Sosa',    profIni:'MS', profColor:'#e74c3c', alumnos:9  },
  { nombre:'Geografía',   fecha:'20 MAR 2026', horario:'09:30 hs', estado:'Finalizada',prof:'Patricia Vega',  profIni:'PV', profColor:'#4acf7a', alumnos:7  },
  { nombre:'Biología',    fecha:'25 MAR 2026', horario:'10:00 hs', estado:'Finalizada',prof:'Roberto Díaz',   profIni:'RD', profColor:'#4a8cf0', alumnos:5  },
  { nombre:'Lengua',      fecha:'01 MAR 2026', horario:'08:00 hs', estado:'Finalizada',prof:'Sofía Herrera',  profIni:'SH', profColor:'#f08a3c', alumnos:14 },
  { nombre:'Filosofía',   fecha:'28 JUN 2026', horario:'11:30 hs', estado:'Próxima',   prof:'Daniel Ruiz',    profIni:'DR', profColor:'#4a8cf0', alumnos:3  },
  { nombre:'Inglés',      fecha:'10 JUL 2026', horario:'09:00 hs', estado:'Próxima',   prof:'Mónica Peralta', profIni:'MP', profColor:'#9b59b6', alumnos:10 },
  { nombre:'Informática', fecha:'22 JUL 2026', horario:'14:00 hs', estado:'Próxima',   prof:'Lucas Ramos',    profIni:'LR', profColor:'#e74c3c', alumnos:6  },
  { nombre:'Ed. Física',  fecha:'12 FEB 2026', horario:'07:30 hs', estado:'Finalizada',prof:'Gustavo Nieve',  profIni:'GN', profColor:'#4acf7a', alumnos:8  },
];

var mesasPaginaActual   = 1;
var mesasPorPagina      = 10;
var mesasFiltroActual   = 'todas';
var mesasBusquedaActual = '';

function mesasFiltradas() {
  return mesas.filter(function(m) {
    var matchEstado   = mesasFiltroActual === 'todas' || m.estado === mesasFiltroActual;
    var matchBusqueda = m.nombre.toLowerCase().includes(mesasBusquedaActual.toLowerCase())
                     || m.prof.toLowerCase().includes(mesasBusquedaActual.toLowerCase());
    return matchEstado && matchBusqueda;
  });
}

function chipEstado(estado) {
  if (estado === 'Próxima') {
    return '<span class="chip chip--azul" style="display:inline-flex;align-items:center;gap:4px;">' +
      '<svg width="9" height="9" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">' +
      '<circle cx="8" cy="8" r="6"/><path d="M8 5v3l2 2"/></svg>Próxima</span>';
  }
  return '<span class="chip chip--gris" style="display:inline-flex;align-items:center;gap:4px;">' +
    '<svg width="9" height="9" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">' +
    '<path d="M2 8l4 4 8-8"/></svg>Finalizada</span>';
}

function iconoColorFondo(nombre) {
  if (nombre === 'Matemática') return { bg:'#3a1d0c', color:'#f08a3c' };
  if (nombre === 'Física')     return { bg:'#0c1a3a', color:'#4a8cf0' };
  if (nombre === 'Álgebra')    return { bg:'#0c2a1a', color:'#4acf7a' };
  return { bg:'#1a1a2a', color:'#9b8fc0' };
}

function renderMesas() {
  var lista        = mesasFiltradas();
  var total        = lista.length;
  var totalPaginas = Math.max(1, Math.ceil(total / mesasPorPagina));
  if (mesasPaginaActual > totalPaginas) mesasPaginaActual = 1;
  var desde  = (mesasPaginaActual - 1) * mesasPorPagina;
  var hasta  = Math.min(desde + mesasPorPagina, total);
  var pagina = lista.slice(desde, hasta);

  var tbody = document.getElementById('tabla-mesas-body');
  if (!tbody) return;
  tbody.innerHTML = '';

  pagina.forEach(function(m) {
    var ic = iconoColorFondo(m.nombre);
    var tr = document.createElement('tr');
    tr.innerHTML =
      '<td><div class="tabla-mesas-nombre">' +
        '<div class="mesa-icono" style="background:' + ic.bg + ';color:' + ic.color + ';">' +
          '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">' +
          '<rect x="2" y="3" width="12" height="11" rx="1"/><path d="M5 3V1M11 3V1M2 7h12"/></svg>' +
        '</div>' + m.nombre +
      '</div></td>' +
      '<td>' + m.fecha + '</td>' +
      '<td>' + m.horario + '</td>' +
      '<td>' + chipEstado(m.estado) + '</td>' +
      '<td><div class="prof-celda">' +
        '<div class="prof-avatar" style="background:' + m.profColor + ';">' + m.profIni + '</div>' +
        m.prof +
      '</div></td>' +
      '<td><div class="alumnos-celda">' +
        '<svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:0.6;">' +
        '<path d="M10 14v-1a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v1"/><circle cx="5.5" cy="5" r="3"/>' +
        '<path d="M13 14v-1a3 3 0 0 0-2-2.83M11 4a3 3 0 0 1 0 5.66"/>' +
        '</svg>' + m.alumnos +
      '</div></td>';
    tbody.appendChild(tr);
  });

  var info = document.getElementById('mesas-paginacion-info');
  if (info) info.textContent = total === 0 ? 'Sin resultados'
    : 'Mostrando ' + (desde + 1) + ' a ' + hasta + ' de ' + total + ' mesas';

  var cont = document.getElementById('mesas-paginacion-botones');
  if (!cont) return;
  cont.innerHTML = '';
  var btnAnt = document.createElement('button');
  btnAnt.className = 'pag-btn' + (mesasPaginaActual === 1 ? ' pag-btn--dis' : '');
  btnAnt.textContent = 'Anterior'; btnAnt.disabled = mesasPaginaActual === 1;
  btnAnt.onclick = function() { mesasPaginaActual--; renderMesas(); };
  cont.appendChild(btnAnt);
  for (var i = 1; i <= totalPaginas; i++) {
    (function(num) {
      var b = document.createElement('button');
      b.className = 'pag-btn' + (num === mesasPaginaActual ? ' pag-btn--activo' : '');
      b.textContent = num;
      b.onclick = function() { mesasPaginaActual = num; renderMesas(); };
      cont.appendChild(b);
    })(i);
  }
  var btnSig = document.createElement('button');
  btnSig.className = 'pag-btn' + (mesasPaginaActual === totalPaginas ? ' pag-btn--dis' : '');
  btnSig.textContent = 'Siguiente'; btnSig.disabled = mesasPaginaActual === totalPaginas;
  btnSig.onclick = function() { mesasPaginaActual++; renderMesas(); };
  cont.appendChild(btnSig);
}

document.addEventListener('click', function(e) {
  var btn = e.target.closest('.mesas-filtros .filtro-btn');
  if (btn) {
    document.querySelectorAll('.mesas-filtros .filtro-btn').forEach(function(b) { b.classList.remove('filtro-btn--activo'); });
    btn.classList.add('filtro-btn--activo');
    mesasFiltroActual = btn.dataset.estado;
    mesasPaginaActual = 1;
    renderMesas();
  }
});

document.addEventListener('input', function(e) {
  if (e.target.id === 'buscador-mesa') {
    mesasBusquedaActual = e.target.value;
    mesasPaginaActual = 1;
    renderMesas();
  }
});


/* ===== DATOS ALUMNOS INSCRIPTOS ===== */
var alumnos = [
  { nombre:'Lucía Rodríguez',    iniciales:'LR', color:'#f08a3c', dni:'45.678.901', anio:'4° Año', materia:'Matemática', fecha:'04 MAR 2026', estado:'Inscripta', nota:9  },
  { nombre:'Martín Pérez',       iniciales:'MP', color:'#4a8cf0', dni:'46.123.456', anio:'4° Año', materia:'Matemática', fecha:'04 MAR 2026', estado:'Inscripto', nota:6  },
  { nombre:'Carlos Flores',      iniciales:'CF', color:'#4acf7a', dni:'44.987.654', anio:'4° Año', materia:'Matemática', fecha:'05 MAR 2026', estado:'Inscripto', nota:7  },
  { nombre:'Valentina González', iniciales:'VG', color:'#9b59b6', dni:'47.234.567', anio:'4° Año', materia:'Matemática', fecha:'06 MAR 2026', estado:'Inscripta', nota:8  },
  { nombre:'Ana Suárez',         iniciales:'AS', color:'#4acf7a', dni:'45.111.222', anio:'4° Año', materia:'Física',     fecha:'10 MAR 2026', estado:'Inscripta', nota:3  },
  { nombre:'Roberto Díaz',       iniciales:'RD', color:'#f08a3c', dni:'46.555.333', anio:'4° Año', materia:'Física',     fecha:'10 MAR 2026', estado:'Inscripto', nota:5  },
  { nombre:'Juan López',         iniciales:'JL', color:'#9b59b6', dni:'47.888.999', anio:'5° Año', materia:'Álgebra',    fecha:'12 MAR 2026', estado:'Inscripto', nota:'—' },
  { nombre:'Sofía Martínez',     iniciales:'SM', color:'#e74c3c', dni:'48.012.345', anio:'5° Año', materia:'Álgebra',    fecha:'12 MAR 2026', estado:'Inscripta', nota:'—' },
  { nombre:'Diego Romero',       iniciales:'DR', color:'#4a8cf0', dni:'45.321.654', anio:'4° Año', materia:'Matemática', fecha:'07 MAR 2026', estado:'Inscripto', nota:4  },
  { nombre:'Camila Torres',      iniciales:'CT', color:'#f08a3c', dni:'46.789.012', anio:'4° Año', materia:'Física',     fecha:'11 MAR 2026', estado:'Inscripta', nota:9  },
  { nombre:'Nicolás Herrera',    iniciales:'NH', color:'#4acf7a', dni:'47.456.789', anio:'5° Año', materia:'Álgebra',    fecha:'13 MAR 2026', estado:'Inscripto', nota:6  },
  { nombre:'Florencia Vega',     iniciales:'FV', color:'#9b59b6', dni:'48.123.456', anio:'5° Año', materia:'Álgebra',    fecha:'14 MAR 2026', estado:'Inscripta', nota:7  },
];

/* ===== DATOS ALUMNOS DADOS DE BAJA ===== */
var alumnosBaja = [
  { nombre:'Tomás Aguirre',    iniciales:'TA', color:'#e74c3c', dni:'44.001.111', anio:'3° Año', materia:'Química',     fecha:'02 ENE 2026', motivo:'Solicitud familiar'  },
  { nombre:'Paula Romero',     iniciales:'PR', color:'#9b59b6', dni:'45.002.222', anio:'4° Año', materia:'Historia',    fecha:'15 ENE 2026', motivo:'Traslado de escuela' },
  { nombre:'Emilio Fernández', iniciales:'EF', color:'#4a8cf0', dni:'46.003.333', anio:'5° Año', materia:'Inglés',      fecha:'20 ENE 2026', motivo:'Solicitud familiar'  },
  { nombre:'Rocío Méndez',     iniciales:'RM', color:'#f08a3c', dni:'47.004.444', anio:'3° Año', materia:'Geografía',   fecha:'28 ENE 2026', motivo:'Médica'              },
  { nombre:'Ignacio Ríos',     iniciales:'IR', color:'#4acf7a', dni:'48.005.555', anio:'4° Año', materia:'Biología',    fecha:'03 FEB 2026', motivo:'Traslado de escuela' },
  { nombre:'Marta Castillo',   iniciales:'MC', color:'#e74c3c', dni:'44.006.666', anio:'5° Año', materia:'Filosofía',   fecha:'10 FEB 2026', motivo:'Solicitud familiar'  },
  { nombre:'Facundo Pereyra',  iniciales:'FP', color:'#4a8cf0', dni:'45.007.777', anio:'3° Año', materia:'Lengua',      fecha:'14 FEB 2026', motivo:'Médica'              },
  { nombre:'Valeria Suárez',   iniciales:'VS', color:'#9b59b6', dni:'46.008.888', anio:'4° Año', materia:'Informática', fecha:'18 FEB 2026', motivo:'Solicitud familiar'  },
  { nombre:'Leandro Torres',   iniciales:'LT', color:'#f08a3c', dni:'47.009.999', anio:'5° Año', materia:'Matemática',  fecha:'25 FEB 2026', motivo:'Traslado de escuela' },
  { nombre:'Daniela López',    iniciales:'DL', color:'#4acf7a', dni:'48.010.000', anio:'3° Año', materia:'Física',      fecha:'01 MAR 2026', motivo:'Médica'              },
  { nombre:'Hernán García',    iniciales:'HG', color:'#e74c3c', dni:'44.011.111', anio:'4° Año', materia:'Ed. Física',  fecha:'05 MAR 2026', motivo:'Solicitud familiar'  },
  { nombre:'Natalia Vega',     iniciales:'NV', color:'#4a8cf0', dni:'45.012.222', anio:'5° Año', materia:'Química',     fecha:'08 MAR 2026', motivo:'Traslado de escuela' },
];

var paginaActual       = 1;
var porPagina          = 10;
var filtroActual       = 'todas';
var busquedaActual     = '';
var paginaBaja         = 1;
var porPaginaBaja      = 10;
var filtroBajaActual   = 'todas';
var busquedaBajaActual = '';

function mostrarTablaAlumnos(tipo) {
  var cardIns      = document.getElementById('card-inscriptos');
  var cardBaja     = document.getElementById('card-baja');
  var wrapIns      = document.getElementById('tabla-wrap-inscriptos');
  var wrapBaja     = document.getElementById('tabla-wrap-baja');
  var toolbarIns   = document.getElementById('toolbar-inscriptos');
  var toolbarBaja  = document.getElementById('toolbar-baja');

  if (tipo === 'baja') {
    cardIns.classList.remove('card--activo');
    cardBaja.classList.add('card--activo');
    wrapIns.style.display     = 'none';
    wrapBaja.style.display    = 'block';
    toolbarIns.style.display  = 'none';
    toolbarBaja.style.display = 'flex';
    renderTablaBaja();
  } else {
    cardBaja.classList.remove('card--activo');
    cardIns.classList.add('card--activo');
    wrapBaja.style.display    = 'none';
    wrapIns.style.display     = 'block';
    toolbarBaja.style.display = 'none';
    toolbarIns.style.display  = 'flex';
    renderTabla();
  }
}

function bajaFiltrados() {
  return alumnosBaja.filter(function(a) {
    var matchMateria  = filtroBajaActual === 'todas' || a.materia === filtroBajaActual;
    var matchBusqueda = a.nombre.toLowerCase().includes(busquedaBajaActual.toLowerCase());
    return matchMateria && matchBusqueda;
  });
}

function renderTablaBaja() {
  var lista        = bajaFiltrados();
  var total        = lista.length;
  var totalPaginas = Math.max(1, Math.ceil(total / porPaginaBaja));
  if (paginaBaja > totalPaginas) paginaBaja = 1;
  var desde  = (paginaBaja - 1) * porPaginaBaja;
  var hasta  = Math.min(desde + porPaginaBaja, total);
  var pagina = lista.slice(desde, hasta);

  var tbody = document.getElementById('tabla-baja-body');
  if (!tbody) return;
  tbody.innerHTML = '';

  pagina.forEach(function(a) {
    var tr = document.createElement('tr');
    tr.innerHTML =
      '<td><div class="tabla-alumno-celda">' +
        '<div class="nota-row__avatar" style="background:' + a.color + ';width:32px;height:32px;font-size:11px;">' + a.iniciales + '</div>' +
        '<span>' + a.nombre + '</span>' +
      '</div></td>' +
      '<td>' + a.dni + '</td>' +
      '<td>' + a.anio + '</td>' +
      '<td><span class="chip chip--gris">' + a.materia + '</span></td>' +
      '<td>' + a.fecha + '</td>' +
      '<td><span class="estado-badge estado-badge--baja">' +
        '<svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><line x1="2" y1="8" x2="14" y2="8"/></svg>' +
        ' Baja' +
      '</span></td>' +
      '<td><span style="font-size:12px;color:#7a5a45;">' + a.motivo + '</span></td>';
    tbody.appendChild(tr);
  });

  var info = document.getElementById('paginacion-info-baja');
  if (info) info.textContent = total === 0 ? 'Sin resultados'
    : 'Mostrando ' + (desde + 1) + ' a ' + hasta + ' de ' + total + ' alumnos dados de baja';

  var cont = document.getElementById('paginacion-botones-baja');
  if (!cont) return;
  cont.innerHTML = '';
  var btnAnt = document.createElement('button');
  btnAnt.className = 'pag-btn' + (paginaBaja === 1 ? ' pag-btn--dis' : '');
  btnAnt.textContent = 'Anterior'; btnAnt.disabled = paginaBaja === 1;
  btnAnt.onclick = function() { paginaBaja--; renderTablaBaja(); };
  cont.appendChild(btnAnt);
  for (var i = 1; i <= totalPaginas; i++) {
    (function(num) {
      var b = document.createElement('button');
      b.className = 'pag-btn' + (num === paginaBaja ? ' pag-btn--activo' : '');
      b.textContent = num;
      b.onclick = function() { paginaBaja = num; renderTablaBaja(); };
      cont.appendChild(b);
    })(i);
  }
  var btnSig = document.createElement('button');
  btnSig.className = 'pag-btn' + (paginaBaja === totalPaginas ? ' pag-btn--dis' : '');
  btnSig.textContent = 'Siguiente'; btnSig.disabled = paginaBaja === totalPaginas;
  btnSig.onclick = function() { paginaBaja++; renderTablaBaja(); };
  cont.appendChild(btnSig);
}

function cambiarMateriaBaja(valor) {
  filtroBajaActual = valor;
  paginaBaja = 1;
  renderTablaBaja();
}

document.addEventListener('input', function(e) {
  if (e.target.id === 'buscador-baja') {
    busquedaBajaActual = e.target.value;
    paginaBaja = 1;
    renderTablaBaja();
  }
  if (e.target.id === 'buscador-mesa') {
    mesasBusquedaActual = e.target.value;
    mesasPaginaActual = 1;
    renderMesas();
  }
  if (e.target.id === 'buscador-alumno') {
    busquedaActual = e.target.value;
    paginaActual = 1;
    renderTabla();
  }
});

function cambiarMateriaAlumno(valor) {
  filtroActual = valor;
  paginaActual = 1;
  renderTabla();
}

function alumnosFiltrados() {
  return alumnos.filter(function(a) {
    var matchMateria  = filtroActual === 'todas' || a.materia === filtroActual;
    var matchBusqueda = a.nombre.toLowerCase().includes(busquedaActual.toLowerCase());
    return matchMateria && matchBusqueda;
  });
}

function colorMateria(m) {
  if (m === 'Matemática') return 'chip--naranja';
  if (m === 'Física')     return 'chip--azul';
  if (m === 'Álgebra')    return 'chip--verde';
  return 'chip--gris';
}

function renderTabla() {
  var lista        = alumnosFiltrados();
  var total        = lista.length;
  var totalPaginas = Math.ceil(total / porPagina);
  if (paginaActual > totalPaginas) paginaActual = 1;
  var desde  = (paginaActual - 1) * porPagina;
  var hasta  = Math.min(desde + porPagina, total);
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
      '<td>' + a.fecha + '</td>' +
      '<td><span class="estado-badge">' +
        '<svg width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 8l4 4 8-8"/></svg>' +
        ' ' + a.estado +
      '</span></td>' +
      '<td><button class="btn-ver" onclick="abrirModal(' + (desde + idx) + ', \'' + filtroActual + '\', \'' + busquedaActual + '\')">Ver</button></td>';
    tbody.appendChild(tr);
  });

  var info = document.getElementById('paginacion-info');
  if (info) info.textContent = total === 0 ? 'Sin resultados'
    : 'Mostrando ' + (desde + 1) + ' a ' + hasta + ' de ' + total + ' alumnos inscriptos';

  var cont = document.getElementById('paginacion-botones');
  if (!cont) return;
  cont.innerHTML = '';
  var btnAnterior = document.createElement('button');
  btnAnterior.className = 'pag-btn' + (paginaActual === 1 ? ' pag-btn--dis' : '');
  btnAnterior.textContent = 'Anterior'; btnAnterior.disabled = paginaActual === 1;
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
  btnSig.textContent = 'Siguiente'; btnSig.disabled = paginaActual === totalPaginas || totalPaginas === 0;
  btnSig.onclick = function() { paginaActual++; renderTabla(); };
  cont.appendChild(btnSig);
}

function abrirModal(idxGlobal, filtro, busqueda) {
  var lista = alumnos.filter(function(a) {
    var matchMateria  = filtro === 'todas' || a.materia === filtro;
    var matchBusqueda = a.nombre.toLowerCase().includes(busqueda.toLowerCase());
    return matchMateria && matchBusqueda;
  });
  var a = lista[idxGlobal];
  if (!a) return;
  document.getElementById('modal-avatar').textContent      = a.iniciales;
  document.getElementById('modal-avatar').style.background = a.color;
  document.getElementById('modal-nombre').textContent      = a.nombre;
  document.getElementById('modal-dni').textContent         = 'DNI: ' + a.dni;
  document.getElementById('modal-materia').textContent     = a.materia;
  document.getElementById('modal-anio').textContent        = a.anio;
  document.getElementById('modal-turno').textContent       = a.fecha;
  var notaEl = document.getElementById('modal-nota');
  notaEl.textContent = a.nota;
  notaEl.style.color = typeof a.nota === 'number' ? '#f08a3c' : '#7a5a45';
  document.getElementById('modal-overlay').classList.add('modal-overlay--activo');
}

function cerrarModal() {
  document.getElementById('modal-overlay').classList.remove('modal-overlay--activo');
}

window.addEventListener('load', function() {
  renderTabla();
  renderMesas();
});



/* ===== MODAL NUEVA MESA ===== */
var nmMateriasPorCurso = {
  "1A": ["Lengua","Matemática","Ciencias Naturales","Ciencias Sociales","Inglés","Ed. Física","Música","Plástica"],
  "1B": ["Lengua","Matemática","Ciencias Naturales","Ciencias Sociales","Inglés","Ed. Física","Música","Plástica"],
  "2A": ["Lengua","Matemática","Ciencias Naturales","Ciencias Sociales","Inglés","Ed. Física","Historia","Geografía"],
  "2B": ["Lengua","Matemática","Ciencias Naturales","Ciencias Sociales","Inglés","Ed. Física","Historia","Geografía"],
  "3A": ["Lengua y Literatura","Matemática","Física","Química","Historia","Geografía","Inglés","Ed. Física","Biología"],
  "3B": ["Lengua y Literatura","Matemática","Física","Química","Historia","Geografía","Inglés","Ed. Física","Biología"],
  "4A": ["Lengua y Literatura","Matemática","Física","Química","Historia","Geografía","Inglés","Ed. Física","Biología","Informática"],
  "4B": ["Lengua y Literatura","Matemática","Física","Química","Historia","Geografía","Inglés","Ed. Física","Biología","Informática"],
  "5A": ["Lengua y Literatura","Álgebra","Física","Química","Historia","Geografía","Inglés","Ed. Física","Filosofía","Informática"],
  "5B": ["Lengua y Literatura","Álgebra","Física","Química","Historia","Geografía","Inglés","Ed. Física","Filosofía","Informática"],
  "6A": ["Literatura","Álgebra","Física","Química","Historia Contemporánea","Inglés","Ed. Física","Filosofía","Economía","Psicología"],
  "6B": ["Literatura","Álgebra","Física","Química","Historia Contemporánea","Inglés","Ed. Física","Filosofía","Economía","Psicología"]
};

function abrirModalNuevaMesa() {
  var overlay = document.getElementById('modal-nueva-mesa-overlay');
  overlay.style.display = 'flex';
  // Fecha mínima = hoy
  var hoy = new Date().toISOString().split('T')[0];
  document.getElementById('nm-fecha').min = hoy;
}

function cerrarModalNuevaMesa() {
  document.getElementById('modal-nueva-mesa-overlay').style.display = 'none';
  // Reset campos
  document.getElementById('nm-curso').value = '';
  var sm = document.getElementById('nm-materia');
  sm.innerHTML = '<option value="">Primero seleccioná un curso...</option>';
  sm.disabled = true;
  document.getElementById('nm-hint-materia').textContent = 'Las materias dependen del curso elegido.';
  document.getElementById('nm-fecha').value = '';
  document.getElementById('nm-hora').value = '';
  document.getElementById('nm-aula').value = '';
  document.getElementById('nm-success').style.display = 'none';
  ['nm-grp-curso','nm-grp-materia','nm-grp-fecha','nm-grp-hora','nm-grp-aula'].forEach(function(id) {
    document.getElementById(id).classList.remove('nm-grp-error');
  });
}

function nmOnCursoChange(val) {
  var sel = document.getElementById('nm-materia');
  sel.innerHTML = '<option value="">Seleccioná una materia...</option>';
  document.getElementById('nm-grp-curso').classList.remove('nm-grp-error');
  if (!val) { sel.disabled = true; document.getElementById('nm-hint-materia').textContent = 'Las materias dependen del curso elegido.'; return; }
  var materias = nmMateriasPorCurso[val] || [];
  materias.forEach(function(m) {
    var o = document.createElement('option');
    o.value = m; o.textContent = m;
    sel.appendChild(o);
  });
  sel.disabled = false;
  document.getElementById('nm-hint-materia').textContent = materias.length + ' materias disponibles para este curso.';
}

function nmSubmit() {
  var ok = true;
  var checks = [
    { grp: 'nm-grp-curso',    val: document.getElementById('nm-curso').value },
    { grp: 'nm-grp-materia',  val: document.getElementById('nm-materia').value },
    { grp: 'nm-grp-fecha',    val: document.getElementById('nm-fecha').value },
    { grp: 'nm-grp-hora',     val: document.getElementById('nm-hora').value },
    { grp: 'nm-grp-aula',     val: document.getElementById('nm-aula').value }
  ];
  checks.forEach(function(c) {
    var grp = document.getElementById(c.grp);
    if (!c.val) { grp.classList.add('nm-grp-error'); ok = false; }
    else grp.classList.remove('nm-grp-error');
  });
  if (!ok) return;

  // Construir el objeto de la nueva mesa y agregarlo al array
  var cursoLabel = document.getElementById('nm-curso').options[document.getElementById('nm-curso').selectedIndex].text;
  var fechaRaw   = document.getElementById('nm-fecha').value;
  var partes     = fechaRaw.split('-');
  var meses      = ['ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];
  var fechaStr   = partes[2] + ' ' + meses[parseInt(partes[1])-1] + ' ' + partes[0];

  var nuevaMesa = {
    nombre:    document.getElementById('nm-materia').value,
    fecha:     fechaStr,
    horario:   document.getElementById('nm-hora').value + ' hs',
    estado:    'Próxima',
    prof:      '—',
    profIni:   '?',
    profColor: '#7a5a45',
    alumnos:   0,
    curso:     cursoLabel
  };
  mesas.unshift(nuevaMesa); // agregar al inicio del array

  var banner = document.getElementById('nm-success');
  banner.style.display = 'flex';
  setTimeout(function() {
    cerrarModalNuevaMesa();
    renderMesas(); // refrescar la tabla
  }, 1500);
}

</script>



</body>
</html>