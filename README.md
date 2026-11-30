# Estudio Lumen

Plataforma escolar de un estudio fotográfico. La fase 1 incluye inicio, catálogo público, registro, sesiones y acceso separado para clientes y estudio. Las rutas de solicitud y del panel muestran un aviso hasta que se implemente la fase 2.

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

## Demostración de la fase 1

1. Abre **Servicios** como visitante y pulsa **Solicitar** en **Sesión individual**.
2. Crea una cuenta de cliente e inicia sesión. Aparecerá el aviso de la fase 2 con el servicio que elegiste.
3. Con la sesión del cliente abierta, intenta entrar a `/estudio/trabajos.php`. La aplicación responde con un acceso restringido. Cierra sesión.
4. Inicia sesión con las credenciales de estudio. Verás la pantalla protegida del panel.
5. Recrea el contenedor con `docker compose up -d --force-recreate app`. Verifica que ambas cuentas sigan funcionando y que el catálogo conserve el servicio.

La prueba HTTP `php tests/smoke.php http://127.0.0.1:8080` usa las variables `ESTUDIO_EMAIL` y `ESTUDIO_PASSWORD` del entorno de la terminal. Ejecútala contra una instalación de prueba, ya que registra una cuenta cliente.
