CREATE DATABASE IF NOT EXISTS campusmind;
USE campusmind;

-- Usuarios de los tres roles: estudiante, profesional y administrador
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellidos VARCHAR(80) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('estudiante', 'profesional', 'administrador') NOT NULL DEFAULT 'estudiante',
    -- Se genera solo al crear la cuenta: FI001 estudiantes, PR001 profesionales, AD001 administración
    carne VARCHAR(20) NULL UNIQUE,
    carrera VARCHAR(80) NULL,
    -- Opcional, lo elige la persona en Mi perfil: 'él', 'ella' o 'elle'
    pronombres VARCHAR(10) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    fecha_desactivacion DATETIME NULL,
    ultimo_ingreso DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos extra de los usuarios con rol profesional, con su horario de atención
CREATE TABLE IF NOT EXISTS profesionales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL UNIQUE,
    area ENUM('psicologia', 'orientacion') NOT NULL,
    especialidad VARCHAR(80) NOT NULL,
    colegiado VARCHAR(20) NOT NULL UNIQUE,
    modalidad ENUM('presencial', 'virtual', 'ambas') NOT NULL DEFAULT 'ambas',
    hora_inicio TIME NOT NULL DEFAULT '08:00:00',
    hora_fin TIME NOT NULL DEFAULT '16:00:00',
    almuerzo_inicio TIME NOT NULL DEFAULT '12:00:00',
    almuerzo_fin TIME NOT NULL DEFAULT '13:00:00',
    duracion_cita INT NOT NULL DEFAULT 45,
    cupo_semanal INT NOT NULL DEFAULT 30,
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

-- Cuatrimestres: sirven para contar las semanas ("Semana 10 del cuatrimestre")
CREATE TABLE IF NOT EXISTS cuatrimestres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Semanas de parciales de cada cuatrimestre
CREATE TABLE IF NOT EXISTS evaluaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cuatrimestre_id INT NOT NULL,
    nombre VARCHAR(60) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cuatrimestre_id) REFERENCES cuatrimestres(id) ON DELETE CASCADE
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

-- Categorías de los recursos de autocuidado
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Recursos de autocuidado (solo los publicados los ven los estudiantes)
CREATE TABLE IF NOT EXISTS recursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    usuario_id INT NULL,
    titulo VARCHAR(120) NOT NULL,
    descripcion VARCHAR(200) NOT NULL,
    contenido TEXT NULL,
    url VARCHAR(255) NULL,
    formato ENUM('articulo', 'audio', 'video', 'ejercicio') NOT NULL,
    duracion INT NOT NULL DEFAULT 5,
    publicado TINYINT(1) NOT NULL DEFAULT 0,
    consultas INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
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
    lugar VARCHAR(60) NULL,
    motivo VARCHAR(300) NULL,
    estado ENUM('pendiente', 'confirmada', 'reprogramar', 'rechazada', 'cancelada', 'atendida') NOT NULL DEFAULT 'pendiente',
    fecha_propuesta DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (profesional_id) REFERENCES profesionales(id) ON DELETE CASCADE
);

-- Horarios que el profesional bloquea en su agenda (reuniones, capacitaciones, etc.)
CREATE TABLE IF NOT EXISTS bloqueos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    profesional_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    motivo VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (profesional_id) REFERENCES profesionales(id) ON DELETE CASCADE
);

-- Estudiantes que atiende cada profesional y lo que el estudiante decidió compartir
CREATE TABLE IF NOT EXISTS seguimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    profesional_id INT NOT NULL,
    estado ENUM('nuevo', 'estable', 'mejorando', 'atencion', 'cerrado') NOT NULL DEFAULT 'nuevo',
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
-- Las fechas se calculan a partir del día en que se corre el script,
-- para que siempre haya citas hoy y en la semana actual.
-- Las citas solo caen de lunes a viernes: si el script se corre un sábado
-- o un domingo, las citas "de hoy" quedan para el lunes siguiente.

