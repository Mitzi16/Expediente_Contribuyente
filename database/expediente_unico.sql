-- =============================================================
-- BASE DE DATOS: expediente_unico
-- Sistema de Expediente Unico del Contribuyente
-- Municipio de Tepeaca — Laravel 10 / PHP 8.0 / MySQL 8.0
-- =============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Crear y usar la base de datos
DROP DATABASE IF EXISTS expediente_unico;
CREATE DATABASE expediente_unico
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE expediente_unico;

-- =============================================================
-- 1. TABLA: roles
-- Catalogo de roles del sistema
-- =============================================================
CREATE TABLE roles (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(50)  NOT NULL UNIQUE,
    descripcion     VARCHAR(255) NULL,
    activo          TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================================
-- 2. TABLA: permisos
-- Catalogo de permisos granulares
-- =============================================================
CREATE TABLE permisos (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    clave           VARCHAR(80)  NOT NULL UNIQUE,
    descripcion     VARCHAR(255) NULL,
    modulo          VARCHAR(50)  NULL,
    created_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================================
-- 3. TABLA: rol_permiso (pivote N:M)
-- =============================================================
CREATE TABLE rol_permiso (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    rol_id          BIGINT UNSIGNED NOT NULL,
    permiso_id      BIGINT UNSIGNED NOT NULL,
    created_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_rol_permiso (rol_id, permiso_id),
    CONSTRAINT fk_rp_rol     FOREIGN KEY (rol_id)     REFERENCES roles(id)    ON DELETE CASCADE,
    CONSTRAINT fk_rp_permiso FOREIGN KEY (permiso_id) REFERENCES permisos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================================
-- 4. TABLA: areas
-- Catalogo de areas del municipio
-- =============================================================
CREATE TABLE areas (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL UNIQUE,
    clave           VARCHAR(50)  NOT NULL UNIQUE,
    descripcion     VARCHAR(255) NULL,
    activo          TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================================
-- 5. TABLA: users
-- Usuarios del sistema con autenticacion
-- =============================================================
CREATE TABLE users (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL,
    apellidos       VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,
    telefono        VARCHAR(20)  NULL,
    rol_id          BIGINT UNSIGNED NOT NULL,
    area_id         BIGINT UNSIGNED NULL,
    activo          TINYINT(1)   NOT NULL DEFAULT 1,
    ultimo_acceso   TIMESTAMP    NULL,
    remember_token  VARCHAR(100) NULL,
    created_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_rol  FOREIGN KEY (rol_id)  REFERENCES roles(id),
    CONSTRAINT fk_users_area FOREIGN KEY (area_id) REFERENCES areas(id)
) ENGINE=InnoDB;

CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email    ON users(email);
CREATE INDEX idx_users_rol      ON users(rol_id);
CREATE INDEX idx_users_area     ON users(area_id);

-- =============================================================
-- 6. TABLA: contribuyentes
-- Registro unico de contribuyentes
-- =============================================================
CREATE TABLE contribuyentes (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo          VARCHAR(20)  NOT NULL UNIQUE,
    nombre_negocio  VARCHAR(200) NOT NULL,
    propietario     VARCHAR(200) NOT NULL,
    rfc             VARCHAR(13)  NOT NULL UNIQUE,
    curp            VARCHAR(18)  NULL,
    telefono        VARCHAR(20)  NULL,
    email           VARCHAR(150) NULL,
    direccion       TEXT         NOT NULL,
    colonia         VARCHAR(100) NULL,
    codigo_postal   VARCHAR(10)  NULL,
    giro_comercial  VARCHAR(150) NULL,
    tipo            ENUM('persona_fisica','persona_moral') NOT NULL DEFAULT 'persona_fisica',
    registrado_por  BIGINT UNSIGNED NOT NULL,
    activo          TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_contrib_user FOREIGN KEY (registrado_por) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE INDEX idx_contrib_codigo ON contribuyentes(codigo);
CREATE INDEX idx_contrib_rfc    ON contribuyentes(rfc);
CREATE INDEX idx_contrib_nombre ON contribuyentes(nombre_negocio);

-- =============================================================
-- 7. TABLA: tipos_documento
-- Catalogo de requisitos documentales por area y tramite
-- =============================================================
CREATE TABLE tipos_documento (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    area_id         BIGINT UNSIGNED NOT NULL,
    tramite         VARCHAR(200) NOT NULL,
    nombre          VARCHAR(250) NOT NULL,
    orden           INT          NOT NULL DEFAULT 0,
    requiere_pdf    TINYINT(1)   NOT NULL DEFAULT 1,
    vigencia_dias   INT          NULL COMMENT 'Dias de vigencia desde subida, NULL = no vence',
    activo          TINYINT(1)   NOT NULL DEFAULT 1,
    created_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_tipodoc_area FOREIGN KEY (area_id) REFERENCES areas(id)
) ENGINE=InnoDB;

CREATE INDEX idx_tipodoc_area    ON tipos_documento(area_id);
CREATE INDEX idx_tipodoc_tramite ON tipos_documento(tramite);

-- =============================================================
-- 8. TABLA: documentos
-- Documentos subidos al expediente de un contribuyente
-- =============================================================
CREATE TABLE documentos (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contribuyente_id    BIGINT UNSIGNED NOT NULL,
    tipo_documento_id   BIGINT UNSIGNED NOT NULL,
    area_id             BIGINT UNSIGNED NOT NULL,
    nombre_archivo      VARCHAR(255) NOT NULL,
    ruta_archivo        VARCHAR(500) NOT NULL,
    tamano_bytes        BIGINT       NULL,
    estatus             ENUM('verificado','en_revision','vencido') NOT NULL DEFAULT 'en_revision',
    fecha_vencimiento   DATE         NULL,
    observaciones       TEXT         NULL,
    subido_por          BIGINT UNSIGNED NOT NULL,
    verificado_por      BIGINT UNSIGNED NULL,
    fecha_verificacion  TIMESTAMP    NULL,
    created_at          TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_doc_contrib   FOREIGN KEY (contribuyente_id)  REFERENCES contribuyentes(id) ON DELETE CASCADE,
    CONSTRAINT fk_doc_tipodoc   FOREIGN KEY (tipo_documento_id) REFERENCES tipos_documento(id),
    CONSTRAINT fk_doc_area      FOREIGN KEY (area_id)           REFERENCES areas(id),
    CONSTRAINT fk_doc_subido    FOREIGN KEY (subido_por)        REFERENCES users(id),
    CONSTRAINT fk_doc_verifico  FOREIGN KEY (verificado_por)    REFERENCES users(id)
) ENGINE=InnoDB;

CREATE INDEX idx_doc_contrib  ON documentos(contribuyente_id);
CREATE INDEX idx_doc_area     ON documentos(area_id);
CREATE INDEX idx_doc_estatus  ON documentos(estatus);
CREATE INDEX idx_doc_venc     ON documentos(fecha_vencimiento);

-- =============================================================
-- 9. TABLA: bitacora
-- Registro de actividades del sistema
-- =============================================================
CREATE TABLE bitacora (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED NOT NULL,
    accion          VARCHAR(100) NOT NULL,
    modulo          VARCHAR(100) NOT NULL,
    detalles        TEXT         NULL,
    ip_address      VARCHAR(45)  NULL,
    user_agent      VARCHAR(500) NULL,
    created_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bitacora_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE INDEX idx_bitacora_user   ON bitacora(user_id);
CREATE INDEX idx_bitacora_fecha  ON bitacora(created_at);
CREATE INDEX idx_bitacora_modulo ON bitacora(modulo);

-- =============================================================
-- 10. TABLA: sessions (Laravel)
-- =============================================================
CREATE TABLE sessions (
    id            VARCHAR(255) NOT NULL PRIMARY KEY,
    user_id       BIGINT UNSIGNED NULL,
    ip_address    VARCHAR(45)  NULL,
    user_agent    TEXT         NULL,
    payload       LONGTEXT     NOT NULL,
    last_activity INT          NOT NULL,
    INDEX idx_sessions_user (user_id),
    INDEX idx_sessions_activity (last_activity)
) ENGINE=InnoDB;

-- =============================================================
-- 11. TABLA: password_reset_tokens (Laravel)
-- =============================================================
CREATE TABLE password_reset_tokens (
    email       VARCHAR(150) NOT NULL PRIMARY KEY,
    token       VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP    NULL
) ENGINE=InnoDB;

-- =============================================================
-- 12. TABLA: configuracion
-- Parametros globales del sistema
-- =============================================================
CREATE TABLE configuracion (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    clave           VARCHAR(100) NOT NULL UNIQUE,
    valor           TEXT         NULL,
    descripcion     VARCHAR(255) NULL,
    updated_at      TIMESTAMP    NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================================
-- 13. TABLA: migrations (Laravel)
-- =============================================================
CREATE TABLE migrations (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch     INT NOT NULL
) ENGINE=InnoDB;


-- #############################################################
-- DATOS INICIALES (SEEDERS)
-- #############################################################

-- =============================================================
-- ROLES
-- =============================================================
INSERT INTO roles (id, nombre, descripcion) VALUES
(1, 'administrador',  'Acceso total al sistema'),
(2, 'jefe_area',      'Jefe de area - gestiona documentos de su area'),
(3, 'capturista',     'Captura datos y documentos'),
(4, 'consulta',       'Solo lectura y consulta de expedientes');

-- =============================================================
-- PERMISOS
-- =============================================================
INSERT INTO permisos (clave, descripcion, modulo) VALUES
('usuarios.ver',             'Ver lista de usuarios',                  'usuarios'),
('usuarios.crear',           'Crear nuevos usuarios',                  'usuarios'),
('usuarios.editar',          'Editar usuarios existentes',             'usuarios'),
('usuarios.activar',         'Activar/desactivar cuentas',             'usuarios'),
('usuarios.reset_password',  'Restablecer contrasenas',                'usuarios'),
('roles.ver',                'Ver roles y permisos',                   'roles'),
('roles.editar',             'Editar roles y permisos',                'roles'),
('contribuyentes.ver',       'Ver contribuyentes',                     'contribuyentes'),
('contribuyentes.crear',     'Registrar nuevos contribuyentes',        'contribuyentes'),
('contribuyentes.editar',    'Editar contribuyentes',                  'contribuyentes'),
('expediente.ver',           'Consultar expediente unico',             'expediente'),
('documentos.subir',         'Subir documentos al expediente',         'documentos'),
('documentos.verificar',     'Verificar/aprobar documentos',           'documentos'),
('documentos.vigencia',      'Consultar vigencia de documentos',       'documentos'),
('verificacion.ver',         'Ver tabla de verificacion',              'verificacion'),
('configuracion.ver',        'Ver configuracion del sistema',          'configuracion'),
('configuracion.editar',     'Editar configuracion',                   'configuracion'),
('bitacora.ver',             'Ver bitacora de actividades',            'bitacora');

-- =============================================================
-- ROL_PERMISO: Asignar todos los permisos al administrador
-- =============================================================
INSERT INTO rol_permiso (rol_id, permiso_id)
SELECT 1, id FROM permisos;

-- Jefe de area: permisos operativos
INSERT INTO rol_permiso (rol_id, permiso_id)
SELECT 2, id FROM permisos
WHERE clave IN (
    'contribuyentes.ver','contribuyentes.crear','contribuyentes.editar',
    'expediente.ver',
    'documentos.subir','documentos.verificar','documentos.vigencia',
    'verificacion.ver'
);

-- Capturista: subir documentos y consultar
INSERT INTO rol_permiso (rol_id, permiso_id)
SELECT 3, id FROM permisos
WHERE clave IN (
    'contribuyentes.ver',
    'expediente.ver',
    'documentos.subir','documentos.vigencia',
    'verificacion.ver'
);

-- Consulta: solo lectura
INSERT INTO rol_permiso (rol_id, permiso_id)
SELECT 4, id FROM permisos
WHERE clave IN (
    'contribuyentes.ver',
    'expediente.ver',
    'documentos.vigencia',
    'verificacion.ver'
);

-- =============================================================
-- AREAS
-- =============================================================
INSERT INTO areas (id, nombre, clave, descripcion) VALUES
(1, 'Industria y Comercio', 'industria_comercio', 'Regulacion y registro de comercios, cedulas comerciales y licencias de funcionamiento'),
(2, 'Desarrollo Urbano',    'desarrollo_urbano',  'Tramites de alineamiento, numero oficial y uso de suelo'),
(3, 'Proteccion Civil',     'proteccion_civil',   'Programas internos y medidas de seguridad'),
(4, 'Ingresos',             'ingresos',           'Control de pagos y recaudacion');

-- =============================================================
-- USUARIOS
-- Contrasenas hasheadas con bcrypt (password_hash de PHP)
-- admin123, industria123, desarrollo123, proteccion123
-- =============================================================
INSERT INTO users (id, nombre, apellidos, email, username, password, telefono, rol_id, area_id, activo) VALUES
(1, 'Administrador', 'General',    'admin@municipio.gob.mx',      'admin',       '$2y$12$LJ3m4x5P0YzR9A7k6vN.YuO8j2mBnHK3pQ5TgW1CdX7eVfR0S2iKe', '2491000001', 1, NULL, 1),
(2, 'Maria',         'Garcia Hernandez', 'industria@municipio.gob.mx', 'industria', '$2y$12$wK9L2z8N1vB3r5A6yT4.XuP7c0dJgM8hQ1SfW3EkR9iYlV6O4nH2a', '2491000002', 2, 1, 1),
(3, 'Pedro',         'Sanchez Ramirez',  'desarrollo@municipio.gob.mx','desarrollo','$2y$12$nM5R8t1K3vG6p9C2wA7.ZuE4b0fHjL6iS3QgX5DkT1mYlW8O2rJ4c', '2491000003', 2, 2, 1),
(4, 'Ana',           'Ruiz Perez',       'proteccion@municipio.gob.mx','proteccion','$2y$12$qP7T0v3M5xI8s1E4yC9.BuG6d2hJlN8kU5SiZ7FmV3oAlX0Q4tL6e', '2491000004', 2, 3, 1);

-- =============================================================
-- CONTRIBUYENTES DE EJEMPLO
-- =============================================================
INSERT INTO contribuyentes (id, codigo, nombre_negocio, propietario, rfc, curp, telefono, email, direccion, colonia, codigo_postal, giro_comercial, tipo, registrado_por) VALUES
(1, 'CONT-001', 'Comercial Los Arcos S.A. de C.V.', 'Juan Perez Gomez',     'CLA201015AB1', NULL, '2491234567', 'arcos@email.com',    'Calle Libertad 45, Centro',                'Centro',        '75200', 'Comercio al por menor',      'persona_moral',  1),
(2, 'CONT-002', 'Abarrotes El Sol',                  'Roberto Jimenez Lopez', 'AES180523KL9', NULL, '2499876543', 'sol@email.com',      'Av. Reforma 120, Barrio de San Sebastian', 'San Sebastian', '75200', 'Abarrotes y miscelanea',     'persona_fisica', 1),
(3, 'CONT-003', 'Farmacia Central',                  'Laura Mendoza Torres',  'FCA150812QW3', NULL, '2495551234', 'farmacia@email.com', 'Portal Morelos 8, Centro',                 'Centro',        '75200', 'Farmacia y productos medicos','persona_moral',  1),
(4, 'CONT-004', 'Taqueria El Buen Sabor',            'Carlos Hernandez Ruiz', 'TBS190301MN5', NULL, '2497778899', 'sabor@email.com',    'Calle 5 de Mayo 23',                       'Centro',        '75200', 'Restaurante y alimentos',    'persona_fisica', 2),
(5, 'CONT-005', 'Ferreteria La Llave',               'Rosa Martinez Vega',    'FLL170615PQ7', NULL, '2493334455', 'llave@email.com',    'Av. Independencia 90',                     'San Nicolas',   '75200', 'Ferreteria',                 'persona_moral',  1);

-- =============================================================
-- TIPOS_DOCUMENTO: INDUSTRIA Y COMERCIO
-- Servicio 1: Regularizacion de Comercios
-- =============================================================
INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(1, 'Regularizacion de Comercios',  'Copia de Cedula Comercial y/o Licencia de Funcionamiento Inmediato Anterior', 1, 1, 365),
(1, 'Regularizacion de Comercios',  'Copia de Factura de Pago Inmediato Anterior',                                  2, 1, 365),
(1, 'Regularizacion de Comercios',  'Constancia de Situacion Fiscal RFC Actualizada',                               3, 1, 180),
(1, 'Regularizacion de Comercios',  'Comprobante de Domicilio del Comercio (Recibo de Luz)',                         4, 1, 90),
(1, 'Regularizacion de Comercios',  'Copia de Constancia de Proteccion Civil Actualizado',                          5, 1, 365),
(1, 'Regularizacion de Comercios',  'Licencia de Uso Especifico de Suelo Actualizado',                              6, 1, 365),
(1, 'Regularizacion de Comercios',  'Licencia de Alineamiento y Numero Oficial',                                    7, 1, 365),
(1, 'Regularizacion de Comercios',  'Copia de Contrato de Arrendamiento del Local Comercial',                       8, 1, 365),
(1, 'Regularizacion de Comercios',  'Copia de INE del Propietario del Comercio',                                    9, 1, 1095);

-- Servicio 2: Cobro y Expedicion de Cedulas Comerciales
INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Copia de Cedula Comercial y/o Licencia de Funcionamiento Inmediato Anterior', 1, 1, 365),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Copia de Factura de Pago Inmediato Anterior',                                  2, 1, 365),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Constancia de Situacion Fiscal RFC Actualizada',                               3, 1, 180),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Comprobante de Domicilio del Comercio (Recibo de Luz)',                         4, 1, 90),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Copia de Constancia de Proteccion Civil Actualizado',                          5, 1, 365),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Licencia de Uso Especifico de Suelo Actualizado',                              6, 1, 365),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Licencia de Alineamiento y Numero Oficial',                                    7, 1, 365),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Copia de Contrato de Arrendamiento del Local Comercial',                       8, 1, 365),
(1, 'Cobro y Expedicion de Cedulas Comerciales', 'Copia de INE del Propietario del Comercio',                                    9, 1, 1095);

-- Servicio 3: Cobro y Expedicion de Licencias de Funcionamiento
INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Solicitud de Refrendo y/o Empadronamiento',                                     1,  1, NULL),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Copia de Cedula Comercial y/o Licencia Anterior',                                2,  1, 365),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Copia de Factura de Pago Inmediato Anterior',                                    3,  1, 365),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Constancia de Situacion Fiscal RFC Actualizada',                                 4,  1, 180),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Comprobante de Domicilio del Comercio (Recibo de Luz)',                           5,  1, 90),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Copia de Constancia de Proteccion Civil Actualizado',                            6,  1, 365),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Licencia de Uso Especifico de Suelo Actualizado',                                7,  1, 365),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Licencia de Alineamiento y Numero Oficial',                                      8,  1, 365),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Copia de Contrato de Arrendamiento del Local Comercial',                         9,  1, 365),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Copia de INE del Propietario del Comercio',                                      10, 1, 1095),
(1, 'Cobro y Expedicion de Licencias de Funcionamiento', 'Cedula Sanitaria para Venta de Bebidas Alcoholicas',                             11, 1, 365);

