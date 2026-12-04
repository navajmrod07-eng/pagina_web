# Placa Gym — sitio web con base de datos (PHP)

Sitio público + panel de administración (socios, planes, pagos, asistencia).
Los datos se guardan en SQLite o MySQL. Las tablas se crean solas la primera vez.

## Probar en tu computadora con XAMPP
1. Copia la carpeta `gimnasio` a `C:\xampp\htdocs\`.
2. Abre XAMPP y enciende **Apache** (y **MySQL** si lo usarás).
3. Entra a http://localhost/gimnasio/
4. Panel: http://localhost/gimnasio/admin/login.php (usuario `admin`, clave `cambia_esta_clave`).

## Elegir la base de datos (archivo `config.php`)
- **SQLite** (por defecto): no hay que configurar nada. Se crea `data/gimnasio.sqlite`.
- **MySQL**: en phpMyAdmin crea una base vacía llamada `gimnasio`, cambia `'driver' => 'mysql'`
  y completa host, usuario y contraseña. En XAMPP: usuario `root`, contraseña vacía.

## Subirlo a un hosting
1. En `config.php` cambia la contraseña de administrador. Si usas MySQL, pon los datos que te da el hosting.
2. Sube todo el contenido de la carpeta a `public_html` (por FTP o Administrador de archivos).
3. Con SQLite, la carpeta `data/` debe tener permiso de escritura (755 o 775).
4. El hosting necesita PHP 7.4 o superior con PDO (SQLite o MySQL).
5. Abre tu dominio y prueba el formulario de la portada: debe aparecer en Resumen del panel.

## Seguridad
- Cambia la contraseña de `config.php` antes de publicar.
- Las carpetas `data/` e `includes/` incluyen `.htaccess` que bloquea su descarga (funciona en Apache).
  En Nginx, bloquea esas rutas desde la configuración del servidor.
- Usa HTTPS (el hosting suele ofrecer SSL gratis).
