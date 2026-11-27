# Pistas progresivas

Cada reto tiene 3 niveles. Nivel 1: empujón. Nivel 3: casi la respuesta.

## 1. Login sin contraseña (bajo)
1. Mira cómo se construye la consulta SQL de login en el código.
2. El usuario va entre comillas simples y no se escapa nada.
3. `admin' -- ` con cualquier contraseña.

## 2. XSS reflejado (bajo)
1. El parámetro `q` de `/search` se imprime sin escapar.
2. Necesitas que el navegador ejecute algo, no solo texto.
3. `<script>alert(1)</script>` — la flag aparece al reflejar etiquetas.

## 3. XSS almacenado (bajo)
1. Los comentarios se guardan y se pintan en crudo.
2. Publica un comentario con una etiqueta de script en cualquier nota.
3. La flag se sirve cuando existe al menos un comentario con `<script`.

## 4. Manipulación de cookie de rol (bajo)
1. El panel `/admin` decide el acceso leyendo una cookie, no la sesión.
2. Inspecciona tus cookies tras iniciar sesión.
3. Cambia `role=user` por `role=admin`.

## 5. IDOR en facturas (bajo)
1. `/invoice?id=N` no comprueba el dueño.
2. Prueba ids que no sean tuyos, incluido el 1.
3. La factura del usuario `admin` (id 2) revela la flag.

## 6. Listado de directorios y backups (bajo)
1. Hay carpetas sin `index.php` en el servidor web.
2. `/uploads/` lista su contenido y existe `/backup/`.
3. Descarga `/backup/db.sql`: la flag está en un comentario.

## 7. Reconocimiento por robots.txt (bajo)
1. Los crawlers reciben instrucciones en un archivo estándar.
2. Pide `/robots.txt`.
3. La flag está como comentario junto a rutas "ocultas".

## 8. SQLi UNION en buscador (medio)
1. La búsqueda concatena `q` en un `LIKE`.
2. Cuenta las columnas del `SELECT` antes de unir.
3. `' UNION SELECT id, code, 'x' FROM flags -- ` y busca en la tabla `flags`.

## 9. Path traversal en descargas (medio)
1. `download.php` concatena el nombre al directorio de subidas.
2. Prueba `../../` para salir de `public/uploads/`.
3. `?file=../../secrets/flag_traversal.txt`

## 10. Subida sin restricción → RCE (medio)
1. El upload no valida extensión ni MIME.
2. Sube un `.php` y visita la URL resultante.
3. Dentro del script: `<?php echo shell_exec('cat ../../secrets/flag_upload.txt'); ?>`

## 11. Inyección de comandos (medio)
1. `/ping` pasa el host a `shell_exec`.
2. El separador de comandos es tu amigo.
3. `127.0.0.1; cat secrets/flag_cmd.txt`

## 12. SSRF contra servicio interno (medio)
1. `/fetch` trae URLs del lado servidor.
2. Hay un servicio que solo escucha en loopback.
3. `http://127.0.0.1:9090/metrics`

## 13. CSRF en cambio de contraseña (medio)
1. El formulario de `/account` no lleva token anti-CSRF.
2. Monta un HTML en otro origen que envíe el POST.
3. Si el cambio ocurre sin token, la flag se muestra al guardar.

## 14. Mass assignment de rol (medio)
1. El guardado de perfil recorre todas las claves POST.
2. Añade campos que el formulario no muestra.
3. Envía `role=admin` junto a tu `bio`.

## 15. Token de reseteo predecible (medio)
1. `/forgot` genera el token en el servidor.
2. Es un MD5 de datos que conoces (usuario + fecha).
3. `md5("alice" . date("Ymd"))`, luego `/reset?user=alice&token=...`

## 16. XXE en importación XML (medio)
1. `/import` procesa XML con entidades externas habilitadas.
2. Declara un DOCTYPE con `SYSTEM "file://..."`.
3. Apunta a la ruta absoluta de `secrets/flag_xxe.txt` dentro del proyecto.

## 17. Open redirect (bajo)
1. `/redirect?url=` manda al navegador a donde digas.
2. No hay lista blanca de dominios.
3. `?url=https://example.com`

## 18. Host header injection (medio)
1. `/forgot` arma el enlace de reseteo con la cabecera `Host`.
2. Puedes enviar tu propio `Host` con curl.
3. `curl -H 'Host: evil.test' 'http://IP:8080/forgot' -d 'username=alice'`

## 19. Forja de token de API (medio)
1. `/api/whoami` lee `X-Token`: JSON en base64.
2. La firma solo se verifica **si viene**.
3. Envía `{"user":"admin","role":"admin"}` en base64 sin `sig`.