-- =============================================================
-- TIPOS_DOCUMENTO: DESARROLLO URBANO
-- =============================================================
INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(2, 'Alineamiento Numero Oficial y Uso de Suelo', 'Escritura o titulo de propiedad inscrita al Registro Publico (original y copia)',  1, 1, NULL),
(2, 'Alineamiento Numero Oficial y Uso de Suelo', 'Copia de identificacion oficial vigente del propietario',                          2, 1, 1095),
(2, 'Alineamiento Numero Oficial y Uso de Suelo', 'Copia del recibo predial del ano en curso',                                        3, 1, 365),
(2, 'Alineamiento Numero Oficial y Uso de Suelo', 'Copia del recibo de agua potable actualizado',                                     4, 1, 90),
(2, 'Alineamiento Numero Oficial y Uso de Suelo', 'Croquis de medidas y colindancias con coordenadas UTM',                            5, 1, NULL),
(2, 'Alineamiento Numero Oficial y Uso de Suelo', '4 fotografias del predio a color impresas en hojas tamano carta',                   6, 1, NULL);

INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(2, 'Uso de Suelo Especifico', 'Alineamiento y numero oficial',                                            1, 1, 365),
(2, 'Uso de Suelo Especifico', 'Escritura o titulo de propiedad y/o contrato de arrendamiento',             2, 1, NULL),
(2, 'Uso de Suelo Especifico', 'Copia de identificacion oficial vigente',                                   3, 1, 1095),
(2, 'Uso de Suelo Especifico', 'Copia del recibo predial del ano en curso',                                 4, 1, 365),
(2, 'Uso de Suelo Especifico', 'Copia del recibo de agua potable actualizado',                              5, 1, 90),
(2, 'Uso de Suelo Especifico', 'Croquis de medidas y colindancias con coordenadas UTM',                     6, 1, NULL),
(2, 'Uso de Suelo Especifico', '4 fotografias del predio a color',                                          7, 1, NULL),
(2, 'Uso de Suelo Especifico', 'Memoria descriptiva de anuncios',                                           8, 1, NULL);

