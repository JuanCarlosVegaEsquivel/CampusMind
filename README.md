# CampusMind

Plataforma web de bienestar y salud mental para estudiantes universitarios: seguimiento del estado de ánimo, recursos de autocuidado y conexión con profesionales de psicología y orientación.

Proyecto del curso SC-502 Ambiente Web Cliente/Servidor, grupo 1.

## Qué hace

CampusMind tiene tres tipos de usuario. Después de iniciar sesión, cada persona entra al módulo de su rol.

**Estudiante**
- **Check-in diario:** registra su ánimo y su nivel de estrés, con una nota opcional.
- **Mis tendencias:** gráficos de las últimas dos semanas y de cada semana del cuatrimestre, con los exámenes y las semanas de parciales marcados.
- **Calendario académico:** anota sus exámenes y entregas.
- **Autocuidado:** biblioteca de recursos (respiración, manejo del estrés, sueño y organización del tiempo), con búsqueda y favoritos.
- **Mis citas:** solicita, reprograma o cancela citas con un profesional.
- **Mi perfil:** decide qué le comparte a cada profesional (su ánimo y su calendario).

**Profesional** (psicología u orientación)
- **Mi jornada:** las sesiones del día y de la semana.
- **Agenda de citas:**
  - acepta o rechaza solicitudes;
  - agenda, mueve o cancela citas;
  - bloquea horarios y define su horario de atención.
- **Estudiantes en seguimiento:** ve solo lo que cada estudiante decidió compartir y escribe notas de cada sesión.

**Administrador**
- **Resumen y estadísticas:** datos generales y anónimos de uso.
- **Gestión:** usuarios, profesionales y recursos de autocuidado.
- **Cuentas:** puede desactivar una cuenta sin borrar su historial.

**Para todos**
- **Ayuda en crisis:** disponible en todas las pantallas, incluso sin iniciar sesión.
- **Cuenta:** registro, inicio de sesión, recuperar contraseña, Mi perfil y cambiar contraseña.
- **Carné:** cada cuenta recibe uno automático: FI001… estudiantes, PR001… profesionales y AD001… administradores.

## Tecnologías

| Parte | Tecnología |
|---|---|
| Cliente | HTML5, CSS3 y JavaScript (las pantallas piden y envían los datos con `fetch` en formato JSON) |
| Diseño | Bootstrap 5.3.8, cargado desde su CDN (hace falta conexión a internet) |
| Servidor | PHP 8.2 con arquitectura MVC (modelos, vistas y controladores), basada en el ejemplo visto en clase |
| Base de datos | MySQL 8, con la extensión `mysqli` y sentencias preparadas |
| Servidor web | Apache de XAMPP, con `mod_rewrite` para las direcciones de la aplicación |
| Control de versiones | Git y GitHub |

Seguridad:
- las contraseñas se guardan cifradas con `password_hash`;
- las consultas usan sentencias preparadas para evitar inyección SQL;
- cada módulo revisa el rol de la sesión antes de mostrar o cambiar datos.

## Cómo iniciarlo

Necesita **XAMPP** (Apache con PHP 8) y **MySQL 8** (el de XAMPP, o MySQL Server con Workbench).

1. **Copie el proyecto en `htdocs`**, por ejemplo clonándolo:
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/JuanCarlosVegaEsquivel/CampusMind.git
   ```
2. **Cree la base de datos.** Ejecute completo el archivo `base-de-datos/campusmind.sql`, en MySQL Workbench o en phpMyAdmin. El script crea la base `campusmind`, sus tablas y los datos de prueba.
   - Si la base ya existía, bórrela antes con `DROP DATABASE campusmind;`, porque el script es para una base nueva.
   - Las fechas de los datos de prueba dependen del día en que se ejecuta el script. Para una demostración conviene ejecutarlo ese mismo día.
3. **Ponga su usuario y contraseña de MySQL** en `app/config/config.php` (`DB_USER` y `DB_PASS`). No suba su contraseña a GitHub: bórrela antes de hacer commit.
4. **Encienda Apache** (y MySQL, si usa el de XAMPP) desde el panel de XAMPP.
5. **Abra en el navegador:** `http://localhost/CampusMind/public`

### Usuarios de prueba

Todos tienen la contraseña `Prueba2026!`

| Correo | Rol |
|---|---|
| j.vega@campusmind.cr | Administrador |
| g.duarte@campusmind.cr | Profesional (psicología) |
| j.rojas@campusmind.cr | Profesional (orientación) |
| edwin.miranda@ufide.ac.cr | Estudiante |
| keylin.lacayo@ufide.ac.cr | Estudiante |
| pablo.duran@ufide.ac.cr | Estudiante |

También puede crear una cuenta de estudiante nueva desde **Crear mi cuenta**.

### Estructura de carpetas

```
CampusMind/
├── public/                          entrada de la aplicación (index.php), estilos y JavaScript generales
├── app/
│   ├── config/                      conexión a la base de datos
│   ├── core/                        enrutador y controlador base del MVC
│   ├── controllers/                 lógica de cada pantalla y sus servicios en JSON
│   ├── models/                      consultas a la base de datos
│   └── views/layouts/               encabezado y pie de página comunes
├── base-de-datos/                   script SQL con las tablas y los datos de prueba
├── assets/                          estilos y JavaScript de las pantallas públicas
├── Pantallas publicas y generales/  inicio, registro, inicio de sesión, ayuda en crisis y demás
├── Modulo Estudiante/
├── Modulo Profesional/
├── Modulo Administrador/
└── compartido/                      pantallas de los tres roles: Mi perfil y Cambiar contraseña
```

Cada pantalla tiene su propia carpeta con su archivo `.php` y las subcarpetas `css/` y `js/`.

## Qué hizo cada uno

| Integrante | Parte | Qué hizo |
|---|---|---|
| Juan Diego Rojas | Pantallas públicas y generales | <ul><li>Front end de Inicio, Registro, Iniciar sesión, Recuperar contraseña, Privacidad y términos, Ayuda en crisis, Error 404 y Cerrar sesión.</li><li>Pasó esas pantallas a PHP.</li><li>Conectó con la base de datos el inicio de sesión, el registro, recuperar contraseña y cerrar sesión.</li></ul> |
| Gabriel Duarte | Módulo Estudiante | <ul><li>Front end del Módulo Estudiante: Panel principal, Check-in, Mis tendencias, Calendario académico, Recursos de autocuidado, Detalle del recurso, Mis citas, Solicitar o reprogramar cita y Mi perfil.</li><li>Primera versión en PHP del módulo.</li></ul> |
| Juan Carlos Vega Esquivel | Módulos Profesional y Administrador, base de datos y estructura MVC | <ul><li>Front end y back end de Mi jornada, Agenda de citas, Estudiantes en seguimiento, Detalle del estudiante, Resumen y estadísticas, Usuarios, Profesionales, Recursos de autocuidado y Cambiar contraseña.</li><li>Base de datos y estructura MVC.</li><li>Conexión del Módulo Estudiante y Mi perfil con la base de datos.</li><li>Correcciones finales.</li></ul> |
