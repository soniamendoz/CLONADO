
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bienvenida</title>
  <link rel="stylesheet" href="Bienvenido.css">
</head>

<body>

  <main class="entorno" aria-label="Bienvenida EduPreviás">
    <section class="seccion">
        <h3 class="primero">Plataforma Educativa</h3>

      <h1>BIENVENIDO A EDUPREVIAS</h1>

      <p class="descripcion">
        EduPrevias es un espacio digital diseñado para organizar, gestionar y facilitar el proceso de materias previas.</p>
      <div class="botones">
      <button class="btn iniciar" id="btnIniciar">Iniciar sesión</button>
        
      </div>
    </section>
  </main>


<div class="modal-overlay" id="modalOverlay">
    <div class="modal">

      <button class="modal-cerrar" id="btnCerrar">&#x2715;</button>

      <h2 class="modal-titulo" id="modalTitulo">Iniciar sesión</h2>
      <p class="modal-subtitulo">Accedé a tu cuenta de EduPrevias</p>

      <div class="modal-divider">
        <span></span>
        <i>✦</i>
        <span></span>
      </div>

      <form id="formLogin" >
        <div class="campo">
          <label for="username">Nombre de Usuario</label>
          <input type="text" id="username" name="username" placeholder="Usuario" required />
        </div>

        <div class="campo">
          <label for="password">Contraseña</label>
          <input type="password" id="password" name="password" placeholder="••••••••" required />
        </div>

        <button type="submit" class="btn-modal">Ingresar</button>
      </form>


    </div>
  </div>





    <script>
    const overlay   = document.getElementById('modalOverlay');
    const btnAbrir  = document.getElementById('btnIniciar');
    const btnCerrar = document.getElementById('btnCerrar');

    function abrirModal() {
      overlay.classList.add('activo');
      document.getElementById('username').focus();
    }

    function cerrarModal() {
      overlay.classList.remove('activo');
      btnAbrir.focus();
    }

    btnAbrir.addEventListener('click', abrirModal);
    btnCerrar.addEventListener('click', cerrarModal);

    // Cerrar al hacer clic fuera del cuadro
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) cerrarModal();
    });

    // Cerrar con Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && overlay.classList.contains('activo')) cerrarModal();
    });

    // Manejo básico del formulario
    document.getElementById('formLogin').addEventListener('submit', (e) => {
      e.preventDefault();
      const email    = document.getElementById('username').value.trim();
      const password = document.getElementById('password').value;
      if (!email || !password) return;
      // Aquí conectás con tu backend
      console.log('Iniciando sesión con:', username);
    });

  </script>

 

</body>
</html>