-- =============================================================
-- TIPOS_DOCUMENTO: PROTECCION CIVIL
-- =============================================================
INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(3, 'Programas Internos de Proteccion Civil', 'Solicitud de ingreso',                                                       1, 1, NULL),
(3, 'Programas Internos de Proteccion Civil', 'Registro de perito o 3er acreditado',                                        2, 1, 365),
(3, 'Programas Internos de Proteccion Civil', 'Dictamen estructural por un DRO con cedula',                                 3, 1, 365),
(3, 'Programas Internos de Proteccion Civil', 'Dictamen electrico',                                                         4, 1, 365),
(3, 'Programas Internos de Proteccion Civil', 'Constancia de Capacitaciones con evidencia fotografica',                      5, 1, 365),
(3, 'Programas Internos de Proteccion Civil', 'Seguro de danos a terceros',                                                 6, 1, 365),
(3, 'Programas Internos de Proteccion Civil', 'Uso de suelo actualizado',                                                   7, 1, 365),
(3, 'Programas Internos de Proteccion Civil', 'Constancia de bomberos',                                                     8, 1, 365),
(3, 'Programas Internos de Proteccion Civil', 'Constancia de retardante',                                                   9, 1, 365);

INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(3, 'Medidas de Seguridad en Materia de Proteccion Civil', 'Solicitud de ingreso',         1, 1, NULL),
(3, 'Medidas de Seguridad en Materia de Proteccion Civil', 'Uso de suelo actualizado',     2, 1, 365);

