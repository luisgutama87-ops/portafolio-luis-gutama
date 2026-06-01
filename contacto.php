<?php
// 1. Incluir la conexión a la base de datos
require_once 'includes/conexion.php';

$mensaje_estado = "";

// 2. Procesar el formulario si se envió por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturar y limpiar los datos para evitar inyecciones SQL
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $correo = $conn->real_escape_string($_POST['correo']);
    $mensaje = $conn->real_escape_string($_POST['mensaje']);

    // 3. Insertar los datos en la base de datos
    $sql = "INSERT INTO mensajes (nombre, correo, mensaje) VALUES ('$nombre', '$correo', '$mensaje')";

    if ($conn->query($sql) === TRUE) {
        $mensaje_estado = '<div class="alert alert-success" role="alert">¡Gracias, ' . htmlspecialchars($nombre) . '! Tu mensaje se guardó correctamente en la base de datos.</div>';
    } else {
        $mensaje_estado = '<div class="alert alert-danger" role="alert">Hubo un error al guardar: ' . $conn->error . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | Luis Gutama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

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

    <main class="container mt-5 flex-grow-1">
        <section class="row justify-content-center">
            <div class="col-md-8 bg-white p-5 rounded shadow-sm">
                <h2 class="mb-4 text-center">Ponte en contacto conmigo</h2>
                
                <?php echo $mensaje_estado; ?>
                
                <form action="contacto.php" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Ej. Juan Pérez">
                    </div>
                    
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" required placeholder="ejemplo@correo.com">
                    </div>
                    
                    <div class="mb-3">
                        <label for="mensaje" class="form-label">Mensaje</label>
                        <textarea class="form-control" id="mensaje" name="mensaje" rows="5" required placeholder="Escribe tu mensaje aquí..."></textarea>
                    </div>
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary px-5 btn-enviar">Enviar Mensaje</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer class="text-center mt-5 p-4 bg-dark text-white mt-auto">
        <p class="mb-0">&copy; <?php echo date("Y"); ?> Luis Gutama. Todos los derechos reservados.</p>
    </footer>

</body>
</html>