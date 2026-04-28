<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EduPrevias</title>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="prece.css">
</head>
<body>

<div class="app">

  <!-- ════════════════ NAV ════════════════ -->
  <nav class="barra-lateral">

  <!-- LOGO -->
  <div class="logo">
    <img src="../assets/logo.png" class="logo__imagen">
    <span class="logo__nombre">EduPrevias</span>
  </div>

  <!-- PRINCIPAL -->
  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Principal</p>

    <div class="nav__item nav-item active" onclick="switchPage('inicio', this)">
      Inicio
    </div>

    <div class="nav__item nav-item" onclick="switchPage('mesas', this)">
      Mesas de Examen
    </div>

    <div class="nav__item nav-item" onclick="switchPage('alumnos', this)">
      Alumnos
    </div>

    <div class="nav__item nav-item" onclick="switchPage('reportes', this)">
      Reportes
    </div>
  </div>

  <!-- PERSONAL -->
  <div class="nav__grupo">
    <p class="nav__seccion-titulo">Personal</p>

    <div class="nav__item nav-item" onclick="switchPage('perfil', this)">
      Mi Perfil
    </div>

    <div class="nav__item nav__item--peligro">
      Cerrar sesión
    </div>
  </div>

  <div class="espaciador"></div>

  <!-- USUARIO -->
  <div class="usuario">
    <div class="usuario__avatar">MG</div>
    <div>
      <div class="usuario__nombre">María García</div>
      <div class="usuario__rol">Preceptora · Turno Tarde</div>
    </div>
  </div>