-- =============================================================
-- TIPOS_DOCUMENTO: INGRESOS
-- =============================================================
INSERT INTO tipos_documento (area_id, tramite, nombre, orden, requiere_pdf, vigencia_dias) VALUES
(4, 'Pago de Predial',       'Recibo de pago de predial del ano en curso',  1, 1, 365),
(4, 'Pago de Predial',       'Copia de identificacion del propietario',     2, 1, 1095),
(4, 'Pago de Agua Potable',  'Recibo de pago de agua potable actualizado',  1, 1, 90),
(4, 'Pago de Agua Potable',  'Copia de identificacion del propietario',     2, 1, 1095);

-- =============================================================
-- DOCUMENTOS DE EJEMPLO (expedientes de prueba)
-- =============================================================
INSERT INTO documentos (contribuyente_id, tipo_documento_id, area_id, nombre_archivo, ruta_archivo, tamano_bytes, estatus, fecha_vencimiento, observaciones, subido_por) VALUES
-- Contribuyente 1: tiene algunos docs verificados, en revision y vencidos
(1, 1,  1, 'cedula_comercial_arcos.pdf',      'uploads/contribuyentes/1/cedula_comercial.pdf',         524288,  'verificado',  '2027-03-15', NULL, 2),
(1, 2,  1, 'factura_pago_arcos.pdf',           'uploads/contribuyentes/1/factura_pago.pdf',             312000,  'verificado',  '2027-03-15', NULL, 2),
(1, 3,  1, 'rfc_arcos.pdf',                    'uploads/contribuyentes/1/rfc.pdf',                      128000,  'en_revision', '2026-09-01', NULL, 2),
(1, 4,  1, 'comprobante_domicilio_arcos.pdf',  'uploads/contribuyentes/1/comprobante_domicilio.pdf',    256000,  'vencido',     '2025-12-01', 'Documento vencido, solicitar actualizacion', 2),
(1, 30, 2, 'escritura_propiedad_arcos.pdf',    'uploads/contribuyentes/1/escritura.pdf',                1048576, 'verificado',  NULL,          NULL, 3),
(1, 41, 3, 'solicitud_ingreso_arcos.pdf',      'uploads/contribuyentes/1/solicitud_pc.pdf',             98000,   'en_revision', NULL,          NULL, 4),
-- Contribuyente 2: pocos documentos
(2, 1,  1, 'cedula_sol.pdf',                   'uploads/contribuyentes/2/cedula.pdf',                   410000,  'verificado',  '2027-06-20', NULL, 2),
(2, 3,  1, 'rfc_sol.pdf',                      'uploads/contribuyentes/2/rfc.pdf',                      130000,  'verificado',  '2026-11-15', NULL, 2),
-- Contribuyente 3: docs completos
(3, 1,  1, 'cedula_farmacia.pdf',              'uploads/contribuyentes/3/cedula.pdf',                   500000,  'verificado',  '2027-01-10', NULL, 2),
(3, 2,  1, 'factura_farmacia.pdf',             'uploads/contribuyentes/3/factura.pdf',                  340000,  'verificado',  '2027-01-10', NULL, 2),
(3, 3,  1, 'rfc_farmacia.pdf',                 'uploads/contribuyentes/3/rfc.pdf',                      115000,  'verificado',  '2026-07-10', NULL, 2),
(3, 30, 2, 'escritura_farmacia.pdf',           'uploads/contribuyentes/3/escritura.pdf',                980000,  'verificado',  NULL,          NULL, 3),
(3, 41, 3, 'solicitud_farmacia.pdf',           'uploads/contribuyentes/3/solicitud_pc.pdf',             87000,   'verificado',  NULL,          NULL, 4);

