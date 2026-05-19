<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Interfaz Alumno</title>
  <link rel="stylesheet" href="alumno.css">
</head>
<body>
<<<<<<< HEAD
=======
    
<!-- ========== NAV ========== -->
<nav class="barra-lateral">
>>>>>>> af37d16 (Materias Previas)

  <nav class="barra-lateral">

<<<<<<< HEAD
    <div class="logo">
      <img src="../assets/logo.png" alt="Logo EduPrevias" class="logo__imagen">
      <span class="logo__nombre">EduPrevias</span>
    </div>

    <div class="nav__grupo">
      <p class="nav__seccion-titulo">Principal</p>

      <div class="nav__item">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="1" y="1" width="6" height="6" rx="1"/>
          <rect x="9" y="1" width="6" height="6" rx="1"/>
          <rect x="1" y="9" width="6" height="6" rx="1"/>
          <rect x="9" y="9" width="6" height="6" rx="1"/>
        </svg>
        Inicio
      </div>

      <div class="nav__item">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1z"/>
          <path d="M5 5h6M5 8h6M5 11h4"/>
        </svg>
        Materias Previas
      </div>

      <div class="nav__item">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="6" cy="5" r="3"/>
          <circle cx="11.5" cy="6.5" r="2"/>
          <path d="M1 14c0-3 2.2-5 5-5"/>
          <path d="M9 14c0-2 1.5-3.5 3.5-3.5"/>
        </svg>
        Alumnos
      </div>

      <div class="nav__item">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="2" y="3" width="12" height="11" rx="1"/>
          <path d="M5 3V1M11 3V1M2 7h12"/>
        </svg>
        Exámenes
      </div>

      <div class="nav__item">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M2 13h12"/>
          <rect x="3" y="7" width="2" height="4"/>
          <rect x="7" y="5" width="2" height="6"/>
          <rect x="11" y="3" width="2" height="8"/>
        </svg>
        Resultados
      </div>

      <div class="nav__item">
        <svg class="nav__icono" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M2 3h12v8H6l-4 3z"/>
        </svg>
        Tutorías
      </div>
    </div>

    <div class="nav__grupo">
      <p class="nav__seccion-titulo">Personal</p>

      <div class="nav__item">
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

    <div class="usuario">
      <div class="usuario__avatar">LR</div>
      <div>
        <div class="usuario__nombre">Lucia Rodriguez</div>
        <div class="usuario__rol">5° Año</div>
      </div>
=======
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
>>>>>>> af37d16 (Materias Previas)
    </div>

  </nav>

  <main class="main-content">
    <!-- Sección Inicio -->
  </main>

<!-- ========== SECCIÓN INICIO ========== -->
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

  </div><!-- fin .inicio-grilla -->
</div><!-- fin #page-inicio -->




<!-- ========== SECCIÓN MATERIAS PREVIAS ========== -->

<div class="main-content page" id="page-materias-previas">

  <!-- HEADER: título + campanita + botón inscribirse -->
  <div class="page-header">
    <h1 class="page-titulo">Materias Previas</h1>
    <div class="page-header__linea"></div>
    <div class="page-header__acciones">
      <button class="btn-campana" title="Notificaciones">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
          <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span class="btn-campana__dot"></span>
      </button>
      <button class="btn-primario">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
          <path d="M8 2v12M2 8h12"/>
        </svg>
        Inscribirme a Previa
      </button>
    </div>
  </div>

  <!-- BANNER INFORMATIVO -->
  <div class="banner-info">
    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" width="15" height="15" style="flex-shrink:0; color:#4a8cf0;">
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
        <button class="btn-desinscribir" id="btn-card-matematica" onclick="desinscribir('insc-matematica', 'card-matematica')">Desinscribir</button>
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
        <button class="btn-desinscribir" id="btn-card-fisica" onclick="desinscribir('insc-fisica', 'card-fisica')">Desinscribir</button>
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
        <button class="btn-cupo-lleno" id="btn-card-quimica" onclick="inscribirse('insc-quimica-nueva', 'card-quimica', 'Química', '3° Año · Prof. Romero')">Cupo lleno</button>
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
        <button class="btn-cupo-lleno" id="btn-card-historia" onclick="inscribirse('insc-historia-nueva', 'card-historia', 'Historia', '3° Año · Prof. Díaz')">Cupo lleno</button>
      </div>

    </div>
  </div>

</div><!-- fin #page-materias-previas -->




<!-- ========== SCRIPT ========== -->
<script>
  /* ---- NAVEGACIÓN ---- */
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

  document.addEventListener('DOMContentLoaded', function() {
    navegarA('page-inicio');
  });


  /* ---- DESINSCRIBIR ----
     idFila    = id del div en "Mis Inscripciones" a ocultar
     idCard    = id de la card en el grid de disponibles a cambiar
  */
  function desinscribir(idFila, idCard) {
    // Ocultar la fila en Mis Inscripciones
    var fila = document.getElementById(idFila);
    if (fila) fila.style.display = 'none';

    // En la card del grid: ocultar badge "Inscripta" y cambiar botón
    var card = document.getElementById(idCard);
    if (!card) return;

    // Ocultar badge inscripta de la card
    var badge = card.querySelector('.chip--inscripta');
    if (badge) badge.style.display = 'none';

    // Reemplazar botón Desinscribir → Inscribirme
    var btnCard = card.querySelector('.btn-desinscribir');
    if (btnCard) {
      btnCard.textContent = '+ Inscribirme';
      btnCard.className = 'btn-inscribirse';
      // Al hacer click en Inscribirme vuelve al estado anterior
      btnCard.onclick = function() { reinscribir(idFila, idCard); };
    }

    // Quitar opacidad reducida si la tenía
    card.classList.remove('mp-card--inactiva');
  }


  /* ---- REINSCRIBIR (al hacer click en "+ Inscribirme" dentro de la card) ---- */
  function reinscribir(idFila, idCard) {
    // Mostrar la fila en Mis Inscripciones
    var fila = document.getElementById(idFila);
    if (fila) fila.style.display = '';

    // En la card: mostrar badge y restaurar botón Desinscribir
    var card = document.getElementById(idCard);
    if (!card) return;

    var badge = card.querySelector('.chip--inscripta');
    if (badge) badge.style.display = '';

    var btnCard = card.querySelector('.btn-inscribirse');
    if (btnCard) {
      btnCard.textContent = 'Desinscribir';
      btnCard.className = 'btn-desinscribir';
      btnCard.onclick = function() { desinscribir(idFila, idCard); };
    }
  }


  /* ---- INSCRIBIRSE (desde cards con "Cupo lleno" — por ahora solo cambia el botón) ---- */
  function inscribirse(idFilaNueva, idCard, nombre, sub) {
    // Por ahora solo cambia el botón a "Desinscribir" para simular la acción
    var card = document.getElementById(idCard);
    if (!card) return;

    var btn = card.querySelector('.btn-cupo-lleno');
    if (btn) {
      btn.textContent = 'Desinscribir';
      btn.className = 'btn-desinscribir';
      btn.onclick = function() { desinscribir(idFilaNueva, idCard); };
    }

    // Agregar badge Inscripta al top de la card
    var top = card.querySelector('.mp-card__top');
    if (top && !top.querySelector('.chip--inscripta')) {
      var badge = document.createElement('span');
      badge.className = 'chip chip--inscripta';
      badge.id = 'badge-card-' + idCard;
      badge.textContent = 'Inscripta';
      top.appendChild(badge);
    }
  }
</script>


</body>
</html>