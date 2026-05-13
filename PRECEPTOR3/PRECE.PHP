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

  <!-- SECCION MESAS -->

<div class="seccion-materias">

  <!-- HEADER -->
  <div class="materias-header">
    <h3>Mis Materias</h3>
    <a href="#">Ver todo</a>
  </div>

  <!-- GRID -->
  <div class="mesas-grid">

    <!-- MATEMATICA -->
    <div class="mesa-card">

      <div class="mesa-info">
        <div class="linea-color linea-naranja"></div>

        <div>
          <h4>Matemática</h4>
          <p>4° Año · 8 alumnos inscriptos</p>
        </div>
      </div>

      <div class="badge-alumnos badge-naranja">
        8 alumnos
      </div>

    </div>

    <!-- FISICA -->
    <div class="mesa-card">

      <div class="mesa-info">
        <div class="linea-color linea-azul"></div>

        <div>
          <h4>Física</h4>
          <p>4° Año · 6 alumnos inscriptos</p>
        </div>
      </div>

      <div class="badge-alumnos badge-azul">
        6 alumnos
      </div>

    </div>

    <!-- ALGEBRA -->
    <div class="mesa-card">

      <div class="mesa-info">
        <div class="linea-color linea-verde"></div>

        <div>
          <h4>Álgebra</h4>
          <p>5° Año · 4 alumnos inscriptos</p>
        </div>
      </div>

      <div class="badge-alumnos badge-verde">
        4 alumnos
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
     <button class="btn-nueva">
      + Nueva Mesa
    </button>
  </div>


  <div class="tabla-contenedor">

    <table>

      <thead>
        <tr>
          <th>MESA</th>
          <th>MATERIA</th>
          <th>CURSO</th>
          <th>FECHA</th>
          <th>HORA</th>
          <th>PRESENTADOS</th>
          <th>APROBADOS</th>
          <th>ESTADO</th>
        </tr>
      </thead>

      <tbody>

        <tr>
          <td>Mesa 1</td>

          <td class="materia">
            <span class="punto naranja"></span>
            Matemáticas
          </td>

          <td>2° A</td>
          <td>Vie 27/03</td>
          <td>10:00</td>

          <td class="numero naranja-text">
            34
          </td>

          <td class="numero verde-text">
            28
          </td>

          <td>
            <span class="estado finalizada">
              Finalizada
            </span>
          </td>
        </tr>

        <tr>
          <td>Mesa 2</td>

          <td class="materia">
            <span class="punto azul"></span>
            Física
          </td>

          <td>2° B</td>
          <td>Sáb 28/03</td>
          <td>09:30</td>

          <td class="numero naranja-text">
            29
          </td>

          <td class="numero verde-text">
            23
          </td>

          <td>
            <span class="estado finalizada">
              Finalizada
            </span>
          </td>
        </tr>

        <tr>
          <td>Mesa 3</td>

          <td class="materia">
            <span class="punto verde"></span>
            Química
          </td>

          <td>2° A</td>
          <td>Vie 27/03</td>
          <td>14:00</td>

          <td class="numero naranja-text">
            26
          </td>

          <td class="numero verde-text">
            20
          </td>

          <td>
            <span class="estado finalizada">
              Finalizada
            </span>
          </td>
        </tr>

        <tr>
          <td>Mesa 4</td>

          <td class="materia">
            <span class="punto violeta"></span>
            Historia
          </td>

          <td>3° C</td>
          <td>Lun 30/03</td>
          <td>11:00</td>

          <td>—</td>
          <td>—</td>

          <td>
            <span class="estado pendiente">
              Pendiente
            </span>
          </td>
        </tr>

        <tr>
          <td>Mesa 5</td>

          <td class="materia">
            <span class="punto celeste"></span>
            Literatura
          </td>

          <td>1° B</td>
          <td>Mar 31/03</td>
          <td>08:30</td>

          <td>—</td>
          <td>—</td>

          <td>
            <span class="estado proxima">
              Próxima
            </span>
          </td>
        </tr>

      </tbody>

    </table>

  </div>


  
</div>




 <!====== SECCION ALUMNOS =======>
<div class="main-content page" id="page-alumnos">

  <!-- HEADER -->
  <div class="header">
    <h1>Alumnos</h1>
  </div>
</div>
 

 <!====== SECCION REPORTES =======>
<div class="main-content page" id="page-reportes">

  <!-- HEADER -->
  <div class="header">
    <h1>Reportes</h1>
  </div>
</div>

 <!====== SECCION PERFIL =======>
<div class="main-content page" id="page-mi-perfil">

  <!-- HEADER -->
  <div class="header">
    <h1>Mi Perfil</h1>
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