# Estudio Lumen

Plataforma escolar de un estudio fotográfico. Un cliente puede registrarse, solicitar una sesión y consultar sus trabajos. El estudio puede revisar las solicitudes y el directorio de clientes, y administrar los servicios y productos disponibles.

- [Especificación](docs/SPEC_Estudio_Fotografico.md)
- [Inventario de imágenes](docs/inventario-imagenes.md)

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

Si una contraseña contiene caracteres que Compose interpreta, escríbela entre comillas simples en `.env`. El correo y la contraseña de arranque se leen al inicializar la base por primera vez. Cambiar `.env` después no modifica la cuenta existente.

## VPS

Clona los archivos y crea el `.env`. Con un dominio que ya apunte a la VPS y los puertos 80 y 443 libres, define `APP_DOMAIN`, `COMPOSE_PROFILES=https` y `SESSION_SECURE=1`. Ejecuta `docker compose up -d --build`. Caddy persiste sus certificados en volúmenes de Docker.

Si ya tienes un proxy HTTPS en esa máquina, deja el perfil vacío, conserva `SESSION_SECURE=1` y configura el proxy para enviar el tráfico a `127.0.0.1:APP_PORT`.

Apache publica `public/`. La inicialización y las plantillas PHP están en `app/`. Docker monta `storage/`, que conserva `db.sqlite` y los directorios `fotos/` y `entregas/`. Para trasladar la instalación, detén la aplicación y copia también ese directorio.

## Actualizar desde la fase 1

Ejecuta `docker compose up -d --build` con el mismo `.env` y `storage/`. Al arrancar, la aplicación agrega la tabla de trabajos a la base SQLite existente y conserva cuentas y catálogos.

## Demostración de la fase 2

1. Abre **Servicios** como visitante y pulsa **Solicitar** en **Sesión individual**.
2. Crea una cuenta de cliente e inicia sesión. El servicio elegido ya estará seleccionado. Elige el producto y el formato, y confirma la solicitud.
3. Comprueba que el trabajo aparece en **Mis trabajos** con estado **Solicitado**. Inicia sesión como otro cliente para comprobar que su lista es independiente.
4. Entra con la cuenta del estudio y revisa el trabajo en **Trabajos** y al cliente en **Clientes**.
5. Desactiva un servicio o producto desde su catálogo. Abre una solicitud nueva para comprobar que la opción desapareció. El trabajo previo conserva los datos confirmados.
6. Recrea el contenedor con `docker compose up -d --force-recreate app` y comprueba que las cuentas, el catálogo y los trabajos siguen disponibles.

La prueba HTTP `php tests/smoke.php http://127.0.0.1:8080` usa las variables `ESTUDIO_EMAIL` y `ESTUDIO_PASSWORD` del entorno de la terminal. Ejecútala contra una instalación de prueba aislada con los datos iniciales activos, ya que registra cuentas y trabajos, y modifica los catálogos.