</nav>

  <!-- ════════════════ MAIN ════════════════ -->
  <main class="main">
    <div class="topbar" id="topbar-title">Inicio</div>

    <div class="content">

      <!-- ── INICIO ── -->
      <div class="page active" id="page-inicio">
        <div class="welcome-bar">
          <div>
            <div class="welcome-name">¡Hola, María!</div>
            <div class="welcome-sub">Lunes, 23 de marzo de 2026 · Turno tarde</div>
          </div>
          <div class="filters">
            <div class="filter-btn">Todos los cursos ▾</div>
            <div class="filter-btn">Periodo actual ▾</div>
          </div>
        </div>

        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon blue">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="#3db8dd">
                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
              </svg>
            </div>
            <div>
              <div class="stat-label">Alumnos inscriptos</div>
              <div class="stat-value c-cyan">128</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon red">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="#e25555">
                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zM6 17a1 1 0 01-1-1v-1a5 5 0 0110 0v1a1 1 0 01-1 1H6z"/>
              </svg>
            </div>
            <div>
              <div class="stat-label">Alumnos dados de baja</div>
              <div class="stat-value c-red">12</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon green">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="#3dd68c">
                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
              </svg>
            </div>
            <div>
              <div class="stat-label">Alumnos presentados</div>
              <div class="stat-value c-green">95</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon purple">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="#a78bfa">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
              </svg>
            </div>
            <div>
              <div class="stat-label">Alumnos aprobados</div>
              <div class="stat-value c-purple">78</div>
            </div>
          </div>
        </div>

        <div class="section-box">
          <div class="section-title">Mesas de Examen</div>
          <div class="mesas-grid">
            <div class="mesa-card">
              <div class="mesa-title c-mat">Mesa 1: Matemáticas</div>
              <div class="mesa-sub">Viernes 10:00 · Matemáticas 2°</div>
              <div class="mesa-row">Presentados <span class="mesa-val c-cyan">34</span></div>
              <div class="mesa-row">Aprobados <span class="mesa-val c-green">28</span></div>
            </div>
            <div class="mesa-card">
              <div class="mesa-title c-fis">Mesa 2: Física</div>
              <div class="mesa-sub">Sábado 09:30 · Física 2°</div>
              <div class="mesa-row">Presentados <span class="mesa-val c-cyan">29</span></div>
              <div class="mesa-row">Aprobados <span class="mesa-val c-green">23</span></div>
            </div>
            <div class="mesa-card">
              <div class="mesa-title c-qui">Mesa 3: Química</div>
              <div class="mesa-sub">Viernes 14:00 · Química 2°</div>
              <div class="mesa-row">Presentados <span class="mesa-val c-cyan">26</span></div>
              <div class="mesa-row">Aprobados <span class="mesa-val c-green">20</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── MESAS DE EXAMEN ── -->
      <div class="page" id="page-mesas">
        <div class="page-header">
          <div class="page-title-lg">Mesas de Examen</div>
          <button class="btn-primary">+ Nueva Mesa</button>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Mesa</th>
                <th>Materia</th>
                <th>Curso</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Presentados</th>
                <th>Aprobados</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Mesa 1</td>
                <td class="c-mat">Matemáticas</td>
                <td>2° A</td>
                <td>Vie 27/03</td>
                <td>10:00</td>
                <td class="c-cyan">34</td>
                <td class="c-green">28</td>
                <td><span class="badge green">Finalizada</span></td>
              </tr>
              <tr>
                <td>Mesa 2</td>
                <td class="c-fis">Física</td>
                <td>2° B</td>
                <td>Sáb 28/03</td>
                <td>09:30</td>
                <td class="c-cyan">29</td>
                <td class="c-green">23</td>
                <td><span class="badge green">Finalizada</span></td>
              </tr>
              <tr>
                <td>Mesa 3</td>
                <td class="c-qui">Química</td>
                <td>2° A</td>
                <td>Vie 27/03</td>
                <td>14:00</td>
                <td class="c-cyan">26</td>
                <td class="c-green">20</td>
                <td><span class="badge green">Finalizada</span></td>
              </tr>
              <tr>
                <td>Mesa 4</td>
                <td class="c-mat">Historia</td>
                <td>3° C</td>
                <td>Lun 30/03</td>
                <td>11:00</td>
                <td class="c-muted">—</td>
                <td class="c-muted">—</td>
                <td><span class="badge amber">Pendiente</span></td>
              </tr>
              <tr>
                <td>Mesa 5</td>
                <td class="c-fis">Literatura</td>
                <td>1° B</td>
                <td>Mar 31/03</td>
                <td>08:30</td>
                <td class="c-muted">—</td>
                <td class="c-muted">—</td>
                <td><span class="badge blue">Próxima</span></td>
              </tr>
              <tr>
                <td>Mesa 6</td>
                <td class="c-qui">Geografía</td>
                <td>3° A</td>
                <td>Mié 01/04</td>
                <td>10:00</td>
                <td class="c-muted">—</td>
                <td class="c-muted">—</td>
                <td><span class="badge blue">Próxima</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ── ALUMNOS ── -->
      <div class="page" id="page-alumnos">
        <div class="page-header">
          <div class="page-title-lg">Alumnos</div>
          <button class="btn-primary">+ Nuevo Alumno</button>
        </div>
        <div class="search-bar">
          <input class="search-input" id="alumno-search" placeholder="Buscar por nombre, DNI o curso..." oninput="filtrarAlumnos()" />
          <select class="filter-select" id="filtro-curso" onchange="filtrarAlumnos()">
            <option value="">Todos los cursos</option>
            <option>1° B</option>
            <option>2° A</option>
            <option>2° B</option>
            <option>3° A</option>
            <option>3° C</option>
          </select>
          <select class="filter-select" id="filtro-estado" onchange="filtrarAlumnos()">
            <option value="">Todos los estados</option>
            <option>Activo</option>
            <option>Baja</option>
            <option>Libre</option>
          </select>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Alumno</th>
                <th>DNI</th>
                <th>Curso</th>
                <th>Turno</th>
                <th>Presentado</th>
                <th>Aprobado</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody id="alumnos-tbody">
              <tr data-nombre="Rodríguez, Lucas" data-curso="2° A" data-estado="Activo">
                <td><strong>Rodríguez, Lucas</strong></td>
                <td class="c-muted">40.123.456</td>
                <td>2° A</td>
                <td>Tarde</td>
                <td class="c-cyan">3</td>
                <td class="c-green">2</td>
                <td><span class="dot green"></span>Activo</td>
              </tr>
              <tr data-nombre="López, Valentina" data-curso="2° B" data-estado="Activo">
                <td><strong>López, Valentina</strong></td>
                <td class="c-muted">40.234.567</td>
                <td>2° B</td>
                <td>Tarde</td>
                <td class="c-cyan">2</td>
                <td class="c-green">2</td>
                <td><span class="dot green"></span>Activo</td>
              </tr>
              <tr data-nombre="Gómez, Mateo" data-curso="3° C" data-estado="Libre">
                <td><strong>Gómez, Mateo</strong></td>
                <td class="c-muted">41.345.678</td>
                <td>3° C</td>
                <td>Mañana</td>
                <td class="c-cyan">1</td>
                <td class="c-red">0</td>
                <td><span class="dot amber"></span>Libre</td>
              </tr>
              <tr data-nombre="Fernández, Sofía" data-curso="1° B" data-estado="Baja">
                <td><strong>Fernández, Sofía</strong></td>
                <td class="c-muted">39.456.789</td>
                <td>1° B</td>
                <td>Tarde</td>
                <td class="c-muted">0</td>
                <td class="c-muted">0</td>
                <td><span class="dot red"></span>Baja</td>
              </tr>
              <tr data-nombre="Martínez, Agustín" data-curso="2° A" data-estado="Activo">
                <td><strong>Martínez, Agustín</strong></td>
                <td class="c-muted">42.567.890</td>
                <td>2° A</td>
                <td>Tarde</td>
                <td class="c-cyan">3</td>
                <td class="c-green">3</td>
                <td><span class="dot green"></span>Activo</td>
              </tr>
              <tr data-nombre="Torres, Camila" data-curso="3° A" data-estado="Activo">
                <td><strong>Torres, Camila</strong></td>
                <td class="c-muted">40.678.901</td>
                <td>3° A</td>
                <td>Mañana</td>
                <td class="c-cyan">2</td>
                <td class="c-green">1</td>
                <td><span class="dot green"></span>Activo</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ── REPORTES ── -->
      <div class="page" id="page-reportes">
        <div class="page-header">
          <div class="page-title-lg">Reportes</div>
          <button class="btn-primary">↓ Exportar PDF</button>
        </div>

        <div class="report-grid">
          <div class="report-card">
            <div class="report-card-title">Tasa de aprobación</div>
            <div class="report-big c-green">82%</div>
            <div class="report-sub">78 de 95 presentados aprobaron</div>
          </div>
          <div class="report-card">
            <div class="report-card-title">Promedio general</div>
            <div class="report-big c-cyan">7.4</div>
            <div class="report-sub">Nota promedio del período actual</div>
          </div>
          <div class="report-card">
            <div class="report-card-title">Mesas realizadas</div>
            <div class="report-big">3 / 6</div>
            <div class="report-sub">De 6 mesas programadas</div>
          </div>
          <div class="report-card">
            <div class="report-card-title">Ausentismo</div>
            <div class="report-big c-amber">24.6%</div>
            <div class="report-sub">33 alumnos no se presentaron</div>
          </div>
        </div>

        <div class="chart-row">
          <div class="chart-box" style="flex: 2;">
            <div class="chart-title">Aprobados por materia</div>
            <div class="bar-label"><span class="c-mat">Matemáticas</span><span class="c-green">82%</span></div>
            <div class="bar-track"><div class="bar-fill green" style="width: 82%"></div></div>
            <div class="bar-label"><span class="c-fis">Física</span><span class="c-cyan">79%</span></div>
            <div class="bar-track"><div class="bar-fill cyan" style="width: 79%"></div></div>
            <div class="bar-label"><span class="c-qui">Química</span><span class="c-green">77%</span></div>
            <div class="bar-track"><div class="bar-fill green" style="width: 77%"></div></div>
            <div class="bar-label"><span>Historia</span><span class="c-amber">65%</span></div>
            <div class="bar-track"><div class="bar-fill amber" style="width: 65%"></div></div>
            <div class="bar-label"><span>Literatura</span><span class="c-amber">60%</span></div>
            <div class="bar-track"><div class="bar-fill amber" style="width: 60%"></div></div>
          </div>
          <div class="chart-box" style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <div class="chart-title" style="align-self: flex-start;">Inscriptos por turno</div>
            <div style="
              width: 100px; height: 100px; border-radius: 50%;
              background: conic-gradient(#c05a1a 0% 55%, #3db8dd 55% 100%);
              margin: 0 auto 14px;
            "></div>
            <div class="legend-row">
              <div class="legend-item">
                <div class="legend-dot" style="background: var(--accent)"></div>Tarde 55%
              </div>
              <div class="legend-item">
                <div class="legend-dot" style="background: var(--cyan)"></div>Mañana 45%
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── MI PERFIL ── -->
      <div class="page" id="page-perfil">
        <div class="page-header">
          <div class="page-title-lg">Mi Perfil</div>
          <button class="btn-primary">Editar perfil</button>
        </div>
        <div class="profile-wrap">
          <div class="profile-hero">
            <div class="profile-avatar">MG</div>
            <div>
              <div class="profile-name">María García</div>
              <div class="profile-role">Preceptora</div>
              <div class="profile-badge">Turno Tarde</div>
            </div>
          </div>
          <div class="profile-form">
            <div class="form-group">
              <div class="form-label">Nombre completo</div>
              <div class="form-value">María García</div>
            </div>
            <div class="form-group">
              <div class="form-label">Correo electrónico</div>
              <div class="form-value">m.garcia@eduprevias.edu.ar</div>
            </div>
            <div class="form-group">
              <div class="form-label">Rol</div>
              <div class="form-value">Preceptora</div>
            </div>
            <div class="form-group">
              <div class="form-label">Turno</div>
              <div class="form-value">Tarde</div>
            </div>
            <div class="form-group">
              <div class="form-label">Institución</div>
              <div class="form-value">EduPrevias — Sede Central</div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /content -->
  </main>

</div><!-- /app -->

<script>
  const PAGE_TITLES = {
    inicio:   'Inicio',
    mesas:    'Mesas de Examen',
    alumnos:  'Alumnos',
    reportes: 'Reportes',
    perfil:   'Mi Perfil'
  };

  function switchPage(page, el) {
    document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById('page-' + page).classList.add('active');
    document.getElementById('topbar-title').textContent = PAGE_TITLES[page] || page;
    document.querySelector('.main').scrollTop = 0;
  }

  function filtrarAlumnos() {
    const query  = document.getElementById('alumno-search').value.toLowerCase();
    const curso  = document.getElementById('filtro-curso').value;
    const estado = document.getElementById('filtro-estado').value;
    const rows   = document.querySelectorAll('#alumnos-tbody tr');

    rows.forEach(row => {
      const nombre   = row.dataset.nombre.toLowerCase();
      const rCurso   = row.dataset.curso;
      const rEstado  = row.dataset.estado;

      const matchNombre = nombre.includes(query);
      const matchCurso  = !curso  || rCurso  === curso;
      const matchEstado = !estado || rEstado === estado;

      row.style.display = (matchNombre && matchCurso && matchEstado) ? '' : 'none';
    });
  }
</script>

</body>
</html>