-- Lunes de la semana actual
SET @lunes = CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY;
-- Día hábil de las citas "de hoy" y los tres días hábiles que le siguen
SET @hoy = CURDATE() + INTERVAL (CASE WEEKDAY(CURDATE()) WHEN 5 THEN 2 WHEN 6 THEN 1 ELSE 0 END) DAY;
SET @dia1 = @hoy + INTERVAL IF(WEEKDAY(@hoy) = 4, 3, 1) DAY;
SET @dia2 = @dia1 + INTERVAL IF(WEEKDAY(@dia1) = 4, 3, 1) DAY;
SET @dia3 = @dia2 + INTERVAL IF(WEEKDAY(@dia2) = 4, 3, 1) DAY;

INSERT INTO usuarios (nombre, apellidos, correo, password, rol, carne, carrera, ultimo_ingreso, created_at) VALUES
('Juan Carlos', 'Vega Esquivel', 'j.vega@campusmind.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'administrador', 'AD001', NULL, NOW() - INTERVAL 1 HOUR, @lunes - INTERVAL 12 WEEK),
('Gabriel', 'Duarte Sanchez', 'g.duarte@campusmind.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'profesional', 'PR001', NULL, NOW() - INTERVAL 2 HOUR, @lunes - INTERVAL 11 WEEK),
('Juan Diego', 'Rojas Campos', 'j.rojas@campusmind.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'profesional', 'PR002', NULL, NOW() - INTERVAL 2 DAY, @lunes - INTERVAL 11 WEEK),
('Edwin', 'Miranda Arroyo', 'edwin.miranda@ufide.ac.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'estudiante', 'FI001', 'Ingeniería en Sistemas', NOW() - INTERVAL 1 DAY, @lunes - INTERVAL 10 WEEK),
('Keylin', 'Lacayo Casasola', 'keylin.lacayo@ufide.ac.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'estudiante', 'FI002', 'Administración de Empresas', NOW() - INTERVAL 3 DAY, @lunes - INTERVAL 10 WEEK),
('Pablo', 'Duran Hidalgo', 'pablo.duran@ufide.ac.cr', '$2y$10$OQnzcEhZAt2AT20JDdGZf.jnH6CZ6tgySlChO8oKu2MeHuHSqhPuW', 'estudiante', 'FI003', 'Ingeniería Industrial', NOW() - INTERVAL 3 HOUR, CURDATE() - INTERVAL 1 DAY);

-- Profesional 1 = Gabriel (usuario 2), profesional 2 = Juan Diego (usuario 3)
INSERT INTO profesionales (usuario_id, area, especialidad, colegiado, modalidad, hora_inicio, hora_fin, almuerzo_inicio, almuerzo_fin, duracion_cita, cupo_semanal) VALUES
(2, 'psicologia', 'Psicología clínica', '08412', 'ambas', '08:00:00', '16:00:00', '12:00:00', '13:00:00', 45, 30),
(3, 'orientacion', 'Orientación académica', '05530', 'presencial', '08:00:00', '15:00:00', '12:00:00', '13:00:00', 45, 20);

-- El cuatrimestre empezó hace 9 semanas, así que la semana actual es la 10
INSERT INTO cuatrimestres (nombre, fecha_inicio, fecha_fin) VALUES
('III Cuatrimestre 2026', @lunes - INTERVAL 9 WEEK, @lunes + INTERVAL 5 WEEK + INTERVAL 4 DAY);

INSERT INTO evaluaciones (cuatrimestre_id, nombre, fecha_inicio, fecha_fin) VALUES
(1, 'Primeros parciales', @lunes - INTERVAL 3 WEEK + INTERVAL 2 DAY, @lunes - INTERVAL 3 WEEK + INTERVAL 4 DAY),
(1, 'Segundos parciales', @lunes + INTERVAL 2 DAY, @lunes + INTERVAL 3 DAY);

INSERT INTO categorias (nombre) VALUES
('Respiración'),
('Manejo del estrés'),
('Sueño'),
('Organización del tiempo');

INSERT INTO recursos (categoria_id, usuario_id, titulo, descripcion, contenido, formato, duracion, publicado, consultas, created_at) VALUES
(1, 1, 'Respiración 4-7-8', 'Para calmarse en menos de dos minutos', 'Inhale por la nariz contando 4, sostenga el aire contando 7 y exhale por la boca contando 8. Repita 4 veces.', 'ejercicio', 2, 1, 412, @lunes - INTERVAL 9 WEEK),
(3, 1, 'Higiene del sueño en época de exámenes', 'Hábitos para dormir mejor sin dejar de estudiar', 'Mantenga un horario fijo para dormir, evite pantallas 30 minutos antes y no estudie en la cama.', 'articulo', 6, 1, 318, @lunes - INTERVAL 9 WEEK),
(4, 1, 'Técnica Pomodoro', 'Bloques de estudio de 25 minutos', 'Trabaje 25 minutos sin interrupciones y descanse 5. Cada 4 bloques tome un descanso largo.', 'articulo', 4, 1, 276, @lunes - INTERVAL 8 WEEK),
(2, 1, 'Ansiedad antes de un examen', 'Qué hacer la noche anterior y el mismo día', 'Prepare todo lo necesario la noche anterior, duerma al menos 7 horas y llegue con tiempo.', 'audio', 8, 1, 241, @lunes - INTERVAL 6 WEEK),
(2, 1, 'Pausas activas de 5 minutos', 'Estiramientos entre clases', 'Estire cuello, hombros y espalda durante 5 minutos entre cada bloque de estudio.', 'video', 5, 1, 150, CURDATE() - INTERVAL 2 DAY),
(4, 1, 'Planificar la semana de parciales', 'Plantilla para repartir el estudio', NULL, 'ejercicio', 10, 0, 0, CURDATE() - INTERVAL 1 DAY);

INSERT INTO favoritos (usuario_id, recurso_id) VALUES
(4, 1),
(4, 2),
(5, 3);

-- Check-ins de los estudiantes durante el cuatrimestre
INSERT INTO checkins (usuario_id, fecha, animo, estres, nota) VALUES
(4, CURDATE() - INTERVAL 68 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 66 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 64 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 62 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 60 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 58 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 56 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 54 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 52 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 50 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 48 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 46 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 44 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 42 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 40 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 38 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 36 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 34 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 32 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 30 DAY, 3, 3, 'Mucha tarea acumulada'),
(4, CURDATE() - INTERVAL 28 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 26 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 24 DAY, 2, 4, NULL),
(4, CURDATE() - INTERVAL 22 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 20 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 18 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 16 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 14 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 13 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 12 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 11 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 10 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 9 DAY, 3, 3, 'Buen fin de semana'),
(4, CURDATE() - INTERVAL 8 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 7 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 6 DAY, 4, 2, NULL),
(4, CURDATE() - INTERVAL 5 DAY, 3, 3, 'Empiezan los parciales'),
(4, CURDATE() - INTERVAL 4 DAY, 3, 3, NULL),
(4, CURDATE() - INTERVAL 3 DAY, 2, 4, 'No dormí bien'),
(4, CURDATE() - INTERVAL 2 DAY, 2, 4, NULL),
(4, CURDATE() - INTERVAL 1 DAY, 1, 5, 'Parcial de cálculo mañana'),
(4, CURDATE(), 2, 4, 'Me siento cansado'),
(5, CURDATE() - INTERVAL 68 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 66 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 64 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 62 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 60 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 58 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 56 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 54 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 52 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 50 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 48 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 46 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 44 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 42 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 40 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 38 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 36 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 34 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 32 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 30 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 28 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 26 DAY, 3, 2, NULL),
(5, CURDATE() - INTERVAL 24 DAY, 3, 2, NULL),
(5, CURDATE() - INTERVAL 22 DAY, 3, 2, NULL),
(5, CURDATE() - INTERVAL 20 DAY, 3, 2, NULL),
(5, CURDATE() - INTERVAL 18 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 16 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 14 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 13 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 12 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 11 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 10 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 9 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 8 DAY, 5, 1, NULL),
(5, CURDATE() - INTERVAL 7 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 6 DAY, 4, 1, 'Semana tranquila'),
(5, CURDATE() - INTERVAL 5 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 4 DAY, 3, 2, NULL),
(5, CURDATE() - INTERVAL 3 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 2 DAY, 4, 1, NULL),
(5, CURDATE() - INTERVAL 1 DAY, 4, 1, NULL),
(5, CURDATE(), 5, 1, 'Terminé el proyecto'),
(6, CURDATE() - INTERVAL 1 DAY, 3, 3, NULL),
(6, CURDATE(), 4, 3, NULL);

INSERT INTO eventos (usuario_id, titulo, curso, tipo, fecha) VALUES
(4, 'Primer parcial de Cálculo I', 'Cálculo I', 'examen', @lunes - INTERVAL 3 WEEK + INTERVAL 2 DAY),
(4, 'Parcial de Cálculo I', 'Cálculo I', 'examen', CURDATE() - INTERVAL 4 DAY),
(4, 'Parcial de Estructuras de Datos', 'Estructuras de Datos', 'examen', CURDATE() + INTERVAL 2 DAY),
(4, 'Entrega del proyecto de Ambiente Web', 'Ambiente Web', 'entrega', CURDATE() + INTERVAL 6 DAY),
(4, 'Parcial de Probabilidad', 'Probabilidad', 'examen', CURDATE() + INTERVAL 11 DAY),
(4, 'Examen final de Cálculo II', 'Cálculo II', 'examen', CURDATE() + INTERVAL 18 DAY),
(5, 'Entrega del caso de Contabilidad', 'Contabilidad', 'entrega', CURDATE() + INTERVAL 3 DAY),
(5, 'Parcial de Estadística', 'Estadística', 'examen', CURDATE() + INTERVAL 9 DAY);

-- Citas: las primeras 18 son sesiones ya atendidas en semanas anteriores
INSERT INTO citas (estudiante_id, profesional_id, fecha_hora, modalidad, lugar, motivo, estado, fecha_propuesta) VALUES
(4, 1, CONCAT(@lunes - INTERVAL 8 WEEK + INTERVAL 1 DAY, ' 11:00:00'), 'presencial', 'Consultorio 2', 'Me cuesta concentrarme en clase', 'atendida', NULL),
(4, 1, CONCAT(@lunes - INTERVAL 7 WEEK + INTERVAL 1 DAY, ' 11:00:00'), 'virtual', NULL, 'Seguimiento', 'atendida', NULL),
(4, 1, CONCAT(@lunes - INTERVAL 6 WEEK + INTERVAL 1 DAY, ' 11:00:00'), 'virtual', NULL, 'Seguimiento', 'atendida', NULL),
(4, 1, CONCAT(@lunes - INTERVAL 5 WEEK + INTERVAL 1 DAY, ' 11:00:00'), 'presencial', 'Consultorio 2', 'Seguimiento', 'atendida', NULL),
(4, 1, CONCAT(@lunes - INTERVAL 4 WEEK + INTERVAL 1 DAY, ' 11:00:00'), 'presencial', 'Consultorio 2', 'Organizar las fechas de entrega', 'atendida', NULL),
(4, 1, CONCAT(@lunes - INTERVAL 3 WEEK + INTERVAL 2 DAY, ' 11:00:00'), 'virtual', NULL, 'Ansiedad por los parciales', 'atendida', NULL),
(4, 1, CONCAT(@lunes - INTERVAL 1 WEEK + INTERVAL 1 DAY, ' 11:00:00'), 'virtual', NULL, 'Me cuesta dormir desde los parciales', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 9 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Primera sesión', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 8 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 7 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 6 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 5 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 4 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 3 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Nervios por el parcial', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 2 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'atendida', NULL),
(5, 1, CONCAT(@lunes - INTERVAL 1 WEEK + INTERVAL 3 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'atendida', NULL),
(5, 2, CONCAT(@lunes - INTERVAL 6 WEEK + INTERVAL 2 DAY, ' 10:00:00'), 'presencial', 'Consultorio 3', 'Elegir los cursos del próximo cuatrimestre', 'atendida', NULL),
(5, 2, CONCAT(@lunes - INTERVAL 2 WEEK + INTERVAL 2 DAY, ' 10:00:00'), 'presencial', 'Consultorio 3', 'Técnicas de estudio', 'atendida', NULL),
(4, 1, CONCAT(@hoy, ' 09:00:00'), 'virtual', NULL, 'Dificultad para dormir', 'confirmada', NULL),
(5, 1, CONCAT(@hoy, ' 10:00:00'), 'presencial', 'Consultorio 2', 'Organizar las entregas finales', 'confirmada', NULL),
(6, 1, CONCAT(@dia1, ' 14:00:00'), 'virtual', NULL, 'Tengo parcial esta semana y no estoy durmiendo bien.', 'pendiente', NULL),
(4, 1, CONCAT(@dia2, ' 11:00:00'), 'presencial', 'Consultorio 2', 'Seguimiento', 'confirmada', NULL),
(5, 2, CONCAT(@dia2, ' 10:00:00'), 'presencial', 'Consultorio 3', 'Quisiera hablar de cómo organizarme este cuatrimestre.', 'reprogramar', CONCAT(@dia3, ' 10:30:00')),
(5, 1, CONCAT(@hoy + INTERVAL 7 DAY, ' 08:00:00'), 'presencial', 'Consultorio 1', 'Seguimiento', 'confirmada', NULL),
(6, 2, CONCAT(@lunes - INTERVAL 1 WEEK + INTERVAL 3 DAY, ' 09:00:00'), 'virtual', NULL, 'Orientación vocacional', 'cancelada', NULL);

INSERT INTO bloqueos (profesional_id, fecha, hora_inicio, hora_fin, motivo) VALUES
(1, @dia2, '13:00:00', '15:00:00', 'Reunión de equipo');

INSERT INTO seguimientos (estudiante_id, profesional_id, estado, comparte_animo, comparte_calendario, created_at) VALUES
(4, 1, 'atencion', 1, 1, @lunes - INTERVAL 8 WEEK + INTERVAL 1 DAY),
(5, 1, 'estable', 1, 0, @lunes - INTERVAL 9 WEEK + INTERVAL 3 DAY),
(5, 2, 'estable', 0, 1, @lunes - INTERVAL 6 WEEK + INTERVAL 2 DAY);

INSERT INTO notas (seguimiento_id, cita_id, texto, created_at) VALUES
(1, 5, 'Se organizaron las fechas de entrega del mes con ayuda del calendario. Se siente con menos carga al tenerlo por escrito.', @lunes - INTERVAL 4 WEEK + INTERVAL 1 DAY + INTERVAL 12 HOUR),
(1, 6, 'Llega con ansiedad por la semana de parciales. Se practicó la respiración 4-7-8 y se acordó usarla antes de cada examen.', @lunes - INTERVAL 3 WEEK + INTERVAL 2 DAY + INTERVAL 12 HOUR),
(1, 7, 'Refiere dificultad para conciliar el sueño desde la semana de parciales. Se trabajó higiene del sueño y se acordó registrar cuántas horas duerme.', @lunes - INTERVAL 1 WEEK + INTERVAL 1 DAY + INTERVAL 12 HOUR),
(2, 16, 'Se siente con buen ritmo de estudio. Se repasó la técnica Pomodoro para las entregas finales.', @lunes - INTERVAL 1 WEEK + INTERVAL 3 DAY + INTERVAL 9 HOUR);
