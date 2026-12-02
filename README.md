# Estudio Lumen

Plataforma escolar de un estudio fotográfico. El cliente solicita una sesión, el estudio publica la galería, el cliente elige sus fotos y el estudio entrega esas fotos en un ZIP.

- [Especificación](docs/SPEC_Estudio_Fotografico.md)
- [Inventario de imágenes](docs/inventario-imagenes.md)
- [Guion de aceptación para Claude o ChatGPT en Chrome](docs/prueba-en-chrome.md)
- [Demostración para el profesor y despliegue en VPS](docs/muestra-profesor.md)

## Arranque local

1. Instala Docker con Compose y arranca el motor.
2. Copia `.env.example` a `.env` y configura el correo y la contraseña inicial del estudio.
3. Ejecuta `docker compose up -d --build` desde este directorio.
4. Abre `http://localhost:8080` o el puerto que hayas elegido.

| Variable | Uso |
| --- | --- |
| `APP_PORT` | Puerto local de Apache. El valor de ejemplo es `8080`. |
| `ESTUDIO_EMAIL` | Correo de la cuenta inicial del estudio. |
| `ESTUDIO_PASSWORD` | Contraseña inicial, de 8 a 72 bytes UTF-8. Usa una clave propia. |
| `SESSION_SECURE` | `0` para HTTP local y `1` para HTTPS. |
| `APP_DOMAIN` | Dominio público del sitio cuando Caddy gestiona HTTPS. |
| `COMPOSE_PROFILES` | Activa Caddy con `https`. Vacío en modo local o con un proxy existente. |
| `DEMO_SEED` | `1` para cargar datos de demostración al ejecutar Docker Compose. |
| `DEMO_CLIENT_PASSWORD` | Contraseña de las dos cuentas cliente que crea la semilla. |

Si una contraseña contiene caracteres que Compose interpreta, escríbela entre comillas simples en `.env`. El correo y la contraseña de arranque se leen al inicializar la base por primera vez. Cambiar `.env` después no modifica la cuenta existente.

## VPS

Clona los archivos y crea el `.env`. Con un dominio que ya apunte a la VPS y los puertos 80 y 443 libres, define `APP_DOMAIN`, `COMPOSE_PROFILES=https` y `SESSION_SECURE=1`. Ejecuta `docker compose up -d --build`. Caddy persiste sus certificados en volúmenes de Docker.

Si ya tienes un proxy HTTPS en esa máquina, deja el perfil vacío, conserva `SESSION_SECURE=1` y configura el proxy para enviar el tráfico a `127.0.0.1:APP_PORT`.

Apache publica `public/`. La inicialización y las plantillas PHP están en `app/`. Docker monta `storage/`, que conserva `db.sqlite` y los directorios `fotos/` y `entregas/`. Para trasladar la instalación, detén la aplicación y copia también ese directorio.

## Actualizar una instalación existente

Ejecuta `docker compose up -d --build` con el mismo `.env` y `storage/`. Al arrancar, la aplicación aplica las migraciones pendientes y conserva las cuentas, catálogos y trabajos existentes.

## Demostración

1. Abre **Servicios** como visitante y pulsa **Solicitar** en **Sesión individual**.
2. Crea una cuenta de cliente e inicia sesión. El servicio elegido ya estará seleccionado. Elige el producto y el formato, y confirma la solicitud.
3. Comprueba que el trabajo aparece en **Mis trabajos** como **Solicitado**.
4. Entra como estudio, abre el detalle en **Trabajos**, carga tres fotos y pulsa **Publicar galería**. Cada trabajo admite hasta 100 fotos JPG o PNG, con un máximo de 10 MB por foto y 10 fotos por carga.
5. Vuelve al cliente y abre **Elegir fotos** desde **Mis trabajos**. Marca dos, comprueba el contador y confirma.
6. Como estudio, abre el detalle, verifica las fotos elegidas y pulsa **Generar entrega**. Como cliente, descarga el ZIP desde **Mis trabajos** y verifica que contiene las dos elegidas.

La prueba HTTP `php tests/smoke.php http://127.0.0.1:8080` requiere PHP con ZipArchive y usa las variables `ESTUDIO_EMAIL` y `ESTUDIO_PASSWORD` del entorno de la terminal. Ejecútala contra una instalación de prueba aislada con los datos iniciales activos, ya que registra cuentas y trabajos, modifica los catálogos y carga fotos.

## Fase 4 · Playwright de punta a punta

Con Node.js 22 o superior y Docker Compose 2.24.4 o superior, ejecuta desde el repo:

```sh
npm ci
npx playwright install chromium
npm run test:e2e
```

Playwright Test levanta una instancia aislada con su propio puerto, cuenta de estudio y volumen SQLite. En Chromium recorre el registro, la solicitud, la publicación, la selección y la descarga. Comprueba las dos fotos del ZIP byte por byte, el acceso desde otra cuenta y la persistencia después de recrear el contenedor. La instalación local de `localhost:8080` sigue disponible durante la prueba.

Abre el reporte con `npx playwright show-report`. Para observar el recorrido en una ventana, ejecuta `npm run test:e2e -- --headed`. Los fallos conservan una captura y una traza. [Documentación de Playwright Test](https://playwright.dev/docs/test-use-options)
