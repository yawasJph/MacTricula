CREATE DATABASE IF NOT EXISTS matricula_academica DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE matricula_academica;

CREATE TABLE programas_estudio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    estado TINYINT DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE personas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(8) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    correo VARCHAR(100),
    telefono VARCHAR(15),
    fecha_nacimiento DATE,
    sexo CHAR(1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_estudiante VARCHAR(20) NOT NULL UNIQUE,
    id_persona INT NOT NULL,
    id_programa INT NOT NULL,
    ciclo VARCHAR(10),
    estado TINYINT DEFAULT 1,
    FOREIGN KEY (id_persona) REFERENCES personas(id) ON DELETE CASCADE,
    FOREIGN KEY (id_programa) REFERENCES programas_estudio(id)
) ENGINE=InnoDB;

CREATE TABLE docentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_docente VARCHAR(20) NOT NULL UNIQUE,
    id_persona INT NOT NULL,
    especialidad VARCHAR(100),
    estado TINYINT DEFAULT 1,
    FOREIGN KEY (id_persona) REFERENCES personas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    id_persona INT,
    rol ENUM('admin', 'docente', 'estudiante') DEFAULT 'admin',
    estado TINYINT DEFAULT 1,
    FOREIGN KEY (id_persona) REFERENCES personas(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    creditos INT DEFAULT 0,
    horas_semanales INT DEFAULT 0,
    ciclo VARCHAR(10),
    id_programa INT,
    id_docente INT,
    vacantes INT DEFAULT 30,
    estado TINYINT DEFAULT 1,
    FOREIGN KEY (id_programa) REFERENCES programas_estudio(id),
    FOREIGN KEY (id_docente) REFERENCES docentes(id)
) ENGINE=InnoDB;

CREATE TABLE matriculas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_matricula VARCHAR(20) NOT NULL UNIQUE,
    id_estudiante INT NOT NULL,
    id_curso INT NOT NULL,
    periodo_academico VARCHAR(20),
    fecha_matricula DATE,
    estado ENUM('Matriculado', 'Retirado', 'Reserva') DEFAULT 'Matriculado',
    observaciones TEXT,
    FOREIGN KEY (id_estudiante) REFERENCES estudiantes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_curso) REFERENCES cursos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO programas_estudio (codigo, nombre) VALUES
('DSI', 'Desarrollo de Sistemas de Información'),
('ET', 'Enfermería Técnica'),
('IA', 'Industrias Alimentarias');

INSERT INTO personas (dni, nombres, apellidos, correo, telefono, fecha_nacimiento, sexo) VALUES
('12345678', 'Admin', 'Sistema', 'admin@sistema.edu', '999000000', '1990-01-01', 'M'),
('23456789', 'Carlos', 'Lopez Perez', 'carlos.lopez@email.com', '999111111', '1985-03-15', 'M'),
('34567890', 'Maria', 'Garcia Torres', 'maria.garcia@email.com', '999222222', '1988-07-20', 'F'),
('45678901', 'Jose', 'Martinez Ruiz', 'jose.martinez@email.com', '999333333', '1982-11-10', 'M'),
('56789012', 'Ana', 'Ramirez Castro', 'ana.ramirez@email.com', '999444444', '2004-05-25', 'F'),
('67890123', 'Pedro', 'Sanchez Vega', 'pedro.sanchez@email.com', '999555555', '2005-02-14', 'M'),
('78901234', 'Luis', 'Torres Rios', 'luis.torres@email.com', '999666666', '2003-09-30', 'M'),

-- Estudiantes DSI
('11111111', 'Lucia', 'Mendoza Rios', 'lucia.mendoza@email.com', '999777001', '2004-01-15', 'F'),
('22222222', 'Diego', 'Huaman Cusco', 'diego.huaman@email.com', '999777002', '2003-06-20', 'M'),
('33333333', 'Sofia', 'Quispe Mamani', 'sofia.quispe@email.com', '999777003', '2005-03-10', 'F'),
('44444444', 'Miguel', 'Puma Tito', 'miguel.puma@email.com', '999777004', '2004-09-05', 'M'),
('55555555', 'Valeria', 'Castro Rojas', 'valeria.castro@email.com', '999777005', '2003-11-18', 'F'),
('66666666', 'Gabriel', 'Flores Ayar', 'gabriel.flores@email.com', '999777006', '2005-07-22', 'M'),
('77777777', 'Camila', 'Ramos Paredes', 'camila.ramos@email.com', '999777007', '2004-04-30', 'F'),

