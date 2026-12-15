CREATE DATABASE IF NOT EXISTS muebles CHARACTER SET utf8mb4;
USE muebles;
CREATE TABLE IF NOT EXISTS mobiliario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    company VARCHAR(50) NOT NULL,
    image VARCHAR(255) NOT NULL,
    price DECIMAL(8,2) NOT NULL
);
INSERT INTO mobiliario (title, company, image, price) VALUES
('albany sectional', 'ikea', 'img/sofa.jpg', 109.95),
('albany table', 'marcos', 'img/mesa.jpg', 79.99),
('accent chair', 'caressa', 'img/silla.jpg', 25.99),
('wooden table', 'caressa', 'img/mesapatascuadradas.png', 45.00),
('dining table', 'caressa', 'img/mesaysillas.png', 6.99),
('emperor bed', 'liddy', 'img/cama.jpg', 99.99),
('utopia sofa', 'marcos', 'img/sofaverde.png', 79.95),
('entertainment center', 'liddy', 'img/armario.jpg', 59.99),
('leather sofa', 'ikea', 'img/sofablaco.png', 99.99),
('wooden bed', 'ikea', 'img/camanueva.png', 159.99),
('tall shelf', 'liddy', 'img/estanteria.jpg', 19.99),
('simple chair', 'marcos', 'img/silla.jpg', 29.99),
('shelf unit', 'ikea', 'img/estanteria.jpg', 39.50),
('side table', 'caressa', 'img/mesapatasx.png', 22.00),
('corner desk', 'liddy', 'img/mesa.jpg', 89.00),
('armchair', 'marcos', 'img/silla.jpg', 120.00),
('coffee table', 'ikea', 'img/mesapatascuadradas.png', 55.75),
('bookshelf', 'liddy', 'img/estanteria.jpg', 64.90),
('bunk bed', 'marcos', 'img/cama.jpg', 199.00),
('wardrobe', 'ikea', 'img/armario.jpg', 179.99),
('stool', 'caressa', 'img/silla.jpg', 12.50),
('dressing table', 'liddy', 'img/mesapatasx.png', 95.00),
('bench', 'marcos', 'img/silla.jpg', 34.99);
