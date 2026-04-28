<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduPrevias</title>
  <link rel="stylesheet" href="bienvenido.css">
</head>

<body>

<main class="entorno">
  <section class="seccion">

    <h3 class="primero">Plataforma Educativa</h3>

    <h1>Bienvenido a EduPrevias</h1>

    <p class="descripcion">
      EduPrevias es un espacio digital diseñado para organizar, gestionar y facilitar el proceso de materias previas.
    </p>

    <button class="btn iniciar" id="btnIniciar">Iniciar sesión</button>

  </section>
</main>

<!-- MODAL LOGIN -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">

    <button class="modal-cerrar" id="btnCerrar">✕</button>

    <h2 class="modal-titulo">Iniciar sesión</h2>

    <form method="POST">

      <div class="campo">
        <label>Usuario</label>
        <input type="text" name="username" required>
      </div>

      <div class="campo">
        <label>Contraseña</label>
        <input type="password" name="password" required>
      </div>

      <button type="submit" class="btn-modal">Ingresar</button>

    </form>

  </div>
</div>

<script>
// ABRIR MODAL
const overlay = document.getElementById('modalOverlay');
const btnAbrir = document.getElementById('btnIniciar');
const btnCerrar = document.getElementById('btnCerrar');

btnAbrir.addEventListener('click', () => {
  overlay.classList.add('activo');
});

btnCerrar.addEventListener('click', () => {
  overlay.classList.remove('activo');
});

// cerrar clic afuera
overlay.addEventListener('click', (e) => {
  if (e.target === overlay) {
    overlay.classList.remove('activo');
  }
});
;
</script>

</body>
</html>