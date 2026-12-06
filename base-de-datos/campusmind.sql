CREATE DATABASE IF NOT EXISTS campusmind;
USE campusmind;

-- Usuarios de los tres roles: estudiante, profesional y administrador
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellidos VARCHAR(80) NOT NULL,
    seudonimo VARCHAR(30) NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('estudiante', 'profesional', 'administrador') NOT NULL DEFAULT 'estudiante',
    carne VARCHAR(20) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_ingreso DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos extra de los usuarios con rol profesional
CREATE TABLE IF NOT EXISTS profesionales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL UNIQUE,
    area ENUM('psicologia', 'orientacion') NOT NULL,
    especialidad VARCHAR(80) NOT NULL,
    colegiado VARCHAR(20) NOT NULL UNIQUE,
    modalidad ENUM('presencial', 'virtual', 'ambas') NOT NULL DEFAULT 'ambas',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Códigos temporales para recuperar la contraseña
CREATE TABLE IF NOT EXISTS recuperaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    expira DATETIME NOT NULL,
    usado TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Check-in diario: ánimo y estrés del 1 al 5, uno por día por estudiante
CREATE TABLE IF NOT EXISTS checkins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    animo TINYINT NOT NULL,
    estres TINYINT NOT NULL,
    nota VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (usuario_id, fecha),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Calendario académico: exámenes y entregas del estudiante
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    curso VARCHAR(80) NULL,
    tipo ENUM('examen', 'entrega', 'otro') NOT NULL,
    fecha DATE NOT NULL,
    descripcion VARCHAR(300) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Recursos de autocuidado (solo los publicados los ven los estudiantes)
CREATE TABLE IF NOT EXISTS recursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    descripcion VARCHAR(200) NOT NULL,
    contenido TEXT NULL,
    url VARCHAR(255) NULL,
    categoria ENUM('respiracion', 'estres', 'sueno', 'tiempo') NOT NULL,
    formato ENUM('articulo', 'audio', 'video', 'ejercicio') NOT NULL,
    duracion INT NOT NULL DEFAULT 5,
    publicado TINYINT(1) NOT NULL DEFAULT 0,
    consultas INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Recursos que cada estudiante marcó como favoritos
CREATE TABLE IF NOT EXISTS favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    recurso_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (usuario_id, recurso_id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (recurso_id) REFERENCES recursos(id) ON DELETE CASCADE
);

-- Citas entre un estudiante y un profesional
-- Si el estudiante pide otro horario, el estado pasa a 'reprogramar'
-- y el horario que pide queda en fecha_propuesta
CREATE TABLE IF NOT EXISTS citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    profesional_id INT NOT NULL,
    fecha_hora DATETIME NOT NULL,
    modalidad ENUM('presencial', 'virtual') NOT NULL DEFAULT 'presencial',
    motivo VARCHAR(300) NULL,
    estado ENUM('pendiente', 'confirmada', 'reprogramar', 'rechazada', 'cancelada', 'atendida') NOT NULL DEFAULT 'pendiente',
    fecha_propuesta DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (profesional_id) REFERENCES profesionales(id) ON DELETE CASCADE
);

-- Estudiantes que atiende cada profesional y lo que el estudiante decidió compartir
CREATE TABLE IF NOT EXISTS seguimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    profesional_id INT NOT NULL,
    estado ENUM('estable', 'atencion', 'cerrado') NOT NULL DEFAULT 'estable',
    comparte_animo TINYINT(1) NOT NULL DEFAULT 0,
    comparte_calendario TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (estudiante_id, profesional_id),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (profesional_id) REFERENCES profesionales(id) ON DELETE CASCADE
);

-- Notas que escribe el profesional después de cada sesión
CREATE TABLE IF NOT EXISTS notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seguimiento_id INT NOT NULL,
    cita_id INT NULL,
    texto TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seguimiento_id) REFERENCES seguimientos(id) ON DELETE CASCADE,
    FOREIGN KEY (cita_id) REFERENCES citas(id) ON DELETE SET NULL
);


