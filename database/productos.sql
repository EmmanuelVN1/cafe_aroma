USE cafe_aroma;

CREATE TABLE IF NOT EXISTS productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(64) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(8,2) NOT NULL CHECK (precio >= 0),
    imagen VARCHAR(120) NOT NULL,
    alt VARCHAR(160) NOT NULL,
    ancho SMALLINT UNSIGNED NOT NULL,
    alto SMALLINT UNSIGNED NOT NULL,
    recomendado BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO productos
    (slug, nombre, descripcion, precio, imagen, alt, ancho, alto, recomendado)
VALUES
    ('espresso', 'Espresso', 'Un café corto, de sabor intenso y aroma concentrado.',
     45.00, 'galeria1.avif', 'Taza de café espresso', 687, 1031, TRUE),
    ('latte', 'Latte', 'Espresso con leche caliente y una capa suave de espuma.',
     60.00, 'latte.avif', 'Café latte con leche', 1637, 916, FALSE),
    ('croissant', 'Croissant', 'Hojaldre dorado de mantequilla para acompañar tu café.',
     40.00, 'croissant.avif', 'Croissant de mantequilla', 1074, 806, FALSE),
    ('pan-dulce', 'Pan dulce', 'Una pieza de pan dulce para disfrutar junto a tu bebida favorita.',
     35.00, 'panes.avif', 'Pan dulce para acompañar el café', 687, 1031, FALSE)
ON DUPLICATE KEY UPDATE slug = productos.slug;