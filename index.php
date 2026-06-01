<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luis Gutama | Portafolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Portafolio de Luis</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
            </ul>
        </div>
    </div>
</nav>
    </header>

    <main class="container mt-5">
        <section class="row align-items-center bg-white p-5 rounded shadow-sm mb-5">
            <div class="col-md-4 text-center">
                <img src="foto/mi_perfil.jpg" alt="Foto de Luis Gutama" class="img-fluid rounded-circle mb-3 border border-3 border-primary" style="max-width: 250px;">
            </div>
            <div class="col-md-8">
                <h1 class="display-5 fw-bold">¡Hola! Soy Luis Gutama</h1>
                <h4 class="text-muted">Operador de Maquinaria Pesada y Entusiasta de la Tecnología</h4>
                <p class="mt-3 fs-5">
                    Bienvenido a mi sitio web personal. Soy un apasionado por el fútbol y el vóley, resido en la ciudad de Loja. Actualmente estoy estudiando el quinto ciclo de la carrera de Tecnologías de la Información. Me apasiona el Deporte, la optimización de sistemas y el aprendizaje constante. Me encanta enfrentar nuevos retos y llevar la lógica de programación a la práctica para construir herramientas eficientes.
                </p>
            </div>
        </section>

        <section class="mb-5">
            <h2 class="text-center mb-4">Mis Hobbies</h2>
            <div class="row g-4">
                
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="foto/futbol.jpg" class="card-img-top" alt="Jugando fútbol" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Fútbol</h5>
                            <p class="card-text">Disfruto de la estrategia, el trabajo en equipo y la energía de un buen partido en la cancha.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="foto/leer.jpg" class="card-img-top" alt="Libro abierto" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Leer</h5>
                            <p class="card-text">Me apasiona la lectura, es mi forma de desconectar, aprender cosas nuevas y expandir mi perspectiva.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="foto/voley.jpg" class="card-img-top" alt="Pelota de vóley" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">Vóley</h5>
                            <p class="card-text">Un deporte que exige reflejos rápidos y buena coordinación. Perfecto para mantenerme activo.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <footer class="text-center mt-auto p-4 bg-dark text-white">
        <p class="mb-0">&copy; <?php echo date("Y"); ?> Luis Gutama. Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>