-- Estudiantes Enfermería
('88888888', 'Mateo', 'Condori Huanca', 'mateo.condori@email.com', '999777008', '2003-08-14', 'M'),
('99999999', 'Ariana', 'Llamoca Torres', 'ariana.llamoca@email.com', '999777009', '2005-01-25', 'F'),
('10101010', 'Sebastian', 'Mamani Apaza', 'sebastian.mamani@email.com', '999777010', '2004-06-17', 'M'),
('11111112', 'Ximena', 'Vargas Luna', 'ximena.vargas@email.com', '999777011', '2003-12-03', 'F'),
('12121212', 'Fabian', 'Cardenas Rivas', 'fabian.cardenas@email.com', '999777012', '2005-10-11', 'M'),
('13131313', 'Isabella', 'Rojas Trelles', 'isabella.rojas@email.com', '999777013', '2004-02-28', 'F'),
('14141414', 'Benjamin', 'Muñoz Silva', 'benjamin.munoz@email.com', '999777014', '2003-05-19', 'M'),

-- Estudiantes Industrias Alimentarias
('15151515', 'Zoe', 'Ordoñez Vega', 'zoe.ordonez@email.com', '999777015', '2005-09-08', 'F'),
('16161616', 'Emiliano', 'Pinto Guerrero', 'emiliano.pinto@email.com', '999777016', '2004-07-12', 'M'),
('17171717', 'Mia', 'Beltran Rivas', 'mia.beltran@email.com', '999777017', '2003-04-21', 'F'),
('18181818', 'Santiago', 'Cuevas Marquez', 'santiago.cuevas@email.com', '999777018', '2005-11-30', 'M'),
('19191919', 'Emma', 'Delgado Paredes', 'emma.delgado@email.com', '999777019', '2004-08-16', 'F'),
('20202020', 'Nicolas', 'Soto Pereira', 'nicolas.soto@email.com', '999777020', '2003-02-09', 'M'),
('21212121', 'Bruno', 'Chavez Villanueva', 'bruno.chavez@email.com', '999777021', '2005-05-27', 'M');

INSERT INTO docentes (codigo_docente, id_persona, especialidad) VALUES
('DOC001', 2, 'Desarrollo de Sistemas'),
('DOC002', 3, 'Enfermería'),
('DOC003', 4, 'Industrias Alimentarias');

INSERT INTO estudiantes (codigo_estudiante, id_persona, id_programa, ciclo) VALUES
('EST001', 5, 1, 'III'),
('EST002', 6, 2, 'I'),
('EST003', 7, 3, 'V'),

('EST004', 8, 1, 'I'),
('EST005', 9, 1, 'II'),
('EST006', 10, 1, 'IV'),
('EST007', 11, 1, 'VI'),
('EST008', 12, 1, 'I'),
('EST009', 13, 1, 'III'),
('EST010', 14, 1, 'V'),

('EST011', 15, 2, 'II'),
('EST012', 16, 2, 'III'),
('EST013', 17, 2, 'IV'),
('EST014', 18, 2, 'VI'),
('EST015', 19, 2, 'I'),
('EST016', 20, 2, 'II'),
('EST017', 21, 2, 'V'),

('EST018', 22, 3, 'I'),
('EST019', 23, 3, 'II'),
('EST020', 24, 3, 'III'),
('EST021', 25, 3, 'IV'),
('EST022', 26, 3, 'VI'),
('EST023', 27, 3, 'I'),
('EST024', 28, 3, 'V');

