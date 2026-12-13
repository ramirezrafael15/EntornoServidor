SET NAMES utf8mb4;

DROP DATABASE IF EXISTS clubdeportivo;
CREATE DATABASE clubdeportivo CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE clubdeportivo;

CREATE TABLE socio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dni VARCHAR(9) NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    edad INT NULL,
    email VARCHAR(100) NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(15) NOT NULL DEFAULT '',
    foto VARCHAR(255) NOT NULL DEFAULT ''
);

CREATE TABLE servicio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(150) NOT NULL,
    duracion INT NOT NULL,
    precio DECIMAL(6,2) NOT NULL
);

CREATE TABLE testimonio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    autor INT NOT NULL,
    contenido TEXT NOT NULL,
    fecha DATE NOT NULL,
    FOREIGN KEY (autor) REFERENCES socio(id)
);

CREATE TABLE noticia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    contenido TEXT NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    fecha_publicacion DATE NOT NULL
);

CREATE TABLE citas (
    socio INT NOT NULL,
    servicio INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    PRIMARY KEY (socio, fecha, hora),
    FOREIGN KEY (socio) REFERENCES socio(id),
    FOREIGN KEY (servicio) REFERENCES servicio(id)
);

CREATE TABLE producto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    stock INT NOT NULL
);

SET SESSION sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
INSERT INTO socio (id, dni, nombre, edad, email, usuario, password, telefono, foto) VALUES
(0, NULL, 'Administrador', NULL, NULL, 'admin', '$2y$10$Jcz.ub.vPwDNmxCQMwhhgeShpT.R4JE3eFWHZYsQZa.tNY27EEgRu', '', '');
SET SESSION sql_mode = DEFAULT;

INSERT INTO socio (dni, nombre, edad, email, usuario, password, telefono, foto) VALUES
('11111111A', 'Lucía Martín', 24, 'lucia@clubosuna.es', 'lucia', '$2y$10$zfuZpGBc4fQr6Mua9J2xuePPbTIhiPOZzJgyGfjvqZykwRW0ZcW4u', '600111222', 'img/socios/socio1.jpg'),
('22222222B', 'Carlos Ruiz', 31, 'carlos@clubosuna.es', 'carlos', '$2y$10$eT3851mW2fuFHkHeOA5XsupbK.k/zXEHbcK0GVMmM5Ds9obqfXSqy', '611222333', 'img/socios/socio2.jpg'),
('33333333C', 'Marta López', 19, 'marta@clubosuna.es', 'marta', '$2y$10$2p8WXOjvq1ufVNqLbIHSoOQzlFg37sN/zOwz4jpMUc58IRZhzk1sm', '622333444', 'img/socios/socio3.jpg'),
('44444444D', 'Javier Gómez', 45, 'javier@clubosuna.es', 'javier', '$2y$10$0fF//M1b4jaDRfGz3/ZAW.chUVKTsI.z6.JtuHQPXeiXmx7QlB2Zy', '633444555', 'img/socios/socio4.jpg'),
('55555555E', 'Ana Torres', 28, 'ana@clubosuna.es', 'ana', '$2y$10$MPes.iK2ABnriv2zJ/UwbeMxIPE7YRsyixmibyETwmonahAAG3ebi', '644555666', 'img/socios/socio5.jpg');

INSERT INTO servicio (descripcion, duracion, precio) VALUES
('Entrenamiento personal', 60, 25.00),
('Clase de pádel', 90, 18.00),
('Fisioterapia', 45, 30.00),
('Clase de natación', 45, 15.00),
('Asesoramiento nutricional', 30, 20.00);

INSERT INTO testimonio (autor, contenido, fecha) VALUES
(1, 'Llevo un año en el club y el trato es muy bueno. Los monitores siempre te ayudan.', '2026-09-12'),
(2, 'Las clases de pádel me han venido genial, he mejorado muchísimo.', '2026-10-03'),
(3, 'Me gusta el ambiente y que hay horarios para todo el mundo.', '2026-10-28'),
(4, 'Gracias a la fisioterapia me recuperé de la rodilla antes de lo que pensaba.', '2026-11-15');

INSERT INTO noticia (titulo, contenido, imagen, fecha_publicacion) VALUES
('Nuevas pistas de pádel', 'Ya están abiertas las nuevas pistas de pádel del club. Tienen césped renovado e iluminación LED para poder jugar por la tarde y por la noche. Puedes pedir tu cita para las clases en recepción.', 'img/noticias/noticia1.jpg', CURDATE() - INTERVAL 40 DAY),
('Torneo de otoño', 'El club organiza su torneo de otoño para todos los socios. Habrá categorías para principiantes y para jugadores con más experiencia, y premios para los tres primeros de cada una.', 'img/noticias/noticia2.jpg', CURDATE() - INTERVAL 30 DAY),
('Beneficios de la natación', 'La natación es uno de los deportes más completos. Trabaja casi todos los músculos, mejora la resistencia y tiene muy poco impacto en las articulaciones, por eso se recomienda a cualquier edad.', 'img/noticias/noticia3.jpg', CURDATE() - INTERVAL 20 DAY),
('Horario especial en festivos', 'Durante los días festivos el club abrirá en horario de mañana, de 9:00 a 14:00. Las citas que ya estén reservadas en ese horario se mantienen sin cambios.', 'img/noticias/noticia4.jpg', CURDATE() - INTERVAL 10 DAY),
('Consejos para evitar lesiones', 'Antes de entrenar es importante calentar al menos diez minutos. También conviene hidratarse bien, descansar entre sesiones y no subir la intensidad de golpe.', 'img/noticias/noticia5.jpg', CURDATE() - INTERVAL 2 DAY),
('Campaña de Navidad', 'Muy pronto empieza nuestra campaña de Navidad, con descuentos en varios servicios del club.', 'img/noticias/noticia6.jpg', CURDATE() + INTERVAL 7 DAY);

INSERT INTO citas (socio, servicio, fecha, hora) VALUES
(1, 1, CURDATE() - INTERVAL 35 DAY, '10:00:00'),
(2, 2, CURDATE() - INTERVAL 3 DAY, '17:00:00'),
(3, 4, CURDATE(), '12:00:00'),
(4, 3, CURDATE() + INTERVAL 1 DAY, '09:30:00'),
(5, 5, CURDATE() + INTERVAL 1 DAY, '11:00:00'),
(1, 2, CURDATE() + INTERVAL 5 DAY, '18:00:00'),
(2, 1, CURDATE() + INTERVAL 12 DAY, '16:30:00'),
(3, 3, CURDATE() + INTERVAL 38 DAY, '10:00:00');

INSERT INTO producto (nombre, descripcion, precio, stock) VALUES
('Raqueta de pádel', 'Raqueta de carbono para jugadores de nivel medio.', 89.90, 12),
('Pack de pelotas', 'Bote de tres pelotas de pádel.', 4.50, 60),
('Gorro de natación', 'Gorro de silicona con el escudo del club.', 7.00, 35),
('Toalla deportiva', 'Toalla de microfibra de secado rápido.', 12.50, 25),
('Botella isotérmica', 'Botella de acero de 750 ml.', 15.00, 40);
