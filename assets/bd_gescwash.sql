CREATE DATABASE gescwash CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci ;

CREATE TABLE usuario (
  usuario_id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_tipo_id INT NOT NULL,             -- (Empleado, Cliente, Proveedor, Transportista.)
  usuario_tipo_identificacion INT NOT NULL,		-- 1:DNI, 2:RUC, 3:PASAPORTE, 
  usuario_documento VARCHAR(20) NOT NULL,  
  usuario_nombre_completo VARCHAR(100) NOT NULL,
  usuario_direccion TEXT,
  usuario VARCHAR(50) UNIQUE,
  usuario_fecha_ingreso DATE,
  usuario_rol_id INT NOT NULL,
  usuario_email VARCHAR(100),
  usuario_telefono VARCHAR(20),
  usuario_movil VARCHAR(20) NOT NULL,
  usuario_fecha_nacimiento DATE, 
  usuario_estado TINYINT DEFAULT 1,         -- 1: activo, 0: inactivo
  usuario_password VARCHAR(255) NOT NULL,
  usuario_codigo_especial VARCHAR(20) DEFAULT NULL,
  usuario_sucursal_id INT NOT NULL,
  usuario_password_plana VARCHAR(50) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  CONSTRAINT fk_tipo_identificacion FOREIGN KEY (usuario_tipo_identificacion)
    REFERENCES tipo_identificacion(tipo_ident_id),

  CONSTRAINT fk_tipo_usuario FOREIGN KEY (usuario_tipo_id)
    REFERENCES tipo_usuario(tipo_usuario_id),

  CONSTRAINT fk_rol_usuario FOREIGN KEY (usuario_rol_id)
    REFERENCES rol_empleado(rol_id),

  CONSTRAINT fk_sucursal FOREIGN KEY (usuario_sucursal_id)
    REFERENCES sucursal(sucursal_id)
)Engine=InnoDB;

CREATE TABLE tipo_identificacion (
  tipo_ident_id INT AUTO_INCREMENT PRIMARY KEY,
  tipo_ident_nombre VARCHAR(50) NOT NULL,         -- Ej: 'DNI', 'RUC', 'Pasaporte'
  tipo_ident_abreviatura VARCHAR(10) NOT NULL,    -- Ej: 'DNI', 'RUC', 'PASS'
  tipo_ident_descripcion TEXT NULL DEFAULT NULL
)Engine=InnoDB;

CREATE TABLE tipo_usuario (
  tipo_usuario_id INT AUTO_INCREMENT PRIMARY KEY,
  tipo_usuario_nombre VARCHAR(50) NOT NULL,             -- Ej: 'Empleado', 'Cliente', 'Proveedor', 'Transportista'
  tipo_usuario_descripcion TEXT NULL DEFAULT NULL
)Engine=InnoDB;

CREATE TABLE rol_empleado (
  rol_id INT AUTO_INCREMENT PRIMARY KEY,
  rol_nombre VARCHAR(50) NOT NULL,              -- Ej: 'Gerente General', 'Gerente Comercial', 
  rol_descripcion TEXT NULL DEFAULT NULL		-- 'Administrador', 'Vendedor', 'Cobrador', 
)Engine=InnoDB;									-- Administrador de Software, Admin. Activador de Software

CREATE TABLE otros_por_definir (
  usuario_departamento VARCHAR(50),
  usuario_provincia VARCHAR(50),
  usuario_distrito VARCHAR(50),
  usuario_latitud DECIMAL(10,8),
  usuario_longitud DECIMAL(11,8),
  usuario_foto VARCHAR(255),
  usuario_fecha_salida DATE,
  usuario_domicilio_fiscal TEXT,
  usuario_ruc VARCHAR(15)                  -- Solo si es cliente o proveedor
)Engine=InnoDB;

CREATE TABLE admin_sistema (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  admin_nombre_completo VARCHAR(100) NOT NULL,
  admin_usuario VARCHAR(50) NOT NULL,
  admin_fecha_nacimiento DATE NOT NULL,
  admin_password VARCHAR(255) NOT NULL,
  admin_tipo_ident_id INT NOT NULL,
  admin_tipo_ident_nombre VARCHAR(20) NOT NULL,
  admin_valor_ident varchar(20) NOT NULL,
  admin_codigo_especial VARCHAR(20) UNIQUE,
  admin_email VARCHAR(100) NOT NULL,
  admin_telefono VARCHAR(20),
  admin_movil VARCHAR(20) NOT NULL,
  admin_sucursal VARCHAR(100) NOT NULL,  
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)Engine=InnoDB;

