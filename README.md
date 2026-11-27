# Bitácora VULN

Laboratorio PHP/SQLite con vulnerabilidades OWASP Top 10 deliberadas.
Nivel bajo a medio. 19 retos con flag y pistas progresivas.

## Despliegue rápido (Ubuntu 22.04/24.04)

```bash
sudo apt update
sudo apt install -y php-cli php-sqlite3 iputils-ping curl
git clone https://github.com/TU_USUARIO/vulnlab.git
cd vulnlab
chmod -R 777 data public/uploads
./setup.sh
```

La app queda en `http://IP_DEL_SERVIDOR:8080`.

El servicio "interno" escucha solo en `127.0.0.1:9090` (para el reto SSRF).

## Docker

```bash
docker compose up --build
```

## Uso

1. Abre `/challenges` para ver los retos y las pistas.
2. Cuando consigas una flag, pégala en el formulario del pie de página.
3. Consulta `/scoreboard`.

## Cuentas sembradas

| usuario | password | rol |
|---|---|---|
| admin | SuperPassword123 | admin |
| alice | alice123 | user |
| bob | bob123 | user |

## Reglas

- Laboratorio intencionalmente inseguro: no lo pongas en producción.
- Los hashes son MD5 a propósito.
- Para reiniciar todo: borra `data/vulnlab.sqlite` y recarga.