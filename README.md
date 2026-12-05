# Stratum · Smart Mining — versión PHP + MySQL (MVC)

- **Sistema en línea:** https://stratum-mining.page.gd
- **Repositorio:** https://github.com/amnertolentinolaurencio085-boop/stratum-smart-mining
- **Integrantes:** AMNER TOLENTINO LAURENCIO, JORDY DUEÑAS VILLARREAL, LENIN JACK DOMINGUEZ CALDAS
- **Curso:** Backend Developer Web — Docente: Charlen Maximo Calero Huamán

Sistema de gestión minera de 20 módulos estructurado en cuatro capas:

```
Navegador (cliente)        HTML + CSS + JavaScript (menú, tema, visor 3D Three.js, códigos QR)
        │  petición HTTP ▼            ▲ respuesta HTML
Servidor web (Apache)      .htaccess → todo pasa por public/index.php (front controller)
        │                  ▼            ▲
Controlador lógico (PHP)   Router → Controlador del módulo → Modelo / Vista
        │  consultas SQL ▼            ▲ filas
Motor de base de datos     MySQL / MariaDB · base stratum_mining
```

## Estructura

```
stratum-mining/
├── public/                    ← única carpeta accesible desde el navegador
│   ├── index.php              ← front controller
│   ├── .htaccess              ← reescritura de URLs hacia index.php
│   └── assets/                ← css, js (ui.js, mine.js), vendor (Three.js, qrcode)
├── app/
│   ├── core/                  ← Router, Auth (sesión y roles), Database (PDO), Model, Controller, ModuloController, View, helpers
│   ├── models/                ← 20 modelos de módulo + UsuarioModel y AuditoriaModel
│   ├── controllers/           ← 20 controladores de módulo + Auth, Cuenta, Usuarios, Dashboard, Gemelo, Modulos, Reportes, Auditoria
│   └── views/
│       ├── layouts/           ← main (aplicación), auth (inicio de sesión), print (hojas A4), blank
│       ├── auth/ cuenta/ usuarios/ ← inicio de sesión, mi cuenta y gestión de usuarios
│       ├── modulos/_base/     ← plantillas comunes: index, form, ficha, listado
│       └── modulos/mNN-*/     ← 20 carpetas: cada módulo con sus vistas index, form, ficha y listado
├── config/                    ← config.php (conexión MySQL) y modulos.php (catálogo)
└── database/                  ← stratum.sql (esquema + datos de prueba) y migracion_usuarios.sql
```

### Separación estricta de responsabilidades (MVC)

```
VISTA (interfaz gráfica)        app/views/         Solo HTML y formato de presentación. No consulta la base de datos.
        ▲ datos listos  │ acción del usuario
CONTROLADOR (lógica de negocio) app/controllers/   Valida, aplica reglas, calcula indicadores, decide qué vista mostrar.
        ▲ filas         │ pedir / guardar
MODELO (acceso a datos)         app/models/        Solo SQL (PDO): leer, insertar, actualizar, eliminar y agregar. Sin reglas ni HTML.
```

### Cada módulo tiene su Modelo, Vista y Controlador

| Capa | Archivo (ejemplo: módulo 03) | Responsabilidad |
|---|---|---|
| Modelo | `app/models/M03VoladurasModel.php` | Tabla `m03_voladuras` y sus columnas; consultas y escritura (heredadas de `app/core/Model.php`) |
| Vista | `app/views/modulos/m03-voladuras/` | Listado, formulario, ficha imprimible y listado imprimible |
| Controlador | `app/controllers/M03VoladurasController.php` | Validación, reglas del módulo, indicadores, código sugerido (`VOL-006`), valores por defecto; registrar, editar, eliminar e imprimir |

Reglas de negocio (en los controladores): HSEQ exige acción correctiva si la severidad es alta o crítica; Despacho no admite origen igual al destino; Geotecnia pasa a «Atención» con alerta naranja o roja; Telemetría marca alerta si el valor supera el umbral; Relaves marca alerta con revancha menor a 2 m; Flota no admite velocidad en un equipo inactivo.

## Inicio de sesión y roles

Todas las páginas exigen iniciar sesión (`/login`). Sin sesión, el sistema redirige al formulario y, tras ingresar, vuelve a la página solicitada.

| Rol | Ver e imprimir | Registrar y editar | Eliminar | Configurar parámetros | Usuarios y auditoría |
|---|---|---|---|---|---|
| Administrador | Sí | Sí | Sí | Sí | Sí |
| Operador | Sí | Sí | — | — | — |
| Consulta | Sí | — | — | — | — |