CREATE TABLE claves_licencia (
  id INT AUTO_INCREMENT PRIMARY KEY,
  clave_activacion VARCHAR(100) UNIQUE NOT NULL,   -- usada para prueba londres1596
  clave_estado ENUM('pendiente', 'usada', 'revocada') DEFAULT 'pendiente',
  clave_sucursal VARCHAR(100),
  clave_emitida_por VARCHAR(100),
  clave_fecha_emision DATETIME DEFAULT CURRENT_TIMESTAMP,
  clave_fecha_uso DATETIME NULL,
  clave_observaciones TEXT
)Engine=InnoDB;

CREATE TABLE bitacora_sesiones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT DEFAULT NULL,                -- ID del usuario/administrador
  usuario_nombre VARCHAR(100),                -- Nombre en sesión
  tipo_usuario VARCHAR(50),
  ip_acceso VARCHAR(45),                      -- IPv4 o IPv6
  navegador TEXT,                             -- User Agent del navegador
  evento ENUM('login', 'logout'),             -- Tipo de evento
  fecha_login DATETIME DEFAULT NULL,
  fecha_logout DATETIME DEFAULT NULL
)Engine=InnoDB;

CREATE TABLE sucursal (
	sucursal_id INT AUTO_INCREMENT PRIMARY KEY,
    sucursal_nombre VARCHAR(150) NOT NULL,
    sucursal_direccion VARCHAR(250)    
)Engine=InnoDB;

-- TABLAS CON VALORES PRE CARGADOS  
INSERT INTO claves_licencia (clave_activacion, clave_estado, clave_sucursal, clave_emitida_por, clave_fecha_emision, clave_observaciones)
VALUES ('$2y$10$thulVD2FVhwS8P.4TzMWzeN464g/FDvsCbe9C/YeZqR5G7D8kXdxS', 'pendiente', 'Lima', 'Jesús Chuye', '2025-05-05 15:30:00', 'Clave para pruebas locales');

INSERT INTO claves_licencia (clave_activacion, clave_estado, clave_sucursal, clave_emitida_por, clave_fecha_emision, clave_observaciones)
VALUES ('$2y$12$aOVKZUfLmEWX85dajpFxUujO5R1c9/h3Bpq3zRx/rGy9He.75ZV4S', 'pendiente', 'Lima', 'Eric Jesus Ch.', '2025-07-25 18:00:00', 'Clave legible GESCWASH-02-2025-08-06-PIURA');

INSERT INTO tipo_identificacion(tipo_ident_nombre, tipo_ident_abreviatura, descripcion)
VALUES ('DNI', 'DNI', 'Documento Nacional de Identidad');
INSERT INTO tipo_identificacion(tipo_ident_nombre, tipo_ident_abreviatura, descripcion)
VALUES ('RUC', 'RUC', 'Registro Unico de Contribuyente');
INSERT INTO tipo_identificacion(tipo_ident_nombre, tipo_ident_abreviatura, descripcion)
VALUES ('PASAPORTE', 'PASSP', 'Identificador de ciudadania extranjera');  -- Total: 3 registros

-- PROBAR SI FUNCIONA ASÍ:
INSERT INTO tipo_identificacion(tipo_ident_nombre, tipo_ident_abreviatura, descripcion)
VALUES ('DNI', 'DNI', 'Documento Nacional de Identidad'),
	   ('RUC', 'RUC', 'Registro Unico de Contribuyente'),
       ('PASAPORTE', 'PASSP', 'Identificador de ciudadania extranjera');

INSERT INTO tipo_usuario(tipo_usuario_nombre, tipo_usuario_descripcion)
VALUES  ('Empleado', 'Empleado en Planilla'),
		('Cliente', 'Cliente Fijo'),
		('Ejecutivo', 'Miembro del Directorio'),
		('Informático', 'Operador de Sistema');						-- Total: 4 registros

INSERT INTO rol_empleado(nombre_rol, descripcion)
VALUES ('Gerente General', 'Sin acceso a Configuraciones'),
	   ('Gerente Comercial', 'Acceso a Modulos de Gestion Comercial'),
       ('Administrador', 'Accede a funciones Intermedias'),
       ('Vendedor', 'Acceso a Modulos de Gestion Comercial'),
	   ('Cobrador', 'Acceso a Modulos de Gestion Comercial'),
	   ('Administrador de Software', 'Acceso total del Sistema'),
       ('Admin. Activador de Software', 'Acceso total del Sistema');    -- Total: 7 registros

-- codigo de ejemplo para ver cuantas veces se repiten campos null
SELECT usuario	, COUNT(*) AS veces 
FROM usuario 
GROUP BY usuario 
HAVING veces > 1 OR usuario IS NULL;

