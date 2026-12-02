# Estudio Lumen · Muestra para clase

## Preparar Docker Compose

Con Docker y Compose instalados, clona el repositorio, entra a su carpeta y copia `.env.example` a `.env`. Para una muestra en tu PC o en una VPS, configura estos valores. Sustituye la contraseña del estudio por una propia de al menos 8 caracteres.

```dotenv
APP_PORT=8080
ESTUDIO_EMAIL=estudio@example.com
ESTUDIO_PASSWORD='REEMPLAZA_POR_TU_CLAVE_DE_ESTUDIO'
SESSION_SECURE=0
DEMO_SEED=1
DEMO_CLIENT_PASSWORD=12345
COMPOSE_PROFILES=
```

```sh
docker compose up -d --build
docker compose ps
```

Si Docker corre en tu PC, abre `http://localhost:8080`. Si corre en una VPS, desde tu PC abre un túnel con `ssh -N -L 18080:127.0.0.1:8080 usuario@IP_DE_LA_VPS` y entra a `http://localhost:18080`. El puerto de la muestra queda en la interfaz local de la VPS.

Para cargar los datos **con un comando**, conserva `DEMO_CLIENT_PASSWORD` en `.env`, pon `DEMO_SEED=0`, inicia la aplicación con Compose y ejecuta:

```sh
docker compose exec --user www-data app php app/demo.php
```

Si acabas de editar `.env`, ejecuta `docker compose up -d --build` primero para aplicar sus valores al contenedor. La semilla agrega dos clientes, un servicio, un producto y dos trabajos. Ejecutarla otra vez conserva esos datos y el avance de la muestra. Para repetir el recorrido en la misma instalación, crea otra solicitud desde el catálogo.

## Cuentas de la muestra

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Estudio | El valor de `ESTUDIO_EMAIL` | El valor de `ESTUDIO_PASSWORD` |
| Cliente titular | `demo@estudiolumen.test` | `12345` |
| Cliente visitante | `visitante-demo@estudiolumen.test` | `12345` |

Usa un perfil de navegador para el estudio y otro para el cliente. Ten a mano `retrato.jpg`, `arquitectura.jpg` y `boda.jpg` de `public/assets/`.

## Recorrido de 5 a 8 minutos

1. **Catálogo.** Entra como titular y abre **Servicios**. Muestra **Retrato editorial demo**. Pulsa **Solicitar** y enseña cómo se actualiza el resumen al elegir **Paquete digital demo** y cambiar el formato.
2. **Panel del estudio.** Abre **Trabajos** como estudio. Elige el trabajo **Solicitado** con la indicación «Solicitud nueva para mostrar la carga y publicación». Anota su folio. Abre el detalle, carga las tres fotos y pulsa **Publicar galería**. El estado cambia a **En selección**. Si hay poco tiempo, usa el otro trabajo demo, que ya tiene una galería publicada.
3. **Selección.** Vuelve al titular y abre **Mis trabajos**. Identifica el folio y pulsa **Elegir fotos**. Marca `retrato.jpg` y `arquitectura.jpg`, muestra el contador en 2 de 3 y pulsa **Confirmar selección**.
4. **Entrega.** En el detalle del mismo folio, el estudio ve **Fotos elegidas · 2**. Pulsa **Generar entrega** y comprueba el estado **Listo**. Desde **Mis trabajos**, el titular pulsa **Descargar ZIP**. Abre el archivo y muestra que solo contiene las dos fotos elegidas.
5. **Privacidad.** Copia la URL de la galería y abre otra sesión como cliente visitante. Su lista aparece vacía y la misma URL muestra que el registro no está disponible.

Como evidencia automatizada, puedes abrir el reporte del recorrido completo con `npx playwright show-report` después de ejecutar `npm run test:e2e`.
