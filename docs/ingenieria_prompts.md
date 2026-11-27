Iteracion 1
Crea una aplicacion web CRUD en PHP, MySQL, HTML, CSS, JavaScript y Bootstrap 5 para gestionar un taller de reparacion de computadoras llamado TechFix Lab. Debe permitir crear, leer, actualizar y eliminar equipos y servicios de mantenimiento, con buscador y filtros.

Iteracio 2
Actua como arquitecto de software. Disena TechFix Lab en PHP 8+, PDO, MySQL y Bootstrap 5 usando separacion de capas (config/, src/, templates/, public/).
Implementa una entidad fuerte `equipos` (con 11 campos de captura) y una entidad debil `servicios_mantenimiento` con relacion identificadora usando llave primaria compuesta (equipo_id, num_servicio) y ON DELETE CASCADE.
Aplica seguridad contra SQL Injection (PDO con sentencias preparadas), XSS (htmlspecialchars) y CSRF (tokens en sesion). Agrega paginacion, busqueda, filtros y una consulta JOIN visible en la web.

Iteracion 3
[1. ROL]
Actua como un Arquitecto de Software Senior y Desarrollador Full-Stack experto en PHP 8+, MySQL/MariaDB, seguridad web (OWASP) y diseno de interfaces responsivas con Bootstrap 5.

[2. CONTEXTO Y PROBLEMATICA]
Un taller independiente de mantenimiento y diagnostico de hardware de computadoras ("TechFix Lab") registra sus ordenes de ingreso y servicios tecnicos en hojas sueltas, provocando perdida de historiales, errores al ubicar equipos por numero de serie y falta de trazabilidad sobre insumos y costos por equipo.

[3. OBJETIVO DE LA APLICACION]
Desarrollar "TechFix Lab", una aplicacion web CRUD modular, segura, responsiva, bilingue (ES/EN) y con tema claro/oscuro persistente, que administre el inventario de equipos y su historial de servicios tecnicos mediante una base de datos relacional normalizada.

[4. TECNOLOGIAS OBLIGATORIAS]
- Frontend: HTML5 semantico, CSS3, Bootstrap 5.3, Bootstrap Icons, JavaScript vanilla (ES6+).
- Backend: PHP 8+ orientado a objetos con PDO.
- Base de Datos: MySQL / MariaDB.
- Servidor Web: Apache (XAMPP en Windows conectado a MySQL local en puerto 3306).

[5. REQUERIMIENTOS FUNCIONALES]
- CRUD completo (Crear, Consultar, Actualizar, Eliminar con modal de confirmacion) para la entidad fuerte `equipos` y gestion completa para la entidad debil `servicios_mantenimiento`.
- Formulario de captura para `equipos` con 11 campos (sin contar la llave primaria autogenerada).
- Busqueda multicriterio en tiempo real o por formulario (numero de serie, cliente, modelo).
- Filtros combinables (tipo de equipo, marca, estado actual) que conserven su estado al paginar.
- Paginacion de resultados en tablas.
- Validacion de datos en cliente (HTML5 + JS) y en servidor (PHP).
- Sistema de mensajes Flash clasificados en: exito, error y advertencia.
- Vista dedicada en la interfaz web que muestre los resultados de una consulta SQL con INNER JOIN entre `equipos` y `servicios_mantenimiento`, con busqueda, filtros y paginacion.

[6. ESTRUCTURA DE LA BASE DE DATOS]
- Entidad Fuerte `equipos`: PK `equipo_id` (INT UNSIGNED AUTO_INCREMENT), `numero_serie` (UNIQUE), `cliente_nombre`, `cliente_telefono`, `tipo_equipo` (ENUM), `marca`, `modelo`, `procesador`, `ram_gb`, `almacenamiento`, `estado_actual` (ENUM), `fecha_ingreso` (DATE). Minimo 100 registros ficticios realistas.
- Entidad Debil `servicios_mantenimiento`: Relacion identificadora 1:N con `equipos`. Llave primaria compuesta `PRIMARY KEY (equipo_id, num_servicio)`. Llave foranea `equipo_id` referenciando `equipos(equipo_id)` con `ON DELETE CASCADE ON UPDATE CASCADE`. Atributos: `fecha_servicio`, `tipo_servicio` (ENUM), `tecnico_asignado`, `insumos_utilizados`, `costo` (DECIMAL 10,2), `observaciones`. Minimo 60 registros ficticios coherentes.

[7. REQUERIMIENTOS DE DISENO E INTERFAZ]
- Identidad visual tecnica y moderna para "TechFix Lab", 100% responsiva (desktop, tablet, movil).
- Barra de navegacion fija con accesos a Equipos, Historial de Servicios (JOIN), selector de Tema y selector de Idioma.
- Iconografia clara por operacion (Bootstrap Icons) y ventanas modales de confirmacion antes de eliminar.
- Selector de tema Claro / Oscuro usando `data-bs-theme` de Bootstrap 5.3, aplicado a toda la interfaz y persistido en `localStorage` sin parpadeo al navegar.
- Selector de idioma Espanol / Ingles que traduzca el 100% de menus, encabezados, botones, formularios, etiquetas, modales y mensajes Flash usando diccionarios (`lang/es.php`, `lang/en.php`) persistidos en sesion y cookie, sin modificar codigo fuente.

[8. RESTRICCIONES TECNICAS Y DE SEGURIDAD]
- Mantener credenciales de BD fuera del directorio publico (`config/.env` y `config/database.php`) y proteger directorios privados con `.htaccess` (`Require all denied`).
- Prevenir SQL Injection utilizando exclusivamente PDO con sentencias preparadas y `ATTR_EMULATE_PREPARES => false`.
- Prevenir XSS escapando toda salida dinamica en HTML mediante helper `e()` con `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- Prevenir CSRF generando un token criptografico por sesion (`random_bytes(32)`) y validandolo con `hash_equals()` en toda peticion POST de creacion, edicion o eliminacion.
- Codigo modular, legible, sin mezclar logica SQL dentro de plantillas HTML.

[9. FORMATO DE ENTREGA DEL CODIGO]
Entregar el proyecto dividido en fases organizadas por ruta exacta de archivo (`sql/`, `config/`, `src/Core/`, `src/Models/`, `lang/`, `templates/`, `public/`), explicando la responsabilidad de cada modulo para facilitar su mantenimiento y sustentacion.

[10. CRITERIOS DE ACEPTACION]
1. La BD se importa sin errores y contiene >= 100 equipos y >= 50 servicios con integridad referencial comprobable.
2. Todas las operaciones CRUD funcionan y validan entradas invalidas tanto con JS activo como con JS desactivado.
3. Intentos de inyeccion SQL, etiquetas `<script>` (XSS) y peticiones POST sin token CSRF valido son bloqueados correctamente.
4. Al cambiar idioma o tema y navegar entre paginas/filtros, ambas preferencias se conservan intactas.
5. La vista JOIN muestra registros combinados de ambas tablas directamente en la aplicacion web.