INSERT INTO usuarios (usuario, password_hash, id_persona, rol) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'admin'),
('docente', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'docente'),
('docente2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 'docente'),
('docente3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 'docente'),
('estudiante', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 'estudiante'),
('estudiante2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 6, 'estudiante'),
('estudiante3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 7, 'estudiante'),

('estudiante4', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 8, 'estudiante'),
('estudiante5', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 9, 'estudiante'),
('estudiante6', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 10, 'estudiante'),
('estudiante7', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 11, 'estudiante'),
('estudiante8', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 12, 'estudiante'),
('estudiante9', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 13, 'estudiante'),
('estudiante10', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 14, 'estudiante'),
('estudiante11', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 15, 'estudiante'),
('estudiante12', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 16, 'estudiante'),
('estudiante13', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 17, 'estudiante'),
('estudiante14', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 18, 'estudiante'),
('estudiante15', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 19, 'estudiante'),
('estudiante16', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 20, 'estudiante'),
('estudiante17', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 21, 'estudiante'),
('estudiante18', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 22, 'estudiante'),
('estudiante19', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 23, 'estudiante'),
('estudiante20', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 24, 'estudiante'),
('estudiante21', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 25, 'estudiante'),
('estudiante22', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 26, 'estudiante'),
('estudiante23', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 27, 'estudiante'),
('estudiante24', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 28, 'estudiante');

-- =============================================
-- DESARROLLO DE SISTEMAS DE INFORMACIÓN (24 cursos)
-- =============================================
INSERT INTO cursos (codigo, nombre, creditos, horas_semanales, vacantes, ciclo, id_programa, id_docente) VALUES
('DSI01', 'Introducción a la Programación', 4, 6, 30, 'I', 1, 1),
('DSI02', 'Fundamentos de TI', 3, 4, 30, 'I', 1, 1),
('DSI03', 'Matemática Básica', 4, 5, 30, 'I', 1, 1),
('DSI04', 'Comunicación I', 3, 4, 30, 'I', 1, 1),

('DSI05', 'Programación I', 4, 6, 30, 'II', 1, 1),
('DSI06', 'Base de Datos I', 3, 4, 30, 'II', 1, 1),
('DSI07', 'Matemática Discreta', 4, 5, 30, 'II', 1, 1),
('DSI08', 'Comunicación II', 3, 4, 30, 'II', 1, 1),

('DSI09', 'Programación II', 4, 6, 30, 'III', 1, 1),
('DSI10', 'Base de Datos II', 3, 4, 30, 'III', 1, 1),
('DSI11', 'Estructura de Datos', 4, 5, 30, 'III', 1, 1),
('DSI12', 'Estadística', 3, 4, 30, 'III', 1, 1),

('DSI13', 'Desarrollo Web', 4, 6, 30, 'IV', 1, 1),
('DSI14', 'Ingeniería de Software', 3, 4, 30, 'IV', 1, 1),
('DSI15', 'Redes de Computadoras', 4, 5, 30, 'IV', 1, 1),
('DSI16', 'Investigación I', 3, 4, 30, 'IV', 1, 1),

('DSI17', 'Desarrollo Móvil', 4, 6, 30, 'V', 1, 1),
('DSI18', 'Sistemas de Información', 3, 4, 30, 'V', 1, 1),
('DSI19', 'Seguridad Informática', 4, 5, 30, 'V', 1, 1),
('DSI20', 'Investigación II', 3, 4, 30, 'V', 1, 1),

('DSI21', 'Proyecto de Tesis', 4, 6, 30, 'VI', 1, 1),
('DSI22', 'Gestión de Proyectos TI', 3, 4, 30, 'VI', 1, 1),
('DSI23', 'Inteligencia de Negocios', 4, 5, 30, 'VI', 1, 1),
('DSI24', 'Ética Profesional', 3, 4, 30, 'VI', 1, 1);

-- =============================================
-- ENFERMERÍA TÉCNICA (24 cursos)
-- =============================================
INSERT INTO cursos (codigo, nombre, creditos, horas_semanales, vacantes, ciclo, id_programa, id_docente) VALUES
('ET01', 'Anatomía Humana', 4, 6, 30, 'I', 2, 2),
('ET02', 'Biología General', 3, 4, 30, 'I', 2, 2),
('ET03', 'Matemática Básica', 4, 5, 30, 'I', 2, 2),
('ET04', 'Comunicación I', 3, 4, 30, 'I', 2, 2),

('ET05', 'Fisiología Humana', 4, 6, 30, 'II', 2, 2),
('ET06', 'Microbiología', 3, 4, 30, 'II', 2, 2),
('ET07', 'Química General', 4, 5, 30, 'II', 2, 2),
('ET08', 'Comunicación II', 3, 4, 30, 'II', 2, 2),

('ET09', 'Enfermería Básica', 4, 6, 30, 'III', 2, 2),
('ET10', 'Farmacología', 3, 4, 30, 'III', 2, 2),
('ET11', 'Nutrición', 4, 5, 30, 'III', 2, 2),
('ET12', 'Estadística', 3, 4, 30, 'III', 2, 2),

('ET13', 'Enfermería del Adulto', 4, 6, 30, 'IV', 2, 2),
('ET14', 'Cuidados Intensivos', 3, 4, 30, 'IV', 2, 2),
('ET15', 'Pediatría', 4, 5, 30, 'IV', 2, 2),
('ET16', 'Investigación I', 3, 4, 30, 'IV', 2, 2),

('ET17', 'Enfermería Materno Infantil', 4, 6, 30, 'V', 2, 2),
('ET18', 'Salud Pública', 3, 4, 30, 'V', 2, 2),
('ET19', 'Geriatría', 4, 5, 30, 'V', 2, 2),
('ET20', 'Investigación II', 3, 4, 30, 'V', 2, 2),

('ET21', 'Gestión en Salud', 4, 6, 30, 'VI', 2, 2),
('ET22', 'Emergencias Médicas', 3, 4, 30, 'VI', 2, 2),
('ET23', 'Ética Profesional', 4, 5, 30, 'VI', 2, 2),
('ET24', 'Proyecto de Tesis', 3, 4, 30, 'VI', 2, 2);

-- =============================================
-- INDUSTRIAS ALIMENTARIAS (24 cursos)
-- =============================================
INSERT INTO cursos (codigo, nombre, creditos, horas_semanales, vacantes, ciclo, id_programa, id_docente) VALUES
('IA01', 'Química General', 4, 6, 30, 'I', 3, 3),
('IA02', 'Biología General', 3, 4, 30, 'I', 3, 3),
('IA03', 'Matemática Básica', 4, 5, 30, 'I', 3, 3),
('IA04', 'Comunicación I', 3, 4, 30, 'I', 3, 3),

('IA05', 'Química Orgánica', 4, 6, 30, 'II', 3, 3),
('IA06', 'Microbiología', 3, 4, 30, 'II', 3, 3),
('IA07', 'Física General', 4, 5, 30, 'II', 3, 3),
('IA08', 'Comunicación II', 3, 4, 30, 'II', 3, 3),

('IA09', 'Química de Alimentos', 4, 6, 30, 'III', 3, 3),
('IA10', 'Procesos Industriales I', 3, 4, 30, 'III', 3, 3),
('IA11', 'Análisis Instrumental', 4, 5, 30, 'III', 3, 3),
('IA12', 'Estadística', 3, 4, 30, 'III', 3, 3),

('IA13', 'Tecnología de Alimentos', 4, 6, 30, 'IV', 3, 3),
('IA14', 'Procesos Industriales II', 3, 4, 30, 'IV', 3, 3),
('IA15', 'Control de Calidad', 4, 5, 30, 'IV', 3, 3),
('IA16', 'Investigación I', 3, 4, 30, 'IV', 3, 3),

('IA17', 'Conservación de Alimentos', 4, 6, 30, 'V', 3, 3),
('IA18', 'Gestión Ambiental', 3, 4, 30, 'V', 3, 3),
('IA19', 'Biotecnología', 4, 5, 30, 'V', 3, 3),
('IA20', 'Investigación II', 3, 4, 30, 'V', 3, 3),

('IA21', 'Gestión de Plantas', 4, 6, 30, 'VI', 3, 3),
('IA22', 'Legislación Alimentaria', 3, 4, 30, 'VI', 3, 3),
('IA23', 'Ética Profesional', 4, 5, 30, 'VI', 3, 3),
('IA24', 'Proyecto de Tesis', 3, 4, 30, 'VI', 3, 3);

-- =============================================
-- MATRÍCULAS DE PRUEBA
-- =============================================
-- EST001 (Ana, DSI, III ciclo) -> cursos del III ciclo de DSI
INSERT INTO matriculas (codigo_matricula, id_estudiante, id_curso, periodo_academico, fecha_matricula, estado) VALUES
('MAT001', 1, 9, '2025-I', '2025-03-01', 'Matriculado'),   -- DSI09 Programación II
('MAT002', 1, 10, '2025-I', '2025-03-01', 'Matriculado'),  -- DSI10 Base de Datos II
('MAT003', 1, 11, '2025-I', '2025-03-01', 'Matriculado'),  -- DSI11 Estructura de Datos
('MAT004', 1, 12, '2025-I', '2025-03-01', 'Matriculado');  -- DSI12 Estadística

-- EST002 (Pedro, Enfermería, I ciclo) -> cursos del I ciclo de ET
INSERT INTO matriculas (codigo_matricula, id_estudiante, id_curso, periodo_academico, fecha_matricula, estado) VALUES
('MAT005', 2, 25, '2025-I', '2025-03-02', 'Matriculado'),  -- ET01 Anatomía Humana
('MAT006', 2, 26, '2025-I', '2025-03-02', 'Matriculado'),  -- ET02 Biología General
('MAT007', 2, 27, '2025-I', '2025-03-02', 'Matriculado'),  -- ET03 Matemática Básica
('MAT008', 2, 28, '2025-I', '2025-03-02', 'Matriculado');  -- ET04 Comunicación I

-- EST003 (Luis, Industrias Alimentarias, V ciclo) -> cursos del V ciclo de IA (ids 65-68)
INSERT INTO matriculas (codigo_matricula, id_estudiante, id_curso, periodo_academico, fecha_matricula, estado) VALUES
('MAT009', 3, 65, '2025-I', '2025-03-03', 'Matriculado'),  -- IA17 Conservación de Alimentos
('MAT010', 3, 66, '2025-I', '2025-03-03', 'Reserva'),      -- IA18 Gestión Ambiental
('MAT011', 3, 67, '2025-I', '2025-03-03', 'Matriculado'),  -- IA19 Biotecnología
('MAT012', 3, 68, '2025-I', '2025-03-03', 'Matriculado');  -- IA20 Investigación II