-- =============================================================
-- BITACORA DE EJEMPLO
-- =============================================================
INSERT INTO bitacora (user_id, accion, modulo, detalles, ip_address) VALUES
(1, 'Inicio de sesion',         'autenticacion',    'Administrador General inicio sesion',                    '127.0.0.1'),
(1, 'Registro de contribuyente','contribuyentes',   'Se registro contribuyente CONT-001: Comercial Los Arcos','127.0.0.1'),
(1, 'Registro de contribuyente','contribuyentes',   'Se registro contribuyente CONT-002: Abarrotes El Sol',   '127.0.0.1'),
(2, 'Inicio de sesion',         'autenticacion',    'Maria Garcia inicio sesion',                              '192.168.1.10'),
(2, 'Subida de documento',      'documentos',       'Se subio cedula comercial para CONT-001',                 '192.168.1.10'),
(3, 'Inicio de sesion',         'autenticacion',    'Pedro Sanchez inicio sesion',                             '192.168.1.20'),
(3, 'Subida de documento',      'documentos',       'Se subio escritura de propiedad para CONT-001',           '192.168.1.20'),
(4, 'Inicio de sesion',         'autenticacion',    'Ana Ruiz inicio sesion',                                  '192.168.1.30'),
(1, 'Creacion de usuario',      'usuarios',         'Se creo usuario: desarrollo (Pedro Sanchez)',              '127.0.0.1'),
(2, 'Verificacion de documento','documentos',       'Se verifico cedula comercial de CONT-001',                 '192.168.1.10');

