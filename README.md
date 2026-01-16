# Centro de Lenguas Extranjeras

Plataforma web para el aprendizaje de lenguas extranjeras desarrollada con PHP, PostgreSQL, HTML, CSS y JavaScript.

## Características

- Sistema de autenticación (registro/login)
- Catálogo de cursos de múltiples idiomas
- Lecciones estructuradas con contenido multimedia
- Ejercicios interactivos de práctica
- Seguimiento de progreso del estudiante
- Sistema de puntuación y evaluación
- Interfaz responsive y moderna

## Tecnologías Utilizadas

- **Backend:** PHP 7.4+
- **Base de Datos:** PostgreSQL 12+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Servidor Web:** Apache 2.4+

## Requisitos del Sistema

- PHP 7.4 o superior con extensiones:
  - pgsql
  - pdo_pgsql
  - mbstring
  - json
- PostgreSQL 12 o superior
- Apache 2.4 o superior con mod_rewrite habilitado
- Navegador web moderno

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd Centro-de-lenguas-extranjeras
```

### 2. Configurar la base de datos

Crear la base de datos en PostgreSQL:

```bash
# Conectar a PostgreSQL
psql -U postgres

# Crear la base de datos
CREATE DATABASE language_learning_platform;

# Salir de psql
\q

# Ejecutar el schema
psql -U postgres -d language_learning_platform -f database/schema.sql
```

### 3. Configurar la aplicación

Editar el archivo `config/config.php` con tus credenciales de base de datos:

```php
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'language_learning_platform');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
```

### 4. Configurar Apache

#### Opción A: Configurar Virtual Host

Crear un archivo de configuración en `/etc/apache2/sites-available/lenguas.conf`:

```apache
<VirtualHost *:80>
    ServerName lenguas.local
    DocumentRoot /ruta/completa/Centro-de-lenguas-extranjeras/public

    <Directory /ruta/completa/Centro-de-lenguas-extranjeras/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/lenguas_error.log
    CustomLog ${APACHE_LOG_DIR}/lenguas_access.log combined
</VirtualHost>
```

Habilitar el sitio:

```bash
sudo a2ensite lenguas.conf
sudo a2enmod rewrite
sudo systemctl restart apache2
```

Agregar al archivo `/etc/hosts`:

```
127.0.0.1   lenguas.local
```

#### Opción B: Usar el directorio htdocs de XAMPP/WAMP

Copiar el proyecto a la carpeta htdocs y acceder mediante:

```
http://localhost/Centro-de-lenguas-extranjeras/public/
```

### 5. Poblar con datos de ejemplo (Opcional)

```bash
psql -U postgres -d language_learning_platform -f database/sample_data.sql
```

## Estructura del Proyecto

```
Centro-de-lenguas-extranjeras/
├── config/              # Archivos de configuración
│   ├── config.php       # Configuración principal
│   └── database.php     # Clase de conexión a BD
├── database/            # Scripts SQL
│   ├── schema.sql       # Schema de la base de datos
│   └── sample_data.sql  # Datos de ejemplo
├── public/              # Directorio público (raíz web)
│   ├── css/            # Estilos CSS
│   ├── js/             # JavaScript
│   ├── images/         # Imágenes
│   └── index.php       # Punto de entrada
├── src/
│   ├── controllers/    # Controladores
│   ├── models/         # Modelos
│   └── views/          # Vistas
│       ├── auth/       # Vistas de autenticación
│       ├── courses/    # Vistas de cursos
│       ├── lessons/    # Vistas de lecciones
│       ├── dashboard/  # Vista del dashboard
│       └── partials/   # Componentes reutilizables
├── .htaccess           # Configuración Apache raíz
└── README.md           # Este archivo
```

## Usuarios por Defecto

Después de ejecutar el schema, se crea un usuario administrador:

- **Usuario:** admin
- **Contraseña:** admin123
- **Email:** admin@lenguasextranjeras.com

**¡IMPORTANTE!** Cambiar la contraseña después del primer inicio de sesión.

## Uso

### Para Estudiantes

1. Registrarse en la plataforma
2. Explorar el catálogo de cursos
3. Inscribirse en un curso
4. Completar lecciones y ejercicios
5. Seguir el progreso en el dashboard

### Para Administradores

Los administradores pueden:
- Gestionar usuarios
- Crear y editar cursos
- Agregar lecciones y ejercicios
- Ver estadísticas

## Desarrollo

### Agregar un nuevo idioma

Insertar en la tabla `languages`:

```sql
INSERT INTO languages (name, code, flag_emoji, description)
VALUES ('Ruso', 'ru', '🇷🇺', 'Aprende el idioma de Tolstói y Dostoievski');
```

### Crear un nuevo curso

Usar el modelo `Course` o insertar directamente:

```sql
INSERT INTO courses (language_id, title, description, level, difficulty, created_by, is_published)
VALUES (1, 'Inglés para Principiantes', 'Curso básico de inglés', 'beginner', 1, 1, TRUE);
```

## Seguridad

- Las contraseñas se almacenan con hash bcrypt
- Protección contra SQL injection mediante consultas preparadas
- Validación de datos de entrada
- Sesiones seguras
- Headers de seguridad HTTP

## Soporte y Contribuciones

Para reportar bugs o solicitar características, crear un issue en el repositorio.

## Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.

## Autor

Desarrollado con ❤️ para el aprendizaje de idiomas

## Versión

v1.0.0 - Enero 2026
