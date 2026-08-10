# Deployment en cPanel - Mi Familia

> **Actualizado 2026-08**: este documento reemplaza instrucciones anteriores que
> recomendaban scripts inseguros (`fix.php`, `run-migration.php`, `seed.php`,
> `create-storage-link.php`) y un symlink de `storage` en el docroot. **Ambas
> prácticas quedan prohibidas**: los scripts permitían ejecutar migraciones
> desde el navegador, y el symlink hacía que Apache sirviera las fotos
> directamente, saltándose el control de privacidad de la aplicación.
> Para actualizaciones usa siempre el procedimiento de
> `deploy-actualizacion/INSTRUCCIONES.md`.

## Estructura de Archivos

```
/home/usuario/
├── mi-familia/              ← Aplicación Laravel (FUERA del docroot)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── lang/
│   ├── plugins/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env
│   └── ...
│
└── midominio.com/           ← Docroot del sitio (puede no llamarse public_html)
    ├── build/
    ├── css/
    ├── images/
    ├── .htaccess
    ├── index.php
    └── ...                  ← SIN symlink "storage" (ver nota de privacidad)
```

### Nota de privacidad sobre `storage`

Las fotos y documentos se sirven a través de la ruta Laravel `/storage/{path}`
(`routes/web.php`, ruta `storage.serve`), que verifica el nivel de privacidad
de cada archivo antes de entregarlo. Esto **solo funciona si el docroot NO
contiene un symlink o carpeta llamada `storage`**: si existe, Apache sirve el
archivo físico directamente y el control de privacidad nunca se ejecuta.

**Si tu instalación tiene ese symlink, elimínalo** (Administrador de Archivos →
docroot → borrar `storage`). Las imágenes seguirán funcionando vía la ruta
protegida, con la misma URL.

## Paso 1: Subir los Archivos

### 1.1 Subir mi-familia-app.zip
1. En cPanel, ve al **Administrador de Archivos**
2. Navega a `/home/tu_usuario/` (directorio home, NO el docroot)
3. Sube `mi-familia-app.zip`
4. Extrae el zip (clic derecho → Extract)
5. Debería crear la carpeta `mi-familia/`

### 1.2 Subir mi-familia-public.zip
1. Navega al docroot del dominio
2. Sube `mi-familia-public.zip`
3. Extrae el zip
4. Los archivos deben quedar directamente en el docroot (no en subcarpeta)

### 1.3 Assets de Vite en dos rutas
El manifest de Vite se busca tanto en `docroot/build/` como en
`mi-familia/public/build/`. Al actualizar assets, copia la carpeta `build/`
en **ambas** ubicaciones (ver `deploy-actualizacion/INSTRUCCIONES.md`).

## Paso 2: Configurar Base de Datos

### 2.1 Crear Base de Datos en cPanel
1. Ve a **MySQL® Databases**
2. Crear nueva base de datos (ej: `usuario_mifamilia`)
3. Crear nuevo usuario (ej: `usuario_mifam`)
4. Asignar usuario a la base de datos con **TODOS los privilegios**

### 2.2 Configurar .env
1. Ve al Administrador de Archivos
2. Navega a `/home/tu_usuario/mi-familia/`
3. Edita el archivo `.env` (o renombra `.env.example` a `.env`)
4. Configura:

```env
APP_NAME="Mi Familia"
APP_ENV=production
APP_KEY=            # genera uno localmente con: php artisan key:generate --show
APP_DEBUG=false
APP_URL=https://tu-dominio.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=usuario_mifamilia
DB_USERNAME=usuario_mifam
DB_PASSWORD=tu_contraseña_segura

MAIL_MAILER=smtp
MAIL_HOST=mail.tu-dominio.com
MAIL_PORT=465
MAIL_USERNAME=noreply@tu-dominio.com
MAIL_PASSWORD=contraseña_email
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=noreply@tu-dominio.com
MAIL_FROM_NAME="${APP_NAME}"
```

El `APP_KEY` se genera **en tu máquina local** con
`php artisan key:generate --show` y se pega en el `.env` de producción.
No uses scripts web para generarlo.

## Paso 3: Esquema de Base de Datos

Sin SSH no se puede ejecutar `php artisan migrate`, así que el esquema se
carga por **phpMyAdmin**:

1. Genera localmente el SQL (o usa `database/schema.sql`, que se regenera con
   mysqldump en cada release)
2. En phpMyAdmin, selecciona la base de datos y ejecuta el SQL
3. Para actualizaciones, usa el `migracion.sql` incluido en cada paquete de
   `deploy-actualizacion/` (marca las migraciones como aplicadas en la tabla
   `migrations` para que no haya deriva)

Crea el usuario administrador insertándolo por SQL o registrándote y
promoviendo el usuario por phpMyAdmin (`users.is_admin = 1`). No dejes
usuarios/contraseñas por defecto.

## Paso 4: Configurar Permisos

En el Administrador de Archivos (o Terminal si está disponible):
- `mi-familia/storage` y `mi-familia/bootstrap/cache`: 755 recursivo
- `mi-familia/.env`: 600

## Paso 5: Bloque de seguridad en .htaccess

Verifica que el `.htaccess` del docroot incluya el bloque de seguridad
(ver `deploy-actualizacion/htaccess-bloque-seguridad.txt`), que bloquea el
acceso a archivos sensibles.

## Paso 6: Verificar Instalación

1. Visita `https://tu-dominio.com`
2. Deberías ver la página de bienvenida
3. Inicia sesión con tu usuario admin
4. Ve a Administración y configura el sitio
5. Verifica que NO exista `docroot/storage` (ver nota de privacidad)
6. Verifica que no queden scripts sueltos en el docroot
   (`fix.php`, `run-migration.php`, `seed.php`, `create-storage-link.php`,
   `info.php`, etc.). Si existen, **elimínalos**.

## Solución de Problemas

### Error 500
- Revisa que `.env` tenga todos los valores correctos
- Verifica permisos de `storage/` y `bootstrap/cache/`
- Revisa logs en `mi-familia/storage/logs/laravel.log`

### Página en blanco
- Habilita `APP_DEBUG=true` temporalmente en `.env` (y desactívalo al terminar)
- Revisa el log de errores de PHP en cPanel

### Imágenes no cargan
- Las imágenes se sirven por la ruta protegida `/storage/{path}`; verifica que
  el archivo exista bajo `mi-familia/storage/app/public/` y que el usuario
  tenga permiso para ver a la persona asociada
- NO crees un symlink `storage` en el docroot: rompe el control de privacidad

### Error de base de datos
- Verifica credenciales en `.env`
- Asegúrate de que el usuario tenga todos los privilegios

## Actualización del Sitio

Usa siempre el procedimiento del paquete de actualización:
`deploy-actualizacion/INSTRUCCIONES.md` (SQL por phpMyAdmin + zips de app y
assets + limpieza de cachés borrando `bootstrap/cache/*.php` y
`storage/framework/views/*.php`).

## Soporte

Para más información, consulta:
- MANUAL.md - Manual de usuario completo
- README.md - Información del proyecto