-- =============================================================
-- CONFIGURACION DEL SISTEMA
-- =============================================================
INSERT INTO configuracion (clave, valor, descripcion) VALUES
('nombre_sistema',       'Expediente Unico del Contribuyente', 'Nombre del sistema'),
('municipio',            'Tepeaca',                            'Nombre del municipio'),
('estado',               'Puebla',                             'Nombre del estado'),
('periodo_gobierno',     '2024-2027',                          'Periodo de gobierno'),
('max_tamano_pdf_mb',    '10',                                 'Tamano maximo de PDF en MB'),
('dias_aviso_vencimiento','30',                                'Dias antes del vencimiento para avisar'),
('correo_soporte',       'soporte@municipio.gob.mx',           'Correo de soporte tecnico'),
('version_sistema',      '1.0.0',                              'Version actual del sistema');

-- =============================================================
-- STORED PROCEDURE: Verificar documentos vencidos
-- Ejecutar como CRON cada dia para marcar vencidos
-- =============================================================
DELIMITER //
CREATE PROCEDURE sp_verificar_vencimientos()
BEGIN
    UPDATE documentos
    SET estatus = 'vencido',
        updated_at = NOW()
    WHERE estatus IN ('verificado', 'en_revision')
      AND fecha_vencimiento IS NOT NULL
      AND fecha_vencimiento < CURDATE();

    SELECT ROW_COUNT() AS documentos_vencidos;
END //
DELIMITER ;

-- =============================================================
-- STORED PROCEDURE: Resumen por contribuyente
-- =============================================================
DELIMITER //
CREATE PROCEDURE sp_resumen_contribuyente(IN p_contribuyente_id BIGINT)
BEGIN
    SELECT
        a.nombre AS area,
        COUNT(d.id) AS total_documentos,
        SUM(CASE WHEN d.estatus = 'verificado' THEN 1 ELSE 0 END) AS verificados,
        SUM(CASE WHEN d.estatus = 'en_revision' THEN 1 ELSE 0 END) AS en_revision,
        SUM(CASE WHEN d.estatus = 'vencido' THEN 1 ELSE 0 END) AS vencidos
    FROM areas a
    LEFT JOIN documentos d ON d.area_id = a.id AND d.contribuyente_id = p_contribuyente_id
    GROUP BY a.id, a.nombre
    ORDER BY a.id;
END //
DELIMITER ;

-- =============================================================
-- VIEW: vista de expediente completo
-- =============================================================
CREATE VIEW v_expediente_completo AS
SELECT
    c.id AS contribuyente_id,
    c.codigo,
    c.nombre_negocio,
    c.propietario,
    c.rfc,
    a.nombre AS area,
    a.clave AS area_clave,
    td.tramite,
    td.nombre AS requisito,
    td.orden,
    d.id AS documento_id,
    d.nombre_archivo,
    d.estatus,
    d.fecha_vencimiento,
    d.created_at AS fecha_subida,
    CONCAT(u.nombre, ' ', u.apellidos) AS subido_por_nombre,
    CASE
        WHEN d.id IS NULL THEN 'faltante'
        WHEN d.estatus = 'vencido' THEN 'vencido'
        WHEN d.estatus = 'en_revision' THEN 'en_revision'
        ELSE 'verificado'
    END AS estatus_real
