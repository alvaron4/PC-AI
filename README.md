# AI-Slop-Shop

Tienda de demostración en PHP con una base de datos MySQL/MariaDB.

## Ejecutar localmente con XAMPP en Windows

XAMPP no se incluye en este repositorio; cada persona instala su propio servidor PHP y MySQL/MariaDB.

### Vista rápida desde cualquier carpeta

1. Inicia **MySQL** desde XAMPP Control Panel.
2. Abre PowerShell en la carpeta del proyecto y ejecuta:
   `.\xampp\php\php.exe -S 127.0.0.1:8000 -t .`
   Si XAMPP está instalado en otra ubicación, sustituye la ruta al ejecutable `php.exe` por la de esa instalación.
3. Abre `http://127.0.0.1:8000/` en el navegador. Detén el servidor con `Ctrl+C`.

El servidor PHP integrado sirve esta carpeta directamente, sin mover el proyecto a `htdocs`. El carrito también necesita que la base de datos esté creada e importada.

### Usar Apache de XAMPP

1. Instala XAMPP en el equipo.
2. Descarga o clona este proyecto dentro de la carpeta `htdocs` de XAMPP. Por ejemplo:
   `C:\xampp\htdocs\AI-Slop-Shop`
3. Abre XAMPP Control Panel e inicia **Apache** y **MySQL**.
4. En phpMyAdmin (`http://localhost/phpmyadmin`), crea la base `ai_slop_shop` e importa `database.sql`.
5. Si tu usuario, contraseña, host o puerto de MySQL son distintos a los valores predeterminados de XAMPP, copia `config.example.php` como `config.local.php` en la carpeta del proyecto y edita los valores.
6. Abre `http://localhost/AI-Slop-Shop/` en el navegador. Si elegiste otro nombre de carpeta dentro de `htdocs`, úsalo en la URL.

El proyecto carga `config.local.php` desde su propia carpeta, así que no depende de una ruta fija para la instalación. Ese archivo está excluido de Git para no publicar credenciales. Si no existe, se usan los valores predeterminados de XAMPP: MySQL en `127.0.0.1:3306`, usuario `root`, contraseña vacía y base `ai_slop_shop`.

## Otros equipos y alojamiento

Cada equipo que descargue el proyecto necesita PHP y MySQL/MariaDB; XAMPP es una opción local para Windows. La configuración y la base de datos local pertenecen a ese equipo y no se sincronizan con otros dispositivos. Para compartir una tienda por Internet se necesita alojamiento compatible con PHP y una base de datos remota; configura las credenciales de ese entorno fuera del repositorio y no expongas phpMyAdmin ni el servidor local de XAMPP a Internet.