- Los permisos se comprueban en el servidor (Router + `app/core/Auth.php`); además, la Vista oculta los botones que el rol no puede usar. Una acción sin permiso responde 403.
- Contraseñas guardadas con `password_hash` (bcrypt). Mínimo 8 caracteres con letras y números.
- 5 intentos fallidos bloquean la cuenta 5 minutos. La sesión se cierra tras 30 minutos de inactividad.
- Al iniciar sesión se regenera el identificador de sesión. Si un administrador desactiva una cuenta, esa sesión se cierra en la siguiente petición.
- Debe quedar siempre al menos un administrador activo, y nadie puede desactivarse ni quitarse el rol de administrador a sí mismo.
- La auditoría registra quién hizo cada cambio, además de los inicios y cierres de sesión, los intentos fallidos y los bloqueos.
- Cada usuario puede cambiar su contraseña en **Mi cuenta**; el administrador gestiona las cuentas en **Usuarios**.

### Cuentas de acceso

La base incluye una cuenta por cada rol (Administrador, Operador y Consulta). Los usuarios y contraseñas no se publican en este documento: el administrador del sistema los entrega por separado. Cambia cada contraseña desde **Mi cuenta** antes de usar el sistema con datos reales.

## Base de datos

25 tablas: una por módulo (`m01_topografia` … `m20_analytics`, con columnas tipadas: DECIMAL, DATE, TIME, VARCHAR, TEXT) y cinco compartidas: `estados`, `modulos`, `configuraciones`, `auditoria` y `usuarios`. Todas en InnoDB y utf8mb4, con claves foráneas hacia `estados` y `modulos`. Datos de prueba ficticios: 108 registros y 40 parámetros.

## Rutas

| Método | URL | Acción |
|---|---|---|
| GET / POST | `/login` · `/logout` (POST) | Iniciar y cerrar sesión |
| GET / POST | `/cuenta` · `/cuenta/password` | Mi cuenta y cambio de contraseña |
| GET / POST | `/usuarios` · `/usuarios/nuevo` · `/usuarios/editar/{id}` | Gestión de usuarios (solo administrador) |
| GET | `/` · `/gemelo` · `/modulos` · `/reportes` · `/auditoria` | Panel, gemelo 3D, catálogo, reportes, auditoría (solo administrador) |
| GET | `/modulos/{n}` | Registros, indicadores y configuración del módulo |
| GET / POST | `/modulos/{n}/nuevo` · `/modulos/{n}/guardar` | Registrar |
| GET / POST | `/modulos/{n}/editar/{id}` · `/modulos/{n}/actualizar/{id}` | Editar |
| POST | `/modulos/{n}/eliminar/{id}` | Eliminar (con confirmación y token CSRF) |
| GET | `/modulos/{n}/ficha/{id}` | Ficha imprimible A4 del registro (con QR y firmas) |
| GET | `/modulos/{n}/listado` | Listado imprimible A4 horizontal del módulo |

## Instalación (XAMPP)

1. Copiar la carpeta en `C:\xampp\htdocs\stratum-mining` (ya está ahí).
2. Iniciar **Apache** y **MySQL** desde el panel de XAMPP.
3. Importar la base (phpMyAdmin → Importar → `database/stratum.sql`) o por consola:
   `C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\stratum-mining\database\stratum.sql`
   El script crea la base `stratum_mining` y **reemplaza sus tablas** si ya existían.
4. Abrir http://localhost/stratum-mining/ e iniciar sesión con la cuenta entregada por el administrador.

**Si ya tenías la base instalada** y no quieres perder tus registros, no vuelvas a importar `stratum.sql`: importa solo `database/migracion_usuarios.sql`, que crea la tabla `usuarios` con las cuentas iniciales y añade la columna `usuario` a `auditoria`.

La conexión se configura en `config/config.php` (por defecto `root` sin contraseña, como en XAMPP).

## Seguridad

Inicio de sesión obligatorio con roles y bloqueo por intentos fallidos, contraseñas con bcrypt, consultas preparadas (PDO), nombres de columna solo desde la lista blanca del modelo, escape de salida HTML, token CSRF en todos los formularios POST, y `app/`, `config/` y `database/` fuera del alcance web.

## Alcance

Datos ficticios con fines de demostración. El visor 3D es geometría ilustrativa; no está conectado a maquinaria ni sensores reales. Los documentos impresos no constituyen certificaciones de ingeniería.
