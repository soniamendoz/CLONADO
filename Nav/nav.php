<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard EduPrevias</title>
    <link rel="stylesheet" href="nav.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <div class="dashboard">

        <!-- NAV -->
        <aside class="sidebar">
            <div class="logo-box">
                <img src="logo.png" alt="Logo">
                <h2>EduPrevias</h2>
            </div>

            <div class="menu-title">PRINCIPAL</div>

            <ul class="menu">
                <li class="active">
                    <i class="fa-solid fa-house"></i>
                    <span>Inicio</span>
                </li>
            </ul>
        </aside>

        <!-- CONTENIDO -->
        <main class="content">

            <!-- TITULO CON LINEA -->
            <div class="title-section">
                <h1>Inicio</h1>
                <div class="title-line"></div>
            </div>

            <!-- HEADER -->
            <div class="welcome-card">
                <div>
                    <h2>¡Hola, Prof. García! 👋</h2>
                    <p>Martes, 21 de abril de 2026 · Turno tarde</p>
                </div>

                <div class="stats">
                    <div>
                        <h3>3</h3>
                        <span>Materias</span>
                    </div>

                    <div>
                        <h3>18</h3>
                        <span>Alumnos Inscriptos</span>
                    </div>

                    <div>
                        <h3>2</h3>
                        <span>Exámenes Próximos</span>
                    </div>
                </div>
            </div>

            <!-- CARDS -->
            <div class="cards-grid">

                <!-- MATERIAS -->
                <div class="card">
                    <div class="card-header">
                        <h2>📚 Mis Materias</h2>
                        <a href="#">Ver todo</a>
                    </div>

                    <div class="item-card">
                        <div>
                            <h3>Matemática</h3>
                            <p>4° Año · 8 alumnos inscriptos</p>
                        </div>
                        <span class="badge orange">8 alumnos</span>
                    </div>

                    <div class="item-card">
                        <div>
                            <h3>Física</h3>
                            <p>4° Año · 6 alumnos inscriptos</p>
                        </div>
                        <span class="badge blue">6 alumnos</span>
                    </div>

                    <div class="item-card">
                        <div>
                            <h3>Álgebra</h3>
                            <p>5° Año · 4 alumnos inscriptos</p>
                        </div>
                        <span class="badge green">4 alumnos</span>
                    </div>
                </div>

                <!-- EXAMENES -->
                <div class="card">
                    <div class="card-header">
                        <h2>📝 Próximos Exámenes</h2>
                        <a href="#">Ver todo</a>
                    </div>

                    <div class="item-card exam-card">
                        <div class="exam-date">
                            <strong>04</strong>
                            <span>ABR</span>
                        </div>

                        <div>
                            <h3>Matemática (Previa)</h3>
                            <p>08:00 hs · Aula 12 · 8 alumnos</p>
                        </div>

                        <span class="badge orange">13 días</span>
                    </div>

                    <div class="item-card exam-card">
                        <div class="exam-date">
                            <strong>18</strong>
                            <span>ABR</span>
                        </div>

                        <div>
                            <h3>Física (Previa)</h3>
                            <p>10:00 hs · Aula 7 · 6 alumnos</p>
                        </div>

                        <span class="badge blue">27 días</span>
                    </div>

                    <div class="item-card exam-card">
                        <div class="exam-date">
                            <strong>02</strong>
                            <span>MAY</span>
                        </div>

                        <div>
                            <h3>Álgebra (Previa)</h3>
                            <p>09:00 hs · Aula 3 · 4 alumnos</p>
                        </div>

                        <span class="badge green">41 días</span>
                    </div>
                </div>

            </div>

        </main>

    </div>

</body>
</html>
