# TechFix Lab — Sistema Web de Gestión para Taller de Hardware y PC

Aplicación web CRUD modular, responsiva, bilingüe (ES/EN) y con soporte de tema Claro/Oscuro persistente, desarrollada bajo el enfoque de **Ingeniería de Prompts + Arquitectura por Capas** para la administración de inventario de equipos de cómputo y su historial de servicios técnicos.

---

## Características Principales

* **CRUD Completo:** Gestión integral de la entidad fuerte `equipos` (formulario de 11 campos capturables) y de la entidad débil `servicios_mantenimiento`.
* **Búsqueda, Filtros y Paginación:** Búsqueda multicriterio y filtros combinables que conservan su estado al paginar y al cambiar de idioma.
* **Consulta SQL `INNER JOIN` en la Interfaz:** Vista dedicada (`servicios.php`) que combina `equipos` y `servicios_mantenimiento`, mostrando folios compuestos, KPIs de ingresos/promedio, filtros y paginación.
* **Interfaz Responsiva (Bootstrap 5.3):** Adaptada a escritorio, tableta y móvil, con iconografía (Bootstrap Icons), alertas Flash (éxito, error y advertencia) y modales de confirmación.
* **Tema Claro / Oscuro Persistente:** Implementado con `data-bs-theme` de Bootstrap 5.3 y persistido en `localStorage` sin parpadeo al navegar.
* **Internacionalización Completa (ES / EN):** Diccionarios desacoplados (`lang/es.php`, `lang/en.php`) persistidos en sesión y cookie, traduciendo menús, formularios, validaciones, notificaciones y valores `ENUM` sin alterar el código fuente ni la base de datos.

---

## Stack Tecnológico

* **Frontend:** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, JavaScript (ES6+).
* **Backend:** PHP 8+ orientado a objetos con PDO.
* **Base de Datos:** MySQL / MariaDB (InnoDB, `utf8mb4`).
* **Servidor Web:** Apache (XAMPP).

---

## Arquitectura del Proyecto

```text
techfix-lab/
├── config/                  # Credenciales fuera de public/ (.env + database.php + .htaccess)
├── docs/                    # Ingeniería de prompts (3 iteraciones) y Diagrama ER
│   ├── diagrama_er.png
│   └── ingenieria_prompts.md
├── lang/                    # Diccionarios bilingües (es.php, en.php)
├── sql/                     # Script completo DDL + 100 equipos + 60 servicios
│   └── techfix_lab.sql
├── src/
│   ├── Core/                # Database (PDO Singleton), Csrf, Flash, I18n, Validator, bootstrap
│   └── Models/              # EquipoModel y ServicioModel (sentencias preparadas + INNER JOIN)
├── templates/               # Vistas parciales (header, footer, modal global, paginación)
└── public/                  # Raíz pública servida por Apache
    ├── index.php            # Inventario de Equipos (CRUD + filtros + paginación)
    ├── equipo_form.php      # Formulario de 11 campos (Crear / Editar equipo)
    ├── servicios.php        # Historial de Servicios (Consulta INNER JOIN)
    ├── servicio_form.php    # Formulario de entidad débil (Crear / Editar servicio)
    ├── actions/             # Endpoints POST protegidos con CSRF (eliminación)
    └── assets/              # CSS personalizado y JavaScript cliente