FROM contribuyentes c
CROSS JOIN tipos_documento td
JOIN areas a ON td.area_id = a.id
LEFT JOIN documentos d ON d.contribuyente_id = c.id
    AND d.tipo_documento_id = td.id
    AND d.id = (
        SELECT MAX(d2.id)
        FROM documentos d2
        WHERE d2.contribuyente_id = c.id
          AND d2.tipo_documento_id = td.id
    )
LEFT JOIN users u ON d.subido_por = u.id
WHERE td.activo = 1 AND c.activo = 1
ORDER BY c.codigo, a.id, td.tramite, td.orden;

-- =============================================================
-- VIEW: tabla de verificacion resumida
-- =============================================================
CREATE VIEW v_verificacion_resumen AS
SELECT
    c.id AS contribuyente_id,
    c.codigo,
    c.nombre_negocio,
    c.propietario,
    a.nombre AS area,
    a.clave AS area_clave,
    COUNT(td.id) AS requisitos_totales,
    COUNT(d.id) AS documentos_subidos,
    SUM(CASE WHEN d.estatus = 'verificado' THEN 1 ELSE 0 END) AS verificados,
    SUM(CASE WHEN d.estatus = 'en_revision' THEN 1 ELSE 0 END) AS en_revision,
    SUM(CASE WHEN d.estatus = 'vencido' THEN 1 ELSE 0 END) AS vencidos,
    COUNT(td.id) - COUNT(d.id) AS faltantes,
    ROUND((SUM(CASE WHEN d.estatus = 'verificado' THEN 1 ELSE 0 END) / COUNT(td.id)) * 100, 1) AS porcentaje_completo
FROM contribuyentes c
CROSS JOIN tipos_documento td
JOIN areas a ON td.area_id = a.id
LEFT JOIN documentos d ON d.contribuyente_id = c.id
    AND d.tipo_documento_id = td.id
    AND d.id = (
        SELECT MAX(d2.id) FROM documentos d2
        WHERE d2.contribuyente_id = c.id AND d2.tipo_documento_id = td.id
    )
WHERE td.activo = 1 AND c.activo = 1
GROUP BY c.id, c.codigo, c.nombre_negocio, c.propietario, a.id, a.nombre, a.clave
ORDER BY c.codigo, a.id;


SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- FIN DEL SCRIPT
-- Para ejecutar:
--   mysql -u root -p < expediente_unico.sql
--
-- NOTA: Las contrasenas de los usuarios de ejemplo son hashes
-- placeholder. Al instalar Laravel y ejecutar los seeders,
-- se generaran hashes reales con bcrypt.
-- Credenciales de prueba:
--   admin      / admin123       -> Administrador
--   industria  / industria123   -> Industria y Comercio
--   desarrollo / desarrollo123  -> Desarrollo Urbano
--   proteccion / proteccion123  -> Proteccion Civil
-- =============================================================
