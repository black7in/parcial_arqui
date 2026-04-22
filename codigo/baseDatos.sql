CREATE DATABASE IF NOT EXISTS parcialarqui
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE parcialarqui;

-- ============================================================
--  TABLA: usuario
--  Almacena todos los usuarios del sistema (estudiantes y
--  administradores). El campo rol controla los permisos.
-- ============================================================
CREATE TABLE usuario (
    id            INT          NOT NULL AUTO_INCREMENT,
    nombre        VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL,
    contacto      VARCHAR(20)  NULL     COMMENT 'Número de WhatsApp del usuario',
    password      VARCHAR(255) NOT NULL,
    rol           ENUM('estudiante','administrador') NOT NULL DEFAULT 'estudiante',
    estado        ENUM('activo','inactivo')          NOT NULL DEFAULT 'activo',
    fechaRegistro DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_usuario       PRIMARY KEY (id),
    CONSTRAINT uq_usuario_email UNIQUE (email)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  TABLA: materia
--  Catalogo global de materias gestionado por el administrador.
--  La sigla identifica de forma unica cada materia.
-- ============================================================
CREATE TABLE materia (
    id     INT          NOT NULL AUTO_INCREMENT,
    sigla  VARCHAR(20)  NOT NULL,
    nombre VARCHAR(100) NOT NULL,

    CONSTRAINT pk_materia       PRIMARY KEY (id),
    CONSTRAINT uq_materia_sigla UNIQUE (sigla)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  TABLA: oferta
--  Publicaciones de auxiliatura creadas por estudiantes.
--  Un estudiante solo puede tener una oferta por materia.
--  Soporta modalidad personal y/o grupal.
--  La coordinacion de horario se realiza fuera del sistema.
-- ============================================================
CREATE TABLE oferta (
    id             INT          NOT NULL AUTO_INCREMENT,
    usuario_id     INT          NOT NULL,
    materia_id     INT          NOT NULL,
    descripcion    TEXT         NOT NULL,
    precioPersonal DECIMAL(8,2) NULL     COMMENT 'Precio sesion individual en Bs.',
    precioGrupal   DECIMAL(8,2) NULL     COMMENT 'Precio por persona en sesion grupal en Bs.',
    maxPersonas    INT          NULL     COMMENT 'Limite de personas en modalidad grupal',
    estado         ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',

    CONSTRAINT pk_oferta                 PRIMARY KEY (id),
    CONSTRAINT fk_oferta_usuario         FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE CASCADE,
    CONSTRAINT fk_oferta_materia         FOREIGN KEY (materia_id) REFERENCES materia(id) ON DELETE RESTRICT,
    CONSTRAINT uq_oferta_usuario_materia UNIQUE (usuario_id, materia_id),
    CONSTRAINT chk_oferta_precio         CHECK (precioPersonal IS NOT NULL OR precioGrupal IS NOT NULL)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  TABLA: link_calificacion
--  Enlace unico generado por el oferente para solicitar
--  una valoracion al demandante. Expira a los 7 dias.
-- ============================================================
CREATE TABLE link_calificacion (
    id          INT          NOT NULL AUTO_INCREMENT,
    usuario_id  INT          NOT NULL COMMENT 'Oferente que genera el link',
    token       VARCHAR(255) NOT NULL,
    fechaExpira DATETIME     NOT NULL,
    usado       TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '0=pendiente 1=usado',

    CONSTRAINT pk_link_calificacion PRIMARY KEY (id),
    CONSTRAINT fk_link_usuario      FOREIGN KEY (usuario_id) REFERENCES usuario(id) ON DELETE CASCADE,
    CONSTRAINT uq_link_token        UNIQUE (token)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  TABLA: calificacion
--  Valoracion registrada por el demandante al usar el link.
--  Relacion 1:1 con link_calificacion (UNIQUE en link_id).
-- ============================================================
CREATE TABLE calificacion (
    id         INT      NOT NULL AUTO_INCREMENT,
    link_id    INT      NOT NULL COMMENT 'Link usado para generar esta calificacion',
    puntaje    INT      NOT NULL,
    comentario TEXT     NULL,
    fecha      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_calificacion      PRIMARY KEY (id),
    CONSTRAINT fk_calificacion_link FOREIGN KEY (link_id) REFERENCES link_calificacion(id) ON DELETE CASCADE,
    CONSTRAINT uq_calificacion_link UNIQUE (link_id),
    CONSTRAINT chk_puntaje          CHECK (puntaje BETWEEN 1 AND 5)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  TABLA: denuncia
--  Clase asociativa de la relacion recursiva de Usuario.
--  Un usuario (denunciante) denuncia a otro (denunciado).
--  Ambas FK apuntan a la misma tabla usuario.
-- ============================================================
CREATE TABLE denuncia (
    id             INT          NOT NULL AUTO_INCREMENT,
    denunciante_id INT          NOT NULL COMMENT 'Usuario que realiza la denuncia',
    denunciado_id  INT          NOT NULL COMMENT 'Usuario que recibe la denuncia',
    motivo         VARCHAR(200) NOT NULL,
    descripcion    TEXT         NOT NULL,
    estado         ENUM('pendiente','desestimada','sancionada') NOT NULL DEFAULT 'pendiente',
    fecha          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_denuncia             PRIMARY KEY (id),
    CONSTRAINT fk_denuncia_denunciante FOREIGN KEY (denunciante_id) REFERENCES usuario(id) ON DELETE CASCADE,
    CONSTRAINT fk_denuncia_denunciado  FOREIGN KEY (denunciado_id)  REFERENCES usuario(id) ON DELETE CASCADE,
    CONSTRAINT chk_denuncia_self       CHECK (denunciante_id <> denunciado_id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  INDICES para optimizar consultas frecuentes
-- ============================================================

-- Buscar ofertas por materia
CREATE INDEX idx_oferta_materia      ON oferta (materia_id);

-- Buscar ofertas activas de un usuario
CREATE INDEX idx_oferta_usuario      ON oferta (usuario_id, estado);

-- Buscar links no usados de un oferente
CREATE INDEX idx_link_usuario        ON link_calificacion (usuario_id, usado);

-- Buscar denuncias por denunciado
CREATE INDEX idx_denuncia_denunciado ON denuncia (denunciado_id, estado);

-- Buscar denuncias pendientes
CREATE INDEX idx_denuncia_estado     ON denuncia (estado);


-- ============================================================
--  DATOS SEMILLA: administrador por defecto
-- ============================================================
INSERT INTO usuario (nombre, email, password, rol, estado)
VALUES (
    'Administrador',
    'admin@parcialarqui.com',
    '$2y$10$placeholder_hash_bcrypt',
    'administrador',
    'activo'
);


-- ============================================================
--  DATOS SEMILLA: materias iniciales
-- ============================================================
INSERT INTO materia (sigla, nombre) VALUES
('INF-101', 'Programacion I'),
('INF-102', 'Programacion II'),
('INF-201', 'Base de Datos I'),
('INF-202', 'Base de Datos II'),
('INF-103', 'Estructura de Datos'),
('INF-301', 'Ingenieria de Software'),
('INF-302', 'Redes de Computadoras'),
('INF-401', 'Sistemas Operativos'),
('MAT-101', 'Calculo I'),
('MAT-102', 'Calculo II'),
('MAT-201', 'Algebra Lineal'),
('MAT-301', 'Estadistica'),
('FIS-101', 'Fisica I'),
('FIS-102', 'Fisica II'),
('ADM-101', 'Contabilidad I');