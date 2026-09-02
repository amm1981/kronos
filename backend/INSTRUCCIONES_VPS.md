# Subir Kronos a produccion en VPS

Dominio: `controlingreso.ccruces.com`

## 1. Apuntar el dominio

En tu DNS crea un registro `A`:

```text
controlingreso.ccruces.com -> IP_PUBLICA_DE_TU_VPS
```

## 2. Subir el proyecto

Sube la carpeta del proyecto al VPS, por ejemplo:

```bash
/var/www/controlAsistencia
```

La aplicacion Laravel esta en:

```bash
/var/www/controlAsistencia/web/backend
```

## 3. Configurar el dominio en Apache/Nginx

El document root debe apuntar a:

```bash
/var/www/controlAsistencia/web/backend/public
```

Nunca apuntes el dominio a la raiz del proyecto.

## 4. Crear el archivo `.env`

En el VPS:

```bash
cd /var/www/controlAsistencia/web/backend
cp .env.production.example .env
```

Edita `.env` y completa:

```dotenv
APP_URL=https://controlingreso.ccruces.com
DB_DATABASE=control_asistencia
DB_USERNAME=TU_USUARIO_DB
DB_PASSWORD=TU_PASSWORD_DB
RELOJ_API_TOKEN=UN_TOKEN_LARGO_Y_SECRETO
ADMIN_USERNAME=admin
ADMIN_EMAIL=tu-correo@dominio.com
ADMIN_PASSWORD=UNA_PASSWORD_SEGURA
```

Genera la llave:

```bash
php artisan key:generate --force
```

## 5. Instalar dependencias

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

## 6. Preparar base de datos

```bash
php artisan migrate --force
php artisan db:seed --force
```

## 7. Permisos

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

## 8. Storage y optimizacion

```bash
php artisan storage:link
php artisan optimize
php artisan route:cache
php artisan config:cache
```

## 9. Activar SSL

Con Certbot:

```bash
sudo certbot --apache -d controlingreso.ccruces.com
```

Si usas Nginx:

```bash
sudo certbot --nginx -d controlingreso.ccruces.com
```

## 10. Verificar

Abre:

```text
https://controlingreso.ccruces.com
```

Prueba salud:

```bash
curl -I https://controlingreso.ccruces.com/up
```

El API del reloj debe enviar:

```text
X-Reloj-Token: valor_de_RELOJ_API_TOKEN
```

## Comandos utiles despues de actualizar

```bash
cd /var/www/controlAsistencia/web/backend
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```
