Documentos Marca de Agua
El sistema funciona con varios servicios Docker Compose:
•	Nginx: es el servidor web que publica la aplicación en el puerto 8080.
•	Laravel: se encarga del login, la lógica del sistema y la interfaz.
•	API de marca de agua (Python + Flask): recibe los archivos y les aplica la marca de agua.
•	PostgreSQL: guarda toda la información de los documentos y usuarios.

Cuando un usuario sube un documento:
Desde Laravel se envía el PDF junto con la imagen de la marca de agua al servicio en Python.
El servicio en Python coloca la imagen centrada y con transparencia en cada página del PDF.
Luego devuelve el archivo ya procesado a Laravel.
Laravel lo guarda y registra sus datos en la base de datos.
Requisitos
Solo necesitas tener instalado:
Docker,
Docker Compose (versión 2 o superior),
No hace falta instalar PHP, Python ni PostgreSQL 

Cómo levantar el proyecto
Desde la carpeta raíz del proyecto (levanta los dos servicios);
bash
# Crear archivo de configuración
cp .env.example .env
# Levantar todos los servicios
docker compose up -d --build
La primera vez puede tardar un poco porque descarga e instala todo lo necesario.
Cuando termine, podrás acceder en:
http://localhost:8080
Las migraciones y usuarios de prueba se crean automáticamente.
Acceso al sistema
 usuarios:

ana@gestiondoc.test / 12345678
bruno@gestiondoc.test / 12345678
carla@gestiondoc.test / 12345678

Comandos útiles
bash
# Ver contenedores activos
docker compose ps
# Ver logs de Laravel
docker compose logs -f laravel
# Detener servicios (sin borrar datos)
docker compose down

# Detener y borrar todo (incluida la base de datos)
docker compose down -v