-- Modificaciones importantes que se hiceron
ALTER TABLE usuario ADD COLUMN usuario VARCHAR(50) NOT NULL AFTER usuario_documento;
ALTER TABLE usuario ADD UNIQUE(usuario);
ALTER TABLE usuario ADD COLUMN usuario_password VARCHAR(255) NOT NULL AFTER usuario_email;
ALTER TABLE usuario ADD COLUMN usuario_codigo_especial VARCHAR(20) DEFAULT NULL AFTER usuario_password;
ALTER TABLE usuario ADD COLUMN usuario_fecha_nacimiento DATE AFTER usuario_estado;
ALTER TABLE usuario ADD COLUMN usuario_sucursal_id INT NOT NULL;
ALTER TABLE usuario ADD COLUMN usuario_password_plana VARCHAR(50) NOT NULL;

ALTER TABLE usuario 
ADD COLUMN usuario VARCHAR(50) NOT NULL UNIQUE AFTER usuario_documento,
ADD COLUMN usuario_password VARCHAR(255) NOT NULL AFTER usuario_email,
ADD COLUMN usuario_codigo_especial VARCHAR(20) DEFAULT NULL AFTER usuario_password;

UPDATE tipo_usuario SET nombre_tipo = 'Empleado';

ALTER TABLE `gescwash`.`rol_empleado` 
CHANGE COLUMN `nombre_rol` `rol_nombre` VARCHAR(50) NOT NULL,
CHANGE COLUMN `descripcion` `rol_descripcion` TEXT NULL DEFAULT NULL ;

ALTER TABLE admin_sistema
ADD COLUMN admin_tipo_ident_id INT AFTER admin_password,
ADD COLUMN admin_tipo_ident_nombre VARCHAR(20) NOT NULL AFTER admin_tipo_ident_id,
ADD COLUMN admin_valor_ident varchar(20) NOT NULL AFTER admin_tipo_ident_nombre,  
ADD COLUMN admin_email VARCHAR(100) NOT NULL AFTER admin_codigo_especial,
ADD COLUMN admin_telefono VARCHAR(20) NOT NULL AFTER admin_email,
ADD COLUMN admin_movil VARCHAR(20) NOT NULL AFTER admin_telefono;

ALTER TABLE admin_sistema ADD COLUMN admin_fecha_nacimiento DATE AFTER admin_password;

ALTER TABLE bitacora_sesiones 
MODIFY COLUMN tipo_usuario VARCHAR(50);

-- Eliminación de campos
ALTER TABLE usuario
  DROP COLUMN usuario_departamento,
  DROP COLUMN usuario_provincia,
  DROP COLUMN usuario_distrito,
  DROP COLUMN usuario_latitud,
  DROP COLUMN usuario_longitud,
  DROP COLUMN usuario_foto,
  DROP COLUMN usuario_fecha_salida;

/*Agregar indice secundario*/
ALTER TABLE usuario add index(usuario_sucursal_id);

/*Ekiminar indice secundario*/
DROP INDEX usuario_sucursal_id 	ON usuarios;

ALTER TABLE usuario
  ADD CONSTRAINT fk_sucursal FOREIGN KEY (usuario_sucursal_id) REFERENCES sucursal (sucursal_id) ON DELETE CASCADE ON UPDATE CASCADE;  
COMMIT;

select * from admin_sistema;
select * from claves_licencia;
select * from usuario;
select * from bitacora_sesiones;
select * from tipo_identificacion;
select * from tipo_usuario;
select * from rol_empleado;
select * from sucursal;

DELETE from admin_sistema;
DELETE from usuario WHERE usuario_id = 13;

SELECT u.usuario_id, u.usuario_nombre_completo, u.usuario_codigo_especial, u.usuario_telefono, u.usuario_movil,
        tu.tipo_usuario_nombre AS tipo_usuario, r.rol_nombre AS rol
        FROM usuario u
        JOIN tipos_usuario tu ON u.usuario_tipo_id = tu.tipo_usuario_id
        LEFT JOIN rol_empleado r ON u.usuario_rol_id = r.rol_id
        ORDER BY u.usuario_id DESC;

SELECT u.usuario_id, u.usuario_nombre_completo, u.usuario_codigo_especial, u.usuario_telefono, u.usuario_movil,
        tu.tipo_usuario_nombre AS tipo_usuario, r.rol_nombre AS rol
        FROM usuario u
        JOIN tipos_usuario tu ON u.usuario_tipo_id = tu.tipo_usuario_id
        LEFT JOIN rol_empleado r ON u.usuario_rol_id = r.rol_id
        WHERE usuario_codigo_especial = 'EJCV-PIU-25072520';