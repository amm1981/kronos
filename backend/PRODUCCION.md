# Puesta en produccion

Dominio objetivo: `controlingreso.ccruces.com`

## Requisitos del servidor

- PHP 8.2 o superior con extensiones habituales de Laravel: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `session`, `tokenizer`, `xml`.
- Composer 2.
- Node.js 20 o superior para compilar assets, o subir `public/build` ya generado.
- MySQL o MariaDB.
- SSL activo para `https://controlingreso.ccruces.com`.
- El document root del dominio debe apuntar a la carpeta `public` del proyecto.

Ejemplo:

```text
/ruta/al/proyecto/web/backend/public
```

## Variables de entorno

1. Copiar `.env.production.example` como `.env` en el servidor.
2. Completar al menos estos valores:

```dotenv
APP_KEY=
DB_USERNAME=
DB_PASSWORD=
MAIL_HOST=
MAIL_USERNAME=
MAIL_PASSWORD=
RELOJ_API_TOKEN=
ADMIN_USERNAME=
ADMIN_EMAIL=
ADMIN_PASSWORD=
```

3. Generar `APP_KEY` si esta vacia:

```bash
php artisan key:generate --force
```

`RELOJ_API_TOKEN` debe ser un valor largo y privado. Los relojes o emuladores deben enviarlo como header:

```text
X-Reloj-Token: valor-del-token
```

Tambien se acepta:

```text
Authorization: Bearer valor-del-token
```

## Despliegue

Ejecutar desde `web/backend`:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan optimize
php artisan route:cache
```

Si el hosting no permite Node.js, compilar localmente con `npm ci && npm run build` y subir la carpeta `public/build`.

## Permisos

Laravel necesita escritura en:

```text
storage
bootstrap/cache
```

En Linux, ajustar propietario/permisos segun el usuario del servidor web.

## Scheduler y cola

La aplicacion usa `QUEUE_CONNECTION=database`. Si se habilitan jobs en segundo plano, mantener un worker:

```bash
php artisan queue:work --tries=3 --timeout=90
```

Configurar el scheduler del servidor para ejecutar cada minuto:

```bash
* * * * * cd /ruta/al/proyecto/web/backend && php artisan schedule:run >> /dev/null 2>&1
```

## Seguridad operativa

- Mantener `APP_ENV=production` y `APP_DEBUG=false`.
- Mantener `AUTH_REGISTRATION_ENABLED=false`; los usuarios se gestionan desde el panel.
- Mantener `RELOJ_ENABLE_HISTORIAL_GENERATOR=false`; ese endpoint solo debe usarse para datos de prueba.
- No subir `.env`, `vendor`, `node_modules` ni respaldos de base de datos al repositorio.
- Despues del primer ingreso, cambiar/rotar la contrasena admin si fue compartida por un canal inseguro.

## Pruebas rapidas

Verificar salud:

```bash
curl -I https://controlingreso.ccruces.com/up
```

Verificar login:

```bash
curl -I https://controlingreso.ccruces.com/login
```

Verificar API del reloj:

```bash
curl -X POST https://controlingreso.ccruces.com/api/reloj/marcar \
  -H "Content-Type: application/json" \
  -H "X-Reloj-Token: valor-del-token" \
  -d '{"dni":"00000000"}'
```
