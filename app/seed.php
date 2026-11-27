<?php
declare(strict_types=1);

function seed_if_empty(): void
{
    $pdo = db();

    $pdo->exec('CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(64) NOT NULL UNIQUE,
        email VARCHAR(190) NOT NULL,
        password VARCHAR(64) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT "user",
        bio TEXT NULL,
        reset_token VARCHAR(64) NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $pdo->exec('CREATE TABLE IF NOT EXISTS notes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(190) NOT NULL,
        body TEXT NOT NULL,
        private TINYINT NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $pdo->exec('CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        note_id INT NOT NULL,
        user_id INT NOT NULL,
        body TEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $pdo->exec('CREATE TABLE IF NOT EXISTS invoices (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        concept VARCHAR(190) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        notes TEXT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $pdo->exec('CREATE TABLE IF NOT EXISTS flags (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(64) NOT NULL UNIQUE,
        code VARCHAR(96) NOT NULL,
        title VARCHAR(190) NOT NULL,
        difficulty VARCHAR(10) NOT NULL,
        hint1 TEXT NOT NULL,
        hint2 TEXT NOT NULL,
        hint3 TEXT NOT NULL,
        solved TINYINT NOT NULL DEFAULT 0,
        solved_at DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
        return;
    }

    $users = [
        ['admin', 'admin@vulnlab.local', md5('SuperPassword123'), 'admin',
            'Llevo la bitácora desde 2019. Amo el café y los despliegues de viernes.'],
        ['alice', 'alice@vulnlab.local', md5('alice123'), 'user',
            'Frontend. Colecciono fuentes raras.'],
        ['bob', 'bob@vulnlab.local', md5('bob123'), 'user',
            'Backend. Escribo scripts que nadie revisa.'],
    ];
    $st = $pdo->prepare('INSERT INTO users (username,email,password,role,bio) VALUES (?,?,?,?,?)');
    foreach ($users as $u) {
        $st->execute($u);
    }

    $notes = [
        [1, 'Postmortem: caída del CDN', "Resumen del incidente del martes.\n\nEl proveedor rotó certificados sin avisar.", 0],
        [2, 'Checklist de release', "1. Tests\n2. Backup\n3. Migraciones\n4. Revisar feature flags", 0],
        [3, 'Notas internas de facturación', "El sistema de facturas aún no valida permisos por usuario.\n\nRecordatorio: revisar antes del Q4.", 0],
        [1, 'Credenciales del staging', "staging.vulnlab.local\nusuario: deploy\n(la contraseña está en el gestor)", 1],
    ];
    $st = $pdo->prepare('INSERT INTO notes (user_id,title,body,private) VALUES (?,?,?,?)');
    foreach ($notes as $n) {
        $st->execute($n);
    }

    $st = $pdo->prepare('INSERT INTO comments (note_id,user_id,body) VALUES (?,?,?)');
    $st->execute([2, 3, 'Falta el paso de rotar logs.']);
    $st->execute([1, 3, 'Buen postmortem, gracias por compartirlo.']);

    $st = $pdo->prepare('INSERT INTO invoices (user_id,concept,amount,notes) VALUES (?,?,?,?)');
    $st->execute([2, 'Suscripción mensual - plan team', 49.00, '']);
    $st->execute([1, 'Auditoría de seguridad externa', 2400.00,
        'Pago pendiente. Aprobado por dirección. FLAG{idor_invoice}']);
    $st->execute([3, 'Créditos de almacenamiento', 15.00, '']);

    $flags = [
        ['sqli_login_bypass', 'Login sin contraseña', 'bajo',
            'La consulta de login se arma concatenando texto.',
            'El usuario va entre comillas simples, sin escapar.',
            "Usuario: admin' --  y cualquier contraseña."],
        ['reflected_xss', 'XSS reflejado en el buscador', 'bajo',
            'El término de búsqueda se imprime tal cual.',
            'Necesitas que el navegador interprete etiquetas.',
            'Busca <script>alert(1)</script> y mira el código fuente.'],
        ['stored_xss', 'XSS almacenado en comentarios', 'bajo',
            'Los comentarios se guardan y se pintan sin escapar.',
            'Publica un comentario con etiquetas en cualquier nota.',
            'La flag se sirve cuando existe un comentario que contiene <script.'],
        ['cookie_role_tamper', 'Rol en cookie manipulable', 'bajo',
            'El panel de administración confía en una cookie.',
            'Inicia sesión y abre las herramientas de desarrollo.',
            'Cambia la cookie role a admin y visita /admin.'],
        ['idor_invoice', 'IDOR en facturas', 'bajo',
            'Las facturas se piden por id.',
            'No se comprueba si la factura es tuya.',
            'La factura del admin es la id 2.'],
        ['dir_listing_backup', 'Listado de directorios y backup', 'bajo',
            'Hay carpetas publicadas sin index.',
            'Explora /uploads/ y busca respaldos.',
            'Descarga /backup/db.sql y lee los comentarios.'],
        ['robots_txt_recon', 'Reconocimiento por robots.txt', 'bajo',
            'Existe un archivo de instrucciones para crawlers.',
            'Pide /robots.txt.',
            'La flag está como comentario en ese archivo.'],
        ['open_redirect', 'Redirección abierta', 'bajo',
            'Hay un endpoint que redirige a una URL recibida.',
            'No hay lista blanca de destinos.',
            '/redirect?url=https://example.com y observa la cabecera Location.'],
        ['sqli_union_search', 'SQLi UNION en búsqueda', 'medio',
            'La búsqueda concatena el parámetro en un LIKE.',
            'Cuenta las columnas del SELECT antes de unir.',
            "' UNION SELECT id, code, 'x' FROM flags -- "],
        ['path_traversal', 'Path traversal en descargas', 'medio',
            'download.php concatena el nombre al directorio de subidas.',
            'Sal con ../../ del directorio.',
            '?file=../../secrets/flag_traversal.txt'],
        ['upload_rce', 'Subida sin validación (RCE)', 'medio',
            'No se valida extensión ni tipo MIME.',
            'Sube un archivo .php y visítalo.',
            "<?php echo shell_exec('cat ../../secrets/flag_upload.txt'); ?>"],
        ['cmd_injection', 'Inyección de comandos', 'medio',
            'El ping pasa el host a la shell.',
            'Puedes encadenar comandos.',
            '127.0.0.1; cat secrets/flag_cmd.txt'],
        ['ssrf_internal', 'SSRF a recurso interno', 'medio',
            'El fetch de URLs ocurre en el servidor.',
            'El endpoint interno rechaza lo que llega por el proxy.',
            'Pide http://127.0.0.1:8080/internal/metrics desde /fetch.'],
        ['csrf_password_change', 'CSRF en cambio de contraseña', 'medio',
            'El formulario de cuenta no lleva token.',
            'Prepara un HTML en otro origen que envíe el POST.',
            'Si el guardado ocurre sin token, la flag se muestra.'],
        ['mass_assignment', 'Asignación masiva de rol', 'medio',
            'El guardado recorre todas las claves POST.',
            'Añade campos que el formulario no muestra.',
            'Envía role=admin junto a tu bio.'],
        ['weak_reset_token', 'Token de reseteo predecible', 'medio',
            'El token se genera con datos que conoces.',
            'Es un MD5 de usuario + fecha del día.',
            'md5("alice" . date("Ymd")) y abre /reset?user=alice&token=...'],
        ['xxe_file_read', 'XXE en importación XML', 'medio',
            'La importación procesa XML con entidades externas.',
            'Declara un DOCTYPE con SYSTEM "file://...".',
            'Apunta a la ruta absoluta de secrets/flag_xxe.txt.'],
        ['host_header_injection', 'Host header injection', 'medio',
            'El enlace de reseteo se arma con la cabecera Host.',
            'Puedes enviar tu propio Host con curl.',
            "curl -k -H 'Host: evil.test' -d 'username=alice' https://IP/forgot"],
        ['token_forge_no_sig', 'Forja de token de API', 'medio',
            'El token es JSON en base64 con firma opcional.',
            'La firma solo se valida si viene.',
            'X-Token: {"user":"admin","role":"admin"} en base64.'],
    ];

    $st = $pdo->prepare('INSERT INTO flags (name,code,title,difficulty,hint1,hint2,hint3)
                         VALUES (?,?,?,?,?,?,?)');
    foreach ($flags as $f) {
        $st->execute([
            $f[0],
            'FLAG{' . $f[0] . '}',
            $f[1],
            $f[2],
            $f[3],
            $f[4],
            $f[5],
        ]);
    }
}
