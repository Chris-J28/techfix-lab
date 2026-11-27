-- ============================================================================
-- PROYECTO: TechFix Lab - Sistema de Gestion de Taller de Hardware y PC
-- ARCHIVO:  sql/techfix_lab.sql
-- MOTOR:    MySQL 8.0+ / MariaDB 10.4+
-- CONTENIDO: Esquema DDL + 100 registros (equipos) + 60 registros (servicios)
-- ============================================================================

DROP DATABASE IF EXISTS techfix_lab;
CREATE DATABASE techfix_lab
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE techfix_lab;

-- ----------------------------------------------------------------------------
-- 1. ENTIDAD FUERTE: equipos (11 atributos capturables + PK autogenerada)
-- ----------------------------------------------------------------------------
CREATE TABLE equipos (
    equipo_id        INT UNSIGNED AUTO_INCREMENT,
    numero_serie     VARCHAR(60) NOT NULL,
    cliente_nombre   VARCHAR(100) NOT NULL,
    cliente_telefono VARCHAR(20) NOT NULL,
    tipo_equipo      ENUM('Laptop', 'Escritorio', 'Workstation', 'All-in-One', 'Mini PC') NOT NULL,
    marca            VARCHAR(50) NOT NULL,
    modelo           VARCHAR(80) NOT NULL,
    procesador       VARCHAR(80) NOT NULL,
    ram_gb           SMALLINT UNSIGNED NOT NULL,
    almacenamiento   VARCHAR(80) NOT NULL,
    estado_actual    ENUM('Recibido', 'En Diagnostico', 'En Reparacion', 'Listo', 'Entregado') NOT NULL DEFAULT 'Recibido',
    fecha_ingreso    DATE NOT NULL,
    created_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_equipos PRIMARY KEY (equipo_id),
    CONSTRAINT uq_equipos_serie UNIQUE (numero_serie),
    CONSTRAINT chk_equipos_ram CHECK (ram_gb > 0 AND ram_gb <= 1024)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indices para acelerar busquedas y filtros combinados en la aplicacion web
CREATE INDEX idx_equipos_cliente ON equipos (cliente_nombre);
CREATE INDEX idx_equipos_filtros ON equipos (tipo_equipo, marca, estado_actual);
CREATE INDEX idx_equipos_fecha   ON equipos (fecha_ingreso);

-- ----------------------------------------------------------------------------
-- 2. ENTIDAD DEBIL: servicios_mantenimiento (Relacion identificadora 1:N)
--    Llave primaria compuesta: (equipo_id, num_servicio)
-- ----------------------------------------------------------------------------
CREATE TABLE servicios_mantenimiento (
    equipo_id          INT UNSIGNED NOT NULL,
    num_servicio       SMALLINT UNSIGNED NOT NULL,
    fecha_servicio     DATE NOT NULL,
    tipo_servicio      ENUM(
                           'Mantenimiento Preventivo',
                           'Cambio de Pasta Termica',
                           'Limpieza Interna',
                           'Actualizacion Hardware',
                           'Reparacion de Bisagras',
                           'Diagnostico'
                       ) NOT NULL,
    tecnico_asignado   VARCHAR(80) NOT NULL,
    insumos_utilizados VARCHAR(150) NOT NULL,
    costo              DECIMAL(10, 2) UNSIGNED NOT NULL,
    observaciones      TEXT NULL,

    CONSTRAINT pk_servicios PRIMARY KEY (equipo_id, num_servicio),
    CONSTRAINT fk_servicios_equipos FOREIGN KEY (equipo_id)
        REFERENCES equipos (equipo_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT chk_servicios_num   CHECK (num_servicio >= 1),
    CONSTRAINT chk_servicios_costo CHECK (costo >= 0.00)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_servicios_tipo  ON servicios_mantenimiento (tipo_servicio);
CREATE INDEX idx_servicios_fecha ON servicios_mantenimiento (fecha_servicio);

-- ============================================================================
-- 3. CARGA INICIAL: 100 REGISTROS EN ENTIDAD FUERTE (equipos)
-- ============================================================================

-- Bloque 1: Registros 1 al 25
INSERT INTO equipos (numero_serie, cliente_nombre, cliente_telefono, tipo_equipo, marca, modelo, procesador, ram_gb, almacenamiento, estado_actual, fecha_ingreso) VALUES
('TF-ASU-26-001', 'Alejandro Mendoza Rios', '33-1420-8811', 'Laptop', 'ASUS', 'TUF Gaming F15 FX507', 'Intel Core i5-12500H', 16, '512 GB NVMe SSD', 'Entregado', '2026-01-06'),
('TF-LEN-26-002', 'Mariana Navarro Cruz', '33-2891-4402', 'Laptop', 'Lenovo', 'ThinkPad X13 Gen 2', 'AMD Ryzen 5 Pro 5650U', 16, '512 GB NVMe SSD', 'Entregado', '2026-01-09'),
('TF-DEL-26-003', 'Carlos Eduardo Ortega', '33-3105-7723', 'Escritorio', 'Dell', 'OptiPlex 7090 Tower', 'Intel Core i7-11700', 32, '1 TB NVMe SSD', 'Listo', '2026-01-12'),
('TF-HPP-26-004', 'Valeria Jimenez Soto', '33-1944-6504', 'Laptop', 'HP', 'Pavilion 15-eg2000', 'Intel Core i5-1235U', 8, '512 GB SSD', 'Entregado', '2026-01-15'),
('TF-MSI-26-005', 'Diego Armando Salazar', '33-3672-9105', 'Laptop', 'MSI', 'Katana GF66 12UC', 'Intel Core i7-12700H', 16, '1 TB NVMe SSD', 'En Reparacion', '2026-01-19'),
('TF-ACR-26-006', 'Sofia Morales Delgado', '33-1509-2316', 'Laptop', 'Acer', 'Nitro 5 AN515-58', 'Intel Core i5-12500H', 16, '512 GB NVMe SSD', 'Entregado', '2026-01-22'),
('TF-ARM-26-007', 'Luis Fernando Castillo', '33-2740-1187', 'Escritorio', 'Armada', 'Custom Gaming ATX', 'AMD Ryzen 7 5800X', 32, '1 TB NVMe + 2 TB HDD', 'Listo', '2026-01-26'),
('TF-APL-26-008', 'Andrea Paredes Leon', '33-3812-5548', 'Laptop', 'Apple', 'MacBook Air M2', 'Apple M2 8-Core', 8, '256 GB SSD', 'Entregado', '2026-01-30'),
('TF-DEL-26-009', 'Jorge Alberto Ramirez', '33-1290-6639', 'Workstation', 'Dell', 'Precision 3660', 'Intel Core i9-12900K', 64, '2 TB NVMe SSD', 'Entregado', '2026-02-03'),
('TF-HPP-26-010', 'Fernanda Vargas Pena', '33-2418-7790', 'All-in-One', 'HP', 'Pavilion 24-ca1000', 'AMD Ryzen 5 5625U', 16, '512 GB NVMe SSD', 'Listo', '2026-02-06'),
('TF-LEN-26-011', 'Roberto Carlos Herrera', '33-3321-8841', 'Laptop', 'Lenovo', 'Legion 5 Pro 16ACH6H', 'AMD Ryzen 7 5800H', 32, '1 TB NVMe SSD', 'Entregado', '2026-02-10'),
('TF-ASU-26-012', 'Camila Gutierrez Vega', '33-1765-4312', 'Laptop', 'ASUS', 'ROG Strix G15 G513', 'AMD Ryzen 7 6800H', 16, '1 TB NVMe SSD', 'En Reparacion', '2026-02-14'),
('TF-ARM-26-013', 'Hector Manuel Torres', '33-2954-1293', 'Workstation', 'Armada', 'Render Pro Dual GPU', 'AMD Ryzen 9 7950X', 64, '2 TB NVMe Gen4', 'Entregado', '2026-02-18'),
('TF-ACR-26-014', 'Paola Estefania Luna', '33-3489-5504', 'Laptop', 'Acer', 'Aspire 5 A515-57', 'Intel Core i5-1235U', 12, '512 GB NVMe SSD', 'Listo', '2026-02-23'),
('TF-DEL-26-015', 'Ricardo Ivan Flores', '33-1623-7415', 'Mini PC', 'Dell', 'OptiPlex 7000 Micro', 'Intel Core i5-12500T', 16, '512 GB NVMe SSD', 'Entregado', '2026-02-27'),
('TF-HPP-26-016', 'Gabriela Chavez Nunez', '33-2811-9026', 'Laptop', 'HP', 'Victus 16-d0500', 'Intel Core i5-11400H', 16, '512 GB NVMe SSD', 'En Reparacion', '2026-03-03'),
('TF-LEN-26-017', 'Oscar Daniel Aguilar', '33-3902-1137', 'Escritorio', 'Lenovo', 'ThinkCentre M70t', 'Intel Core i5-12400', 16, '512 GB NVMe SSD', 'Entregado', '2026-03-07'),
('TF-MSI-26-018', 'Natalia Reyes Campos', '33-1455-6248', 'Laptop', 'MSI', 'Stealth 15M B12UE', 'Intel Core i7-1280P', 16, '1 TB NVMe SSD', 'Listo', '2026-03-11'),
('TF-ASU-26-019', 'Miguel Angel Serrano', '33-2567-8359', 'Laptop', 'ASUS', 'VivoBook 15 X1502', 'Intel Core i5-1240P', 16, '512 GB NVMe SSD', 'Entregado', '2026-03-16'),
('TF-ARM-26-020', 'Daniela Patricia Ortiz', '33-3678-9460', 'Escritorio', 'Armada', 'WorkOffice Ryzen 5', 'AMD Ryzen 5 5600G', 16, '500 GB NVMe SSD', 'Entregado', '2026-03-20'),
('TF-DEL-26-021', 'Eduardo Jose Medina', '33-1789-2571', 'Laptop', 'Dell', 'Latitude 5430', 'Intel Core i5-1245U', 16, '512 GB NVMe SSD', 'Listo', '2026-05-04'),
('TF-HPP-26-022', 'Ximena Alejandra Silva', '33-2890-3682', 'Laptop', 'HP', 'ProBook 450 G9', 'Intel Core i7-1255U', 16, '512 GB NVMe SSD', 'Entregado', '2026-05-07'),
('TF-APL-26-023', 'Adrian Mauricio Castro', '33-3912-4793', 'Mini PC', 'Apple', 'Mac Mini M2', 'Apple M2 8-Core', 16, '512 GB SSD', 'Entregado', '2026-05-11'),
('TF-LEN-26-024', 'Lucia Fernanda Ibarra', '33-1523-5804', 'All-in-One', 'Lenovo', 'IdeaCentre AIO 3 24', 'AMD Ryzen 5 5500U', 8, '512 GB SSD', 'En Diagnostico', '2026-05-15'),
('TF-ACR-26-025', 'Sergio Arturo Dominguez', '33-2634-6915', 'Laptop', 'Acer', 'Predator Helios 300', 'Intel Core i7-12700H', 32, '1 TB NVMe SSD', 'Listo', '2026-05-19');

-- Bloque 2: Registros 26 al 50
INSERT INTO equipos (numero_serie, cliente_nombre, cliente_telefono, tipo_equipo, marca, modelo, procesador, ram_gb, almacenamiento, estado_actual, fecha_ingreso) VALUES
('TF-ASU-26-026', 'Karla Veronica Fuentes', '33-3745-7026', 'Laptop', 'ASUS', 'ZenBook 14 OLED UX3402', 'Intel Core i7-1260P', 16, '512 GB NVMe SSD', 'Entregado', '2026-05-23'),
('TF-ARM-26-027', 'Francisco Javier Mejia', '33-1856-8137', 'Escritorio', 'Armada', 'Gamer Mid-Tower RTX', 'Intel Core i5-13400F', 32, '1 TB NVMe SSD', 'En Reparacion', '2026-05-27'),
('TF-DEL-26-028', 'Claudia Isabel Romero', '33-2967-9248', 'Laptop', 'Dell', 'Inspiron 15 3520', 'Intel Core i5-1235U', 8, '512 GB NVMe SSD', 'Listo', '2026-06-01'),
('TF-HPP-26-029', 'Raul Ernesto Guerrero', '33-3078-1359', 'Workstation', 'HP', 'Z2 Tower G9', 'Intel Core i7-12700', 32, '1 TB NVMe SSD', 'Entregado', '2026-06-05'),
('TF-MSI-26-030', 'Brenda Guadalupe Cortes', '33-1189-2460', 'Laptop', 'MSI', 'Modern 14 C12M', 'Intel Core i5-1235U', 16, '512 GB NVMe SSD', 'Entregado', '2026-06-09'),
('TF-LEN-26-031', 'Victor Hugo Estrada', '33-2290-3571', 'Laptop', 'Lenovo', 'IdeaPad Gaming 3 15ACH6', 'AMD Ryzen 5 5600H', 16, '512 GB NVMe SSD', 'Listo', '2026-06-13'),
('TF-ASU-26-032', 'Monica Beatriz Lozano', '33-3312-4682', 'Mini PC', 'ASUS', 'ExpertCenter PN52', 'AMD Ryzen 7 5800H', 16, '512 GB NVMe SSD', 'Entregado', '2026-06-17'),
('TF-ACR-26-033', 'Alberto Enrique Padilla', '33-1423-5793', 'All-in-One', 'Acer', 'Aspire C24-1700', 'Intel Core i5-1235U', 8, '512 GB SSD', 'En Reparacion', '2026-06-21'),
('TF-ARM-26-034', 'Patricia Elena Rosales', '33-2534-6804', 'Escritorio', 'Armada', 'Estudio Diseno CAD', 'Intel Core i7-13700K', 64, '2 TB NVMe Gen4', 'Listo', '2026-06-25'),
('TF-DEL-26-035', 'Gustavo Adolfo Miranda', '33-3645-7915', 'Laptop', 'Dell', 'G15 5520 Gaming', 'Intel Core i7-12700H', 16, '512 GB NVMe SSD', 'Entregado', '2026-06-29'),
('TF-HPP-26-036', 'Regina Sofia Montes', '33-1756-8026', 'Laptop', 'HP', 'Envy x360 15-ey0000', 'AMD Ryzen 7 5825U', 16, '512 GB NVMe SSD', 'Recibido', '2026-07-02'),
('TF-LEN-26-037', 'Arturo Alejandro Nava', '33-2867-9137', 'Laptop', 'Lenovo', 'ThinkPad T14 Gen 3', 'Intel Core i5-1240P', 16, '512 GB NVMe SSD', 'En Diagnostico', '2026-07-05'),
('TF-APL-26-038', 'Diana Laura Cervantes', '33-3978-1248', 'Laptop', 'Apple', 'MacBook Pro 14 M2 Pro', 'Apple M2 Pro 10-Core', 16, '512 GB SSD', 'En Reparacion', '2026-07-08'),
('TF-ASU-26-039', 'Cesar Augusto Carrillo', '33-1089-2359', 'Escritorio', 'ASUS', 'ROG Strix G15CF', 'Intel Core i7-12700F', 32, '1 TB NVMe SSD', 'Listo', '2026-07-11'),
('TF-ARM-26-040', 'Veronica Marisol Duran', '33-2190-3460', 'Escritorio', 'Armada', 'PC Contabilidad Basica', 'Intel Core i3-12100', 8, '480 GB SATA SSD', 'Entregado', '2026-07-14'),
('TF-MSI-26-041', 'Emilio Rafael Ochoa', '33-3212-4571', 'Laptop', 'MSI', 'GF63 Thin 11UC', 'Intel Core i5-11400H', 16, '512 GB NVMe SSD', 'En Diagnostico', '2026-07-17'),
('TF-DEL-26-042', 'Ariadna Jocelyn Esquivel', '33-1323-5682', 'Laptop', 'Dell', 'XPS 13 9315', 'Intel Core i7-1250U', 16, '512 GB NVMe SSD', 'Listo', '2026-07-20'),
('TF-HPP-26-043', 'Manuel Alejandro Cabrera', '33-2434-6793', 'Mini PC', 'HP', 'Pro Mini 400 G9', 'Intel Core i5-12500T', 16, '256 GB NVMe SSD', 'Entregado', '2026-07-23'),
('TF-ACR-26-044', 'Alejandra Nicole Bautista', '33-3545-7804', 'Laptop', 'Acer', 'Swift 3 SF314-512', 'Intel Core i5-1240P', 16, '512 GB NVMe SSD', 'Recibido', '2026-07-26'),
('TF-LEN-26-045', 'Rogelio Salvador Juarez', '33-1656-8915', 'Workstation', 'Lenovo', 'ThinkStation P360', 'Intel Core i9-12900', 64, '2 TB NVMe SSD', 'En Reparacion', '2026-07-29'),
('TF-ASU-26-046', 'Paulina Montserrat Reyes', '33-2767-9026', 'Laptop', 'ASUS', 'TUF Gaming A15 FA507', 'AMD Ryzen 7 6800H', 16, '1 TB NVMe SSD', 'Listo', '2026-08-01'),
('TF-ARM-26-047', 'Ruben Dario Contreras', '33-3878-1137', 'Escritorio', 'Armada', 'Streaming Dual Monitor', 'AMD Ryzen 7 7700X', 32, '2 TB NVMe SSD', 'Entregado', '2026-08-04'),
('TF-DEL-26-048', 'Estefania Carolina Solis', '33-1989-2248', 'All-in-One', 'Dell', 'Inspiron 24 5410', 'Intel Core i5-1235U', 16, '512 GB NVMe SSD', 'En Diagnostico', '2026-08-07'),
('TF-HPP-26-049', 'Ivan Gerardo Villanueva', '33-2090-3359', 'Laptop', 'HP', 'OMEN 16-b1000', 'Intel Core i7-12700H', 16, '1 TB NVMe SSD', 'En Reparacion', '2026-08-10'),
('TF-LEN-26-050', 'Silvia Patricia Morales', '33-3112-4460', 'Laptop', 'Lenovo', 'Yoga 7 14IAL7', 'Intel Core i5-1240P', 16, '512 GB NVMe SSD', 'Listo', '2026-08-13');

-- Bloque 3: Registros 51 al 75
INSERT INTO equipos (numero_serie, cliente_nombre, cliente_telefono, tipo_equipo, marca, modelo, procesador, ram_gb, almacenamiento, estado_actual, fecha_ingreso) VALUES
('TF-ACR-26-051', 'Mauricio Andres Santana', '33-1223-5571', 'Laptop', 'Acer', 'TravelMate P2 TMP215', 'Intel Core i5-1135G7', 8, '256 GB NVMe SSD', 'Entregado', '2026-08-16'),
('TF-APL-26-052', 'Fabiola Guadalupe Trejo', '33-2334-6682', 'All-in-One', 'Apple', 'iMac 24 M1', 'Apple M1 8-Core', 16, '512 GB SSD', 'Listo', '2026-08-19'),
('TF-MSI-26-053', 'Jonathan David Pacheco', '33-3445-7793', 'Escritorio', 'MSI', 'MAG Codex 5 12TC', 'Intel Core i5-12400F', 16, '1 TB NVMe SSD', 'En Reparacion', '2026-08-22'),
('TF-ASU-26-054', 'Melissa Fernanda Acosta', '33-1556-8804', 'Laptop', 'ASUS', 'ROG Zephyrus G14 GA402', 'AMD Ryzen 9 6900HS', 16, '1 TB NVMe SSD', 'Entregado', '2026-08-25'),
('TF-ARM-26-055', 'Gerardo Antonio Lara', '33-2667-9915', 'Mini PC', 'Armada', 'Mini ITX Ryzen Lab', 'AMD Ryzen 5 5600G', 16, '512 GB NVMe SSD', 'Recibido', '2026-08-28'),
('TF-DEL-26-056', 'Norma Angelica Ponce', '33-3778-1026', 'Laptop', 'Dell', 'Vostro 3520', 'Intel Core i3-1215U', 8, '256 GB NVMe SSD', 'En Diagnostico', '2026-08-31'),
('TF-HPP-26-057', 'Cristian Omar Velasco', '33-1889-2137', 'Laptop', 'HP', 'EliteBook 840 G9', 'Intel Core i7-1265U', 16, '512 GB NVMe SSD', 'Listo', '2026-09-03'),
('TF-LEN-26-058', 'Lorena Jazmin Gallegos', '33-2990-3248', 'Laptop', 'Lenovo', 'IdeaPad 3 15ALC6', 'AMD Ryzen 5 5500U', 12, '512 GB SSD', 'Entregado', '2026-09-06'),
('TF-ACR-26-059', 'Omar Eduardo Huerta', '33-3012-4359', 'Escritorio', 'Acer', 'Veriton X4680G', 'Intel Core i5-11400', 16, '512 GB NVMe SSD', 'Recibido', '2026-09-09'),
('TF-ASU-26-060', 'Yadira Elizabeth Ramos', '33-1123-5460', 'All-in-One', 'ASUS', 'Zen AiO 24 M5401', 'AMD Ryzen 5 5500U', 16, '512 GB NVMe SSD', 'En Reparacion', '2026-09-12'),
('TF-ARM-26-061', 'Erick Sebastian Lozano', '33-2234-6571', 'Workstation', 'Armada', 'DevOps Docker Node', 'AMD Ryzen 9 7900X', 64, '2 TB NVMe + 4 TB HDD', 'Listo', '2026-09-15'),
('TF-MSI-26-062', 'Vanessa Alejandra Tapia', '33-3345-7682', 'Laptop', 'MSI', 'Pulse GL66 12UEK', 'Intel Core i7-12700H', 32, '1 TB NVMe SSD', 'Entregado', '2026-09-18'),
('TF-DEL-26-063', 'Saul Armando Barragan', '33-1456-8793', 'Laptop', 'Dell', 'Latitude 7430', 'Intel Core i7-1265U', 16, '512 GB NVMe SSD', 'En Diagnostico', '2026-09-21'),
('TF-HPP-26-064', 'Miriam Consuelo Zamora', '33-2567-9804', 'Escritorio', 'HP', 'ProDesk 400 G9 SFF', 'Intel Core i5-12500', 16, '512 GB NVMe SSD', 'Recibido', '2026-09-24'),
('TF-LEN-26-065', 'Armando Jose Macias', '33-3678-1915', 'Mini PC', 'Lenovo', 'ThinkCentre M75q Gen 2', 'AMD Ryzen 5 Pro 5650GE', 16, '512 GB NVMe SSD', 'Listo', '2026-09-27'),
('TF-APL-26-066', 'Tania Cristina Beltran', '33-1789-2026', 'Laptop', 'Apple', 'MacBook Air M1', 'Apple M1 8-Core', 8, '256 GB SSD', 'Entregado', '2026-09-30'),
('TF-ASU-26-067', 'Marco Antonio Cardenas', '33-2890-3137', 'Laptop', 'ASUS', 'ExpertBook B1 B1500', 'Intel Core i5-1135G7', 16, '512 GB NVMe SSD', 'En Reparacion', '2026-10-02'),
('TF-ACR-26-068', 'Liliana Margarita Arellano', '33-3912-4248', 'Laptop', 'Acer', 'Nitro V 15 ANV15-51', 'Intel Core i5-13420H', 16, '512 GB NVMe SSD', 'Recibido', '2026-10-04'),
('TF-ARM-26-069', 'Angel Gabriel Valadez', '33-1023-5359', 'Escritorio', 'Armada', 'Gaming White Edition', 'Intel Core i5-14600KF', 32, '2 TB NVMe Gen4', 'Listo', '2026-10-06'),
('TF-DEL-26-070', 'Adriana Lucia Becerra', '33-2134-6460', 'Workstation', 'Dell', 'Precision 5570', 'Intel Core i7-12800H', 32, '1 TB NVMe SSD', 'En Diagnostico', '2026-10-08'),
('TF-HPP-26-071', 'Julio Cesar Figueroa', '33-3245-7571', 'Laptop', 'HP', 'Pavilion Aero 13-be1000', 'AMD Ryzen 5 5625U', 16, '512 GB NVMe SSD', 'Entregado', '2026-10-10'),
('TF-LEN-26-072', 'Giselle Mariana Corona', '33-1356-8682', 'Laptop', 'Lenovo', 'ThinkBook 15 G4 IAP', 'Intel Core i5-1235U', 16, '512 GB NVMe SSD', 'En Reparacion', '2026-10-12'),
('TF-MSI-26-073', 'Leonardo Fabian Robles', '33-2467-9793', 'Laptop', 'MSI', 'Cyborg 15 A12VF', 'Intel Core i7-12650H', 16, '1 TB NVMe SSD', 'Recibido', '2026-10-14'),
('TF-ASU-26-074', 'Evelyn Guadalupe Alcala', '33-3578-1804', 'Laptop', 'ASUS', 'VivoBook Pro 15 OLED', 'AMD Ryzen 7 5800H', 16, '512 GB NVMe SSD', 'Listo', '2026-10-16'),
('TF-ARM-26-075', 'Enrique Rafael Cisneros', '33-1689-2915', 'Escritorio', 'Armada', 'PC Punto de Venta', 'Intel Pentium Gold G7400', 8, '256 GB SATA SSD', 'Entregado', '2026-10-18');

-- Bloque 4: Registros 76 al 100
INSERT INTO equipos (numero_serie, cliente_nombre, cliente_telefono, tipo_equipo, marca, modelo, procesador, ram_gb, almacenamiento, estado_actual, fecha_ingreso) VALUES
('TF-DEL-26-076', 'Brenda Lizeth Escobedo', '33-2790-3026', 'Laptop', 'Dell', 'Inspiron 14 5420', 'Intel Core i5-1240P', 16, '512 GB NVMe SSD', 'En Diagnostico', '2026-10-20'),
('TF-HPP-26-077', 'Pedro Pablo Maldonado', '33-3812-4137', 'All-in-One', 'HP', 'All-in-One 22-dd2000', 'Intel Core i3-1215U', 8, '256 GB NVMe SSD', 'Recibido', '2026-10-22'),
('TF-ACR-26-078', 'Cynthia Paola Montoya', '33-1923-5248', 'Laptop', 'Acer', 'Aspire 3 A315-24P', 'AMD Ryzen 5 7520U', 8, '512 GB NVMe SSD', 'En Reparacion', '2026-10-24'),
('TF-LEN-26-079', 'Salvador Martin Orozco', '33-2034-6359', 'Laptop', 'Lenovo', 'LOQ 15IRH8', 'Intel Core i5-13420H', 16, '512 GB NVMe SSD', 'Listo', '2026-10-26'),
('TF-APL-26-080', 'Renata Valentina Quintero', '33-3145-7460', 'Laptop', 'Apple', 'MacBook Pro 16 M3 Pro', 'Apple M3 Pro 12-Core', 18, '512 GB SSD', 'Entregado', '2026-10-28'),
('TF-ASU-26-081', 'Esteban Alonso Rangel', '33-1256-8571', 'Mini PC', 'ASUS', 'ROG NUC 970', 'Intel Core Ultra 9 185H', 32, '1 TB NVMe SSD', 'En Diagnostico', '2026-10-30'),
('TF-ARM-26-082', 'Marisol Teresa Sandoval', '33-2367-9682', 'Escritorio', 'Armada', 'Edicion Video 4K', 'AMD Ryzen 9 7900', 64, '2 TB NVMe SSD', 'En Reparacion', '2026-11-01'),
('TF-DEL-26-083', 'Guillermo Javier Trujillo', '33-3478-1793', 'Laptop', 'Dell', 'Latitude 3540', 'Intel Core i5-1335U', 16, '512 GB NVMe SSD', 'Recibido', '2026-11-02'),
('TF-HPP-26-084', 'Itzel Fernanda Uribe', '33-1589-2804', 'Laptop', 'HP', 'Victus 15-fa1000', 'Intel Core i5-13420H', 16, '512 GB NVMe SSD', 'Listo', '2026-11-04'),
('TF-MSI-26-085', 'Rodrigo Emiliano Valdivia', '33-2690-3915', 'Workstation', 'MSI', 'CreatorPro Z16', 'Intel Core i9-12900H', 64, '2 TB NVMe SSD', 'En Reparacion', '2026-11-05'),
('TF-LEN-26-086', 'Carolina Sofia Zaragoza', '33-3712-4026', 'Laptop', 'Lenovo', 'ThinkPad E14 Gen 5', 'AMD Ryzen 5 7530U', 16, '512 GB NVMe SSD', 'Recibido', '2026-11-07'),
('TF-ACR-26-087', 'Josue Manuel Acevedo', '33-1823-5137', 'Laptop', 'Acer', 'Predator Triton 300 SE', 'Intel Core i7-12700H', 16, '1 TB NVMe SSD', 'En Diagnostico', '2026-11-08'),
('TF-ASU-26-088', 'Denisse Araceli Briones', '33-2934-6248', 'Laptop', 'ASUS', 'TUF Gaming F17 FX707', 'Intel Core i7-12700H', 16, '1 TB NVMe SSD', 'Listo', '2026-11-10'),
('TF-ARM-26-089', 'Felipe de Jesus Cornejo', '33-3045-7359', 'Escritorio', 'Armada', 'PC Arquitectura Lumion', 'Intel Core i9-14900K', 64, '4 TB NVMe Gen4', 'En Reparacion', '2026-11-11'),
('TF-DEL-26-090', 'Perla Esmeralda Davila', '33-1156-8460', 'Mini PC', 'Dell', 'OptiPlex 3000 Micro', 'Intel Core i5-12500T', 8, '256 GB NVMe SSD', 'Recibido', '2026-11-12'),
('TF-HPP-26-091', 'Brayan Alexis Espinoza', '33-2267-9571', 'Laptop', 'HP', 'Pavilion Plus 14-eh0000', 'Intel Core i5-1240P', 16, '512 GB NVMe SSD', 'En Diagnostico', '2026-11-14'),
('TF-LEN-26-092', 'Aylin Guadalupe Franco', '33-3378-1682', 'All-in-One', 'Lenovo', 'ThinkCentre neo 30a 24', 'Intel Core i5-12450H', 16, '512 GB NVMe SSD', 'Recibido', '2026-11-15'),
('TF-APL-26-093', 'Sebastian Mateo Guzman', '33-1489-2793', 'Workstation', 'Apple', 'Mac Studio M2 Max', 'Apple M2 Max 12-Core', 32, '1 TB SSD', 'Listo', '2026-11-16'),
('TF-MSI-26-094', 'Alondra Michelle Hernandez', '33-2590-3804', 'Laptop', 'MSI', 'Thin GF63 12VE', 'Intel Core i5-12450H', 16, '512 GB NVMe SSD', 'En Reparacion', '2026-11-17'),
('TF-ASU-26-095', 'Tomas Emiliano Islas', '33-3612-4915', 'Laptop', 'ASUS', 'ZenBook S 13 OLED', 'Intel Core i7-1355U', 16, '1 TB NVMe SSD', 'Recibido', '2026-11-18'),
('TF-ACR-26-096', 'dulce Maria Jauregui', '33-1723-5026', 'Laptop', 'Acer', 'Spin 5 SP514-51N', 'Intel Core i7-1260P', 16, '1 TB NVMe SSD', 'En Diagnostico', '2026-11-19'),
('TF-ARM-26-097', 'Ignacio Rafael Kuri', '33-2834-6137', 'Escritorio', 'Armada', 'Servidor Local PyME', 'AMD Ryzen 7 5700G', 32, '2 TB NVMe + 2 TB RAID1', 'Listo', '2026-11-20'),
('TF-DEL-26-098', 'Mirna Cecilia Luevano', '33-3945-7248', 'Laptop', 'Dell', 'XPS 15 9520', 'Intel Core i7-12700H', 32, '1 TB NVMe SSD', 'En Reparacion', '2026-11-21'),
('TF-HPP-26-099', 'Fabian Alejandro Marin', '33-1056-8359', 'Laptop', 'HP', 'ZBook Power G9', 'Intel Core i7-12800H', 32, '1 TB NVMe SSD', 'Recibido', '2026-11-22'),
('TF-LEN-26-100', 'Jimena Aranza Neri', '33-2167-9460', 'Laptop', 'Lenovo', 'Legion Slim 5 16APH8', 'AMD Ryzen 7 7840HS', 16, '1 TB NVMe SSD', 'En Diagnostico', '2026-11-24');

-- Normalizacion de mayuscula en registro 96
UPDATE equipos SET cliente_nombre = 'Dulce Maria Jauregui' WHERE numero_serie = 'TF-ACR-26-096';

-- ============================================================================
-- 4. CARGA INICIAL: 60 REGISTROS EN ENTIDAD DEBIL (servicios_mantenimiento)
--    Equipos 1-15: 2 servicios cada uno (30)
--    Equipos 16-20: 3 servicios cada uno (15)
--    Equipos 21-35: 1 servicio cada uno (15)
--    TOTAL: 60 servicios con llave primaria compuesta (equipo_id, num_servicio)
-- ============================================================================

-- Bloque 1: 30 servicios (Equipos 1 al 15, servicios #1 y #2)
INSERT INTO servicios_mantenimiento (equipo_id, num_servicio, fecha_servicio, tipo_servicio, tecnico_asignado, insumos_utilizados, costo, observaciones) VALUES
(1, 1, '2026-05-10', 'Cambio de Pasta Termica', 'Ing. Carlos Mendez', 'Pasta termica alto rendimiento, alcohol isopropilico, pads termicos', 650.00, 'Reduccion de 14 grados bajo carga de CPU y GPU'),
(1, 2, '2026-10-12', 'Actualizacion Hardware', 'Ing. Carlos Mendez', 'SSD NVMe 1 TB PCIe Gen4, tornilleria M.2', 1850.00, 'Instalacion de segundo SSD en ranura libre y particionado'),
(2, 1, '2026-05-14', 'Limpieza Interna', 'Tec. Laura Paredes', 'Aire comprimido, brocha antiestatica, limpiador de contactos', 420.00, 'Limpieza de turbina obstruida por pelusa'),
(2, 2, '2026-09-20', 'Mantenimiento Preventivo', 'Tec. Laura Paredes', 'Pasta termica ceramica, alcohol isopropilico', 580.00, 'Revision general y actualizacion de BIOS estable'),
(3, 1, '2026-05-18', 'Diagnostico', 'Ing. Andres Lozano', 'Tester de fuente ATX, multimetro digital', 300.00, 'Fuente estable, desgaste detectado en ventilador trasero'),
(3, 2, '2026-09-25', 'Actualizacion Hardware', 'Ing. Andres Lozano', 'Ventilador PWM 120mm, pasta termica', 720.00, 'Reemplazo de ventilador y reacomodo de cables'),
(4, 1, '2026-05-22', 'Reparacion de Bisagras', 'Tec. Sofia Renteria', 'Resina epoxica estructural, lubricante de silicona', 850.00, 'Refuerzo de anclajes de carcasa y ajuste de tension'),
(4, 2, '2026-10-03', 'Actualizacion Hardware', 'Tec. Sofia Renteria', 'Modulo RAM 8 GB DDR4 3200MHz', 950.00, 'Ampliacion a 16 GB en configuracion dual channel'),
(5, 1, '2026-05-26', 'Cambio de Pasta Termica', 'Ing. Carlos Mendez', 'Pasta termica de alta conductividad, masilla termica VRM', 780.00, 'Mantenimiento completo de sistema termico dual'),
(5, 2, '2026-10-18', 'Diagnostico', 'Ing. Carlos Mendez', 'Microscopio digital, alcohol isopropilico', 350.00, 'Inspeccion por sobrecalentamiento en etapa de potencia'),
(6, 1, '2026-06-01', 'Limpieza Interna', 'Tec. Laura Paredes', 'Aire comprimido, microfibra, limpiador dielectrico', 450.00, 'Limpieza de disipadores dobles y rejillas inferiores'),
(6, 2, '2026-10-08', 'Cambio de Pasta Termica', 'Tec. Laura Paredes', 'Pasta termica alto rendimiento, pads termicos 1.0mm', 690.00, 'Prueba de estres 30 min sin thermal throttling'),
(7, 1, '2026-06-04', 'Mantenimiento Preventivo', 'Ing. Andres Lozano', 'Aire comprimido, pasta termica, cinchos de sujecion', 620.00, 'Limpieza de radiador liquido y filtros magneticos'),
(7, 2, '2026-10-21', 'Actualizacion Hardware', 'Ing. Andres Lozano', 'Kit ventiladores ARGB x3, pasta termica', 1290.00, 'Mejora de flujo de aire frontal en gabinete ATX'),
(8, 1, '2026-06-08', 'Diagnostico', 'Tec. Sofia Renteria', 'Medidor USB-C amperaje, alcohol isopropilico', 350.00, 'Verificacion de ciclos de bateria y puertos Thunderbolt'),
(8, 2, '2026-10-15', 'Limpieza Interna', 'Tec. Sofia Renteria', 'Puntas Pentalobe, limpiador pantalla, aire seco', 480.00, 'Limpieza de teclado y conector de carga MagSafe'),
(9, 1, '2026-06-11', 'Mantenimiento Preventivo', 'Ing. Carlos Mendez', 'Pasta termica industrial, aire comprimido, pads VRM', 920.00, 'Mantenimiento programado para estacion de render'),
(9, 2, '2026-10-28', 'Actualizacion Hardware', 'Ing. Carlos Mendez', 'Tarjeta de red 2.5GbE PCIe', 1150.00, 'Instalacion y prueba de transferencia estable en LAN'),
(10, 1, '2026-06-15', 'Limpieza Interna', 'Tec. Laura Paredes', 'Alcohol isopropilico, espatulas plasticas, pasta termica', 590.00, 'Desarmado de panel trasero y limpieza de ventilador'),
(10, 2, '2026-10-19', 'Diagnostico', 'Tec. Laura Paredes', 'Software SMART, multimetro', 280.00, 'Salud de unidad NVMe al 96 por ciento, sin sectores danados'),
(11, 1, '2026-06-19', 'Cambio de Pasta Termica', 'Ing. Andres Lozano', 'Pasta termica alto rendimiento, masilla termica VRAM', 820.00, 'Temperaturas de GPU estabilizadas debajo de 74 grados'),
(11, 2, '2026-11-02', 'Mantenimiento Preventivo', 'Ing. Andres Lozano', 'Aire comprimido, alcohol isopropilico', 540.00, 'Limpieza de filtros inferiores y calibracion de bateria'),
(12, 1, '2026-06-22', 'Diagnostico', 'Ing. Carlos Mendez', 'Camara termica, multimetro', 350.00, 'Detectado ruido anomalo en rodamiento de ventilador GPU'),
(12, 2, '2026-11-04', 'Actualizacion Hardware', 'Ing. Carlos Mendez', 'Ventilador de repuesto OEM, pasta termica', 1350.00, 'Sustitucion de ventilador derecho y prueba de ruido'),
(13, 1, '2026-06-26', 'Mantenimiento Preventivo', 'Ing. Andres Lozano', 'Pasta termica grado servidor, pads termicos 1.5mm', 1100.00, 'Servicio completo a doble GPU y fuente 1000W'),
(13, 2, '2026-11-06', 'Actualizacion Hardware', 'Ing. Andres Lozano', 'Kit 32 GB DDR5 ECC adicional', 3400.00, 'Ampliacion validada con MemTest86 sin errores'),
(14, 1, '2026-06-29', 'Reparacion de Bisagras', 'Tec. Sofia Renteria', 'Inserto metalico de laton, adhesivo estructural, lubricante', 790.00, 'Reconstruccion de base izquierda y lubricacion suave'),
(14, 2, '2026-10-27', 'Limpieza Interna', 'Tec. Sofia Renteria', 'Aire comprimido, pasta termica', 490.00, 'Revision post-reparacion de bisagra y limpieza general'),
(15, 1, '2026-07-02', 'Limpieza Interna', 'Tec. Laura Paredes', 'Aire comprimido, pasta termica, alcohol isopropilico', 460.00, 'Mantenimiento a chasis compacto de oficina'),
(15, 2, '2026-11-08', 'Actualizacion Hardware', 'Tec. Laura Paredes', 'SSD NVMe 1 TB, adaptador clonacion', 1780.00, 'Migracion integra de sistema operativo y respaldo');

-- Bloque 2: 30 servicios (Equipos 16-20 con 3 servicios c/u = 15; Equipos 21-35 con 1 servicio c/u = 15)
INSERT INTO servicios_mantenimiento (equipo_id, num_servicio, fecha_servicio, tipo_servicio, tecnico_asignado, insumos_utilizados, costo, observaciones) VALUES
(16, 1, '2026-05-12', 'Diagnostico', 'Ing. Carlos Mendez', 'Multimetro, cargador de prueba 200W', 300.00, 'Apagados repentinos causados por pasta seca y polvo'),
(16, 2, '2026-08-18', 'Cambio de Pasta Termica', 'Ing. Carlos Mendez', 'Pasta termica alto rendimiento, pads termicos', 720.00, 'Reemplazo completo de compuestos termicos'),
(16, 3, '2026-11-10', 'Reparacion de Bisagras', 'Tec. Sofia Renteria', 'Lubricante de bisagras, tornilleria M2.5', 680.00, 'Ajuste de torque en ambas bisagras de pantalla'),
(17, 1, '2026-05-15', 'Limpieza Interna', 'Tec. Laura Paredes', 'Aire comprimido, brocha antiestatica', 390.00, 'Limpieza de gabinete de recepcion en clinica'),
(17, 2, '2026-08-22', 'Actualizacion Hardware', 'Ing. Andres Lozano', 'Modulo RAM 16 GB DDR4', 1180.00, 'Actualizacion de memoria para software administrativo'),
(17, 3, '2026-11-12', 'Mantenimiento Preventivo', 'Tec. Laura Paredes', 'Pasta termica ceramica, limpiador de contactos', 550.00, 'Revision semestral sin anomalias electricas'),
(18, 1, '2026-05-20', 'Cambio de Pasta Termica', 'Ing. Carlos Mendez', 'Pasta termica alta conductividad, alcohol isopropilico', 740.00, 'Mejora notable en ruido de ventiladores en modo silencioso'),
(18, 2, '2026-08-29', 'Diagnostico', 'Tec. Sofia Renteria', 'Medidor de carga USB-C, lupa tecnica', 320.00, 'Revision de puerto de carga con juego mecanico leve'),
(18, 3, '2026-11-14', 'Limpieza Interna', 'Tec. Sofia Renteria', 'Aire seco, espuma limpiadora carcasa', 460.00, 'Limpieza preventiva antes de viaje del cliente'),
(19, 1, '2026-05-25', 'Reparacion de Bisagras', 'Tec. Sofia Renteria', 'Resina estructural, lubricante siliconado', 820.00, 'Fijacion de tuercas desprendidas en tapa trasera'),
(19, 2, '2026-08-30', 'Mantenimiento Preventivo', 'Tec. Laura Paredes', 'Pasta termica, aire comprimido', 560.00, 'Limpieza interna y optimizacion de arranque'),
(19, 3, '2026-11-15', 'Actualizacion Hardware', 'Ing. Andres Lozano', 'SSD NVMe 1 TB PCIe Gen3', 1690.00, 'Aumento de almacenamiento y migracion de datos'),
(20, 1, '2026-05-28', 'Diagnostico', 'Ing. Andres Lozano', 'Tester ATX, software diagnostico memoria', 280.00, 'Fallo intermitente resuelto limpiando pines de RAM'),
(20, 2, '2026-09-02', 'Limpieza Interna', 'Tec. Laura Paredes', 'Aire comprimido, limpiador de contactos', 410.00, 'Retiro de polvo acumulado en fuente de poder'),
(20, 3, '2026-11-16', 'Cambio de Pasta Termica', 'Ing. Andres Lozano', 'Pasta termica alto rendimiento, alcohol isopropilico', 520.00, 'Disipador stock limpio con temperaturas de 48 grados'),
(21, 1, '2026-07-10', 'Mantenimiento Preventivo', 'Tec. Laura Paredes', 'Pasta termica, aire comprimido, alcohol isopropilico', 590.00, 'Mantenimiento preventivo corporativo'),
(22, 1, '2026-07-14', 'Actualizacion Hardware', 'Ing. Carlos Mendez', 'SSD NVMe 1 TB, disipador aluminio delgado', 1750.00, 'Cambio de unidad principal por mayor capacidad'),
(23, 1, '2026-07-18', 'Limpieza Interna', 'Tec. Sofia Renteria', 'Aire comprimido seco, limpiador carcasa', 490.00, 'Limpieza de conducto de ventilacion inferior'),
(24, 1, '2026-07-22', 'Diagnostico', 'Ing. Andres Lozano', 'Multimetro, adaptador prueba corriente', 320.00, 'Revision de placa base por fallo intermitente de encendido'),
(25, 1, '2026-07-26', 'Cambio de Pasta Termica', 'Ing. Carlos Mendez', 'Pasta termica alto rendimiento, masilla termica', 890.00, 'Mantenimiento termico completo a laptop gaming'),
(26, 1, '2026-08-02', 'Limpieza Interna', 'Tec. Sofia Renteria', 'Alcohol isopropilico, microfibra pantalla OLED', 510.00, 'Limpieza segura de panel OLED y sistema interno'),
(27, 1, '2026-08-09', 'Actualizacion Hardware', 'Ing. Andres Lozano', 'Fuente 750W 80+ Gold, cinchos nylon', 2450.00, 'Reemplazo de fuente generica por unidad certificada'),
(28, 1, '2026-08-14', 'Reparacion de Bisagras', 'Tec. Sofia Renteria', 'Adhesivo epoxico, lubricante de bisagras', 760.00, 'Restauracion de apertura suave en bisagra derecha'),
(29, 1, '2026-08-20', 'Mantenimiento Preventivo', 'Ing. Carlos Mendez', 'Pasta termica grado workstation, aire comprimido', 840.00, 'Limpieza integral y prueba de estabilidad de 1 hora'),
(30, 1, '2026-08-26', 'Cambio de Pasta Termica', 'Tec. Laura Paredes', 'Pasta termica ceramica, alcohol isopropilico', 580.00, 'Disminucion de ruido del ventilador en videollamadas'),
(31, 1, '2026-09-05', 'Actualizacion Hardware', 'Ing. Carlos Mendez', 'Modulo 16 GB DDR4 3200MHz', 1120.00, 'Upgrade a 32 GB para maquinas virtuales'),
(32, 1, '2026-09-11', 'Limpieza Interna', 'Tec. Laura Paredes', 'Aire comprimido, pasta termica', 470.00, 'Limpieza de rejillas laterales y renovacion termica'),
(33, 1, '2026-09-18', 'Diagnostico', 'Ing. Andres Lozano', 'Probador disco SATA/NVMe, multimetro', 340.00, 'Evaluacion de lentitud, se recomienda ampliar a 16 GB RAM'),
(34, 1, '2026-10-04', 'Mantenimiento Preventivo', 'Ing. Carlos Mendez', 'Pasta termica alto rendimiento, pads termicos', 980.00, 'Mantenimiento preventivo a estacion CAD y filtros'),
(35, 1, '2026-10-16', 'Cambio de Pasta Termica', 'Ing. Andres Lozano', 'Pasta termica alto rendimiento, alcohol isopropilico', 730.00, 'Limpieza de placa madre invertida y renovacion termica');