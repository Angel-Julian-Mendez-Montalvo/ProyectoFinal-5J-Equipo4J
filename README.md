Instalar pdo_sqlsrv en WAMP (Windows)
1. Revisa tu versión de PHP en WAMP

Abre una terminal (o usa phpinfo() en tu navegador):

php -v


Ejemplo de salida:

PHP 8.2.12 (cli) (built: Oct 2023)


👉 Necesitamos versión exacta de PHP (ej: 8.2.12) y si es x64 o x86.

2. Descargar los drivers de Microsoft

Ve a la página oficial:
👉 Microsoft Drivers for PHP for SQL Server

Busca el ZIP más reciente (ejemplo: Windows 8.2 ... pdo_sqlsrv.dll, sqlsrv.dll).

3. Copiar los DLL correctos a tu PHP de WAMP

Descomprime el ZIP descargado.

Elige la carpeta que coincida con tu versión de PHP y arquitectura (x64/x86).
Ejemplo: php_pdo_sqlsrv_82_ts_x64.dll

82 = PHP 8.2

ts = Thread Safe (WAMP siempre usa TS)

x64 = arquitectura

Copia php_pdo_sqlsrv_XX_ts.dll y php_sqlsrv_XX_ts.dll a:

C:\wamp64\bin\php\php8.x.x\ext\


(y si usas Apache de WAMP, también cópialos a:
C:\wamp64\bin\apache\apacheX.Y.Z\bin)

4. Editar php.ini

Abre el php.ini de WAMP (desde el menú WAMP → PHP → php.ini).

Agrega estas líneas al final:

extension=php_pdo_sqlsrv.dll
extension=php_sqlsrv.dll


Guarda y cierra.

5. Reinicia WAMP

Reinicia todos los servicios de WAMP.

Vuelve a abrir phpinfo() en tu navegador.

Busca pdo_sqlsrv y sqlsrv.
👉 Si aparecen, ¡listo! 🎉
