Portafolio Personal y Sistema de Contacto Web

Descripción del Proyecto

Este proyecto es un sitio web personal interactivo desarrollado para consolidar conocimientos en el desarrollo web estructurado (Frontend y Backend).
El sistema incluye una página principal de presentación, un formulario de contacto funcional que almacena mensajes en una base de datos, y un panel de administración seguro para gestionar la información recibida.

Tecnologías Utilizadas

Frontend: HTML5 semántico y CSS personalizado (Framework Bootstrap 5).

Backend: PHP puro con manejo de sesiones seguras.

Base de Datos: MySQL (con protección contra inyecciones SQL).

Seguridad: Encriptación de contraseñas utilizando el algoritmo Bcrypt (password_hash).

Estructura del Sitio

index.php: Página principal con biografía, foto y sección dinámica de hobbies.

contacto.php: Formulario de contacto con validación en cliente (HTML5) y servidor (PHP).

login.php: Interfaz de acceso seguro para el administrador.

admin.php: Panel de control protegido por sesiones para visualizar los mensajes recibidos.

logout.php: Destrucción segura de sesiones.

includes/conexion.php: Lógica centralizada de conexión a la base de datos MySQL.

css/style.css: Hoja de estilos complementaria.

foto/: Directorio de recursos gráficos.

Instrucciones para Uso Local

Descargar el código fuente y colocar la carpeta en el directorio público del servidor local (ej. htdocs en XAMPP).

Crear una base de datos en MySQL llamada portafolio_db.

Ejecutar el siguiente script SQL para generar las tablas necesarias:

CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    clave VARCHAR(255) NOT NULL
);


Actualizar las credenciales y el puerto en el archivo includes/conexion.php según el entorno de despliegue.

Acceso al Panel de Administración

Para evaluar el panel de administración seguro (protegido con sesiones y Bcrypt), acceda a la ruta /login.php con las siguientes credenciales:

Usuario: luis

Contraseña: 122333

Nota de seguridad: El archivo ejecutable original utilizado para generar el hash de esta contraseña en la base de datos ha sido renombrado a codigo_crear_admin.txt para evitar vulnerabilidades en el entorno de producción, manteniendo el código visible para su evaluación académica.

Enlace al Proyecto Desplegado

http://luisgutama.infinityfreeapp.com/contacto.php
http://luisgutama.infinityfreeapp.com/login.php

Desarrollado por

Luis Gutama