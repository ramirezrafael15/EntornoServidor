/* Base de datos del Club Deportivo Osuna */
/* Ejecutar este script antes de usar la aplicación */

/* Para que las tildes se guarden bien */
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS clubdeportivo;
CREATE DATABASE clubdeportivo CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE clubdeportivo;

CREATE TABLE socio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    usuario VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    foto VARCHAR(255) NOT NULL
);

CREATE TABLE servicio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(150) NOT NULL,
    /* En minutos */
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

/* La clave primaria impide dar a un socio dos citas el mismo día a la misma hora */
CREATE TABLE citas (
    socio INT NOT NULL,
    servicio INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    PRIMARY KEY (socio, fecha, hora),
    FOREIGN KEY (socio) REFERENCES socio(id),
    FOREIGN KEY (servicio) REFERENCES servicio(id)
);

/* Datos de ejemplo */
INSERT INTO socio (nombre, edad, usuario, password, telefono, foto) VALUES
('Lucía Martín', 24, 'lucia', '1234', '600111222', 'img/socios/socio1.jpg'),
('Carlos Ruiz', 31, 'carlos', '1234', '611222333', 'img/socios/socio2.jpg'),
('Marta López', 19, 'marta', '1234', '622333444', 'img/socios/socio3.jpg'),
('Javier Gómez', 45, 'javier', '1234', '633444555', 'img/socios/socio4.jpg'),
('Ana Torres', 28, 'ana', '1234', '644555666', 'img/socios/socio5.jpg');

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

/* La última noticia está programada para dentro de unos días (no sale en la portada) */
INSERT INTO noticia (titulo, contenido, imagen, fecha_publicacion) VALUES
('Nuevas pistas de pádel', 'Ya están abiertas las nuevas pistas de pádel del club. Tienen césped renovado e iluminación LED para poder jugar por la tarde y por la noche. Puedes pedir tu cita para las clases en recepción.', 'img/noticias/noticia1.jpg', CURDATE() - INTERVAL 40 DAY),
('Torneo de otoño', 'El club organiza su torneo de otoño para todos los socios. Habrá categorías para principiantes y para jugadores con más experiencia, y premios para los tres primeros de cada una.', 'img/noticias/noticia2.jpg', CURDATE() - INTERVAL 30 DAY),
('Beneficios de la natación', 'La natación es uno de los deportes más completos. Trabaja casi todos los músculos, mejora la resistencia y tiene muy poco impacto en las articulaciones, por eso se recomienda a cualquier edad.', 'img/noticias/noticia3.jpg', CURDATE() - INTERVAL 20 DAY),
('Horario especial en festivos', 'Durante los días festivos el club abrirá en horario de mañana, de 9:00 a 14:00. Las citas que ya estén reservadas en ese horario se mantienen sin cambios.', 'img/noticias/noticia4.jpg', CURDATE() - INTERVAL 10 DAY),
('Consejos para evitar lesiones', 'Antes de entrenar es importante calentar al menos diez minutos. También conviene hidratarse bien, descansar entre sesiones y no subir la intensidad de golpe.', 'img/noticias/noticia5.jpg', CURDATE() - INTERVAL 2 DAY),
('Campaña de Navidad', 'Muy pronto empieza nuestra campaña de Navidad, con descuentos en varios servicios del club.', 'img/noticias/noticia6.jpg', CURDATE() + INTERVAL 7 DAY);

/* Citas con fechas relativas a hoy para que siempre haya pasadas y futuras */
INSERT INTO citas (socio, servicio, fecha, hora) VALUES
(1, 1, CURDATE() - INTERVAL 35 DAY, '10:00:00'),
(2, 2, CURDATE() - INTERVAL 3 DAY, '17:00:00'),
(3, 4, CURDATE(), '12:00:00'),
(4, 3, CURDATE() + INTERVAL 1 DAY, '09:30:00'),
(5, 5, CURDATE() + INTERVAL 1 DAY, '11:00:00'),
(1, 2, CURDATE() + INTERVAL 5 DAY, '18:00:00'),
(2, 1, CURDATE() + INTERVAL 12 DAY, '16:30:00'),
(3, 3, CURDATE() + INTERVAL 38 DAY, '10:00:00');
