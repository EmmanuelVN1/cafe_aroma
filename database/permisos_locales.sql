-- Ejecutar con una cuenta que pueda conceder permisos sobre cafe_aroma.
GRANT SELECT, INSERT, UPDATE, DELETE ON cafe_aroma.productos TO 'cafe_app'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE ON cafe_aroma.fotos TO 'cafe_app'@'127.0.0.1';
GRANT SELECT ON cafe_aroma.administradores TO 'cafe_app'@'127.0.0.1';
