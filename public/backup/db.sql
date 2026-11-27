-- Respaldo manual antes de la migración de Q4
-- Revisar: FLAG{dir_listing_backup}
-- Generado por: deploy@vulnlab (¡recordar borrar del servidor web!)

INSERT INTO users (username,email,password,role) VALUES
  ('admin','admin@vulnlab.local','4b8e1f1b3a1b9a1a6b9f0c2d3e4f5a6b','admin');
-- hash MD5 sin sal, crackeable