-- Datos de prueba
-- Los usuarios por defecto son:
--   j.vega@campusmind.cr          (administrador)
--   g.duarte@campusmind.cr        (profesional)
--   j.rojas@campusmind.cr         (profesional)
--   edwin.miranda@ufide.ac.cr     (estudiante)
--   keylin.lacayo@ufide.ac.cr     (estudiante)
--   pablo.duran@ufide.ac.cr       (estudiante)
-- La contraseña por defecto de todos es Prueba2026!
-- Estos INSERT son para una base recién creada: si ya se corrieron,
-- borre la base (DROP DATABASE campusmind;) antes de volver a correr el script.
INSERT INTO usuarios (nombre, apellidos, seudonimo, correo, password, rol, carne) VALUES
('Juan Carlos', 'Vega Esquivel', NULL, 'j.vega@campusmind.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'administrador', NULL),
('Gabriel', 'Duarte Sanchez', NULL, 'g.duarte@campusmind.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'profesional', NULL),
('Juan Diego', 'Rojas Campos', NULL, 'j.rojas@campusmind.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'profesional', NULL),
('Edwin', 'Miranda Arroyo', 'Sol', 'edwin.miranda@ufide.ac.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'estudiante', 'FI2301'),
('Keylin', 'Lacayo Casasola', NULL, 'keylin.lacayo@ufide.ac.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'estudiante', 'FI2245'),
('Pablo', 'Duran Hidalgo', NULL, 'pablo.duran@ufide.ac.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'estudiante', 'FI2412');

-- Profesional 1 = Gabriel (usuario 2), profesional 2 = Juan Diego (usuario 3)
INSERT INTO profesionales (usuario_id, area, especialidad, colegiado, modalidad) VALUES
(2, 'psicologia', 'Psicología clínica', '08412', 'ambas'),
(3, 'orientacion', 'Orientación académica', '05530', 'presencial');

INSERT INTO recursos (titulo, descripcion, contenido, categoria, formato, duracion, publicado, consultas) VALUES
('Respiración 4-7-8', 'Para calmarse en menos de dos minutos', 'Inhale por la nariz contando 4, sostenga el aire contando 7 y exhale por la boca contando 8. Repita 4 veces.', 'respiracion', 'ejercicio', 2, 1, 412),
('Higiene del sueño en época de exámenes', 'Hábitos para dormir mejor sin dejar de estudiar', 'Mantenga un horario fijo para dormir, evite pantallas 30 minutos antes y no estudie en la cama.', 'sueno', 'articulo', 6, 1, 287),
('Técnica Pomodoro', 'Estudiar en bloques cortos con descansos', 'Trabaje 25 minutos sin interrupciones y descanse 5. Cada 4 bloques tome un descanso largo.', 'tiempo', 'articulo', 4, 1, 198),
('Escaneo corporal', 'Audio guiado para soltar la tensión', NULL, 'estres', 'audio', 10, 0, 0);

INSERT INTO favoritos (usuario_id, recurso_id) VALUES
(4, 1),
(4, 2),
(5, 3);

INSERT INTO checkins (usuario_id, fecha, animo, estres, nota) VALUES
(4, CURDATE() - INTERVAL 13 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 12 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 11 DAY, 3, 3, 'Mucha tarea acumulada'),
(4, CURDATE() - INTERVAL 10 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 9 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 8 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 7 DAY, 4, 2, 'Buen fin de semana'),
(4, CURDATE() - INTERVAL 6 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 5 DAY, 3, 4, NULL),
(4, CURDATE() - INTERVAL 4 DAY, 3, 4, 'Empiezan los parciales'),
(4, CURDATE() - INTERVAL 3 DAY, 2, 5, 'No dormí bien'),
(4, CURDATE() - INTERVAL 2 DAY, 2, 5, NULL),
(4, CURDATE() - INTERVAL 1 DAY, 1, 5, 'Parcial de cálculo mañana'),
(4, CURDATE(), 2, 4, NULL),
(5, CURDATE() - INTERVAL 2 DAY, 4, 2, NULL),
(5, CURDATE() - INTERVAL 1 DAY, 4, 3, NULL),
(5, CURDATE(), 5, 1, 'Terminé el proyecto');

INSERT INTO eventos (usuario_id, titulo, curso, tipo, fecha) VALUES
(4, 'Parcial de Cálculo', 'Cálculo I', 'examen', CURDATE() + INTERVAL 1 DAY),
(4, 'Entrega del proyecto final', 'Ambiente Web', 'entrega', CURDATE() + INTERVAL 10 DAY),
(5, 'Examen de Estructuras', 'Estructuras de Datos', 'examen', CURDATE() + INTERVAL 4 DAY);

INSERT INTO citas (estudiante_id, profesional_id, fecha_hora, modalidad, motivo, estado, fecha_propuesta) VALUES
(4, 1, CONCAT(CURDATE() - INTERVAL 7 DAY, ' 11:00:00'), 'virtual', 'Me cuesta dormir desde los parciales.', 'atendida', NULL),
(4, 1, CONCAT(CURDATE() + INTERVAL 2 DAY, ' 11:00:00'), 'presencial', 'Seguimiento de la semana.', 'confirmada', NULL),
(5, 1, CONCAT(CURDATE() + INTERVAL 1 DAY, ' 08:00:00'), 'presencial', NULL, 'confirmada', NULL),
(6, 1, CONCAT(CURDATE() + INTERVAL 3 DAY, ' 14:00:00'), 'virtual', 'Tengo parcial el jueves y no estoy durmiendo bien.', 'pendiente', NULL),
(5, 2, CONCAT(CURDATE() + INTERVAL 2 DAY, ' 10:00:00'), 'presencial', 'Quisiera hablar de cómo organizarme este cuatrimestre.', 'reprogramar', CONCAT(CURDATE() + INTERVAL 4 DAY, ' 10:30:00'));

INSERT INTO seguimientos (estudiante_id, profesional_id, estado, comparte_animo, comparte_calendario) VALUES
(4, 1, 'atencion', 1, 1),
(5, 1, 'estable', 1, 0);

INSERT INTO notas (seguimiento_id, cita_id, texto) VALUES
(1, 1, 'Refiere dificultad para conciliar el sueño desde la semana de parciales. Se trabajó higiene del sueño y se acordó registrar cuántas horas duerme.'),
(1, NULL, 'Se organizaron las fechas de entrega del mes con ayuda del calendario. Se siente con menos carga al tenerlo por escrito.');
