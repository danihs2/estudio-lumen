# Spec final · Sistema web para un estudio fotográfico

**Alcance:** proyecto escolar implementable en un día con ayuda de un agente de IA.  
**Resultado:** un cliente solicita un servicio, el estudio publica una galería, el cliente confirma sus fotos y el estudio entrega esas fotos en un ZIP.

Usa PHP 8.x, Apache, SQLite con PDO, HTML, una hoja CSS compartida y JavaScript. Ejecuta todo con Docker Compose. Implementa las primeras tres fases en orden y valida el flujo completo en la fase 4.

## Referencia de diseño

Yo indicaré al agente qué diseño de Google Stitch debe usar y compartiré las capturas o los archivos correspondientes. La referencia aprobada guiará la identidad visual, la navegación, la composición y las variantes para celular y escritorio. El agente puede avanzar con Docker, datos, sesiones y flujos mientras recibe la referencia. Implementará la interfaz final cuando yo le indique qué diseño usar.

El sitio debe ser responsivo. En celular, los formularios, las acciones principales y la galería deben poder usarse sin desplazamiento horizontal. Las listas del estudio deben mantener visibles sus datos y acciones principales. Conserva el diseño aprobado al integrar los estados, mensajes de error y datos reales.

## Fase 1 · Arranque, acceso y catálogo — 2.5 horas

- Preparar Docker Compose, la base de datos y la inicialización automática descritos en la sección de despliegue.
- Implementar registro de clientes, inicio y cierre de sesión. El registro asigna el rol **Cliente** en PHP. Crear la cuenta **Estudio** en el primer arranque con el correo y la contraseña de `.env`.
- Mostrar servicios disponibles en el catálogo público. Precargar un servicio y un producto activos de ejemplo, como **Sesión individual** y **Paquete digital**. El botón **Solicitar** abre el formulario de la fase 2 y pide iniciar sesión si hace falta.
- Guardar contraseñas con `password_hash`, verificarlas con `password_verify` y regenerar el ID de sesión al iniciar sesión. Validar el rol en PHP en cada ruta privada.

**Aceptación:** desde un clon limpio, se copia `.env.example`, se completan los valores requeridos y se levanta la aplicación. Un cliente puede registrarse, iniciar y cerrar sesión. La cuenta de estudio funciona y un cliente no puede acceder al panel.

## Fase 2 · Solicitudes y panel del estudio — 2.5 horas

- El cliente elige un servicio y un producto disponibles, selecciona un formato, por ejemplo **Color** o **Blanco y negro**, y puede agregar indicaciones. JavaScript actualiza el resumen. PHP valida y guarda la solicitud con estado **Solicitado** al confirmar.
- **Mis trabajos** muestra el servicio, el producto, la fecha y el estado de cada solicitud del cliente autenticado. El panel del estudio muestra todas las solicitudes y permite consultar la lista de clientes registrados.
- El estudio puede crear y editar servicios y productos, así como activarlos o desactivarlos desde la misma pantalla de cada catálogo. Los elementos desactivados dejan de estar disponibles para solicitudes nuevas y las solicitudes existentes conservan el servicio y el producto registrados.

**Aceptación:** una solicitud real aparece en el panel y en **Mis trabajos**. Otra cuenta cliente no puede ver esa solicitud. Al desactivar un servicio o producto, deja de poder seleccionarse y el trabajo ya creado sigue visible.

## Fase 3 · Galería, selección y entrega — 3 horas

- El estudio abre el detalle del trabajo, crea su galería cargando una o varias fotos JPG o PNG y la publica. Para el MVP, cada trabajo tiene una galería.
- El cliente abre su galería desde **Mis trabajos**, marca fotos y ve el contador actualizado con JavaScript. PHP comprueba que seleccionó al menos una foto y que todos los identificadores pertenecen a esa galería. La confirmación guarda la selección y cierra la edición.
- El estudio revisa las fotos seleccionadas y usa **Generar entrega** para crear el ZIP. El sistema cambia el estado a **Listo** únicamente cuando el ZIP se generó y quedó guardado. Si falla, muestra un error y permite volver a intentar desde **Selección confirmada**.
- **Mis trabajos** habilita **Descargar ZIP** cuando el trabajo está listo. PHP verifica sesión, propiedad del trabajo y estado al servir fotos y entregas. Guarda los archivos con nombres internos generados por la aplicación y valida su tipo y tamaño al subirlos.

| Estado | Acción que lo activa |
|---|---|
| Solicitado | El cliente confirma la solicitud. |
| En selección | El estudio publica una galería con al menos una foto. |
| Selección confirmada | El cliente confirma las fotos elegidas. |
| Listo | El estudio genera la entrega y el ZIP queda guardado. |

**Aceptación:** el estudio carga tres fotos y el cliente confirma dos. El ZIP contiene exactamente esas dos fotos, sin duplicados. Otra cuenta no puede abrir la galería, una foto ni el ZIP mediante sus URLs. Tras recrear el contenedor con el mismo directorio del repo, la cuenta, el trabajo, las fotos y la entrega siguen disponibles.

## Fase 4 · Prueba de punta a punta con Playwright

- Ejecutar el flujo de las tres fases con Playwright Test en Chromium. Usar la interfaz real para registrar al cliente, solicitar el servicio, publicar tres fotos, marcar dos y descargar la entrega.
- Verificar el contador, el contenido del ZIP, el aislamiento entre cuentas y la persistencia al recrear el contenedor. Ejecutar en una instancia Docker con puerto y volumen propios.

**Aceptación:** `npm run test:e2e` completa el recorrido y genera un reporte HTML. Si falla, el reporte conserva una captura y una traza del navegador.

## Las 12 páginas

| Fase | Página | Ruta | Acceso |
|---|---|---|---|
| 1 | Inicio | `/` | Público |
| 1 | Registro | `/registro.php` | Público |
| 1 | Iniciar sesión | `/login.php` | Público |
| 1 | Catálogo de servicios | `/servicios.php` | Público |
| 2 | Nueva solicitud | `/solicitud.php` | Cliente |
| 2 | Mis trabajos | `/mis-trabajos.php` | Cliente |
| 2 | Clientes | `/estudio/clientes.php` | Estudio |
| 2 | Servicios del estudio | `/estudio/servicios.php` | Estudio |
| 2 | Productos del estudio | `/estudio/productos.php` | Estudio |
| 2 | Trabajos del estudio | `/estudio/trabajos.php` | Estudio |
| 3 | Detalle del trabajo | `/estudio/trabajo.php?id=…` | Estudio |
| 3 | Galería del cliente | `/galeria.php?trabajo=…` | Cliente dueño |

Las acciones de guardar, cerrar sesión y descargar no cuentan como páginas adicionales. Usa formularios HTML y PHP para las operaciones de escritura. Valida los datos en servidor, protege los formularios de escritura con un token CSRF, usa consultas preparadas con PDO y escapa los datos al renderizar HTML.

## Datos mínimos

| Registro | Campos principales |
|---|---|
| Usuario | ID, nombre, correo único, hash de contraseña y rol. |
| Servicio y producto | ID, nombre, descripción y disponibilidad en su tabla correspondiente. |
| Trabajo | ID, cliente, servicio, producto, formato, indicaciones, estado, fecha y ruta relativa del ZIP si existe. |
| Foto | ID, trabajo, nombre original y ruta relativa del archivo. |
| Selección | Trabajo y foto, con restricción de unicidad sobre el par. Guarda las filas y el cambio de estado en una transacción. |

## Docker, almacenamiento y despliegue

- Entregar `Dockerfile`, `compose.yaml`, `.env.example`, `.gitignore` y `.dockerignore`. La imagen incluye PHP con PDO SQLite, Fileinfo y ZipArchive. Apache sirve únicamente `public/`.
- Montar `./storage` del host mediante *bind mount*. Guardar las fotos en `storage/fotos/`, los ZIP en `storage/entregas/` y SQLite en `storage/db.sqlite`. Todo permanece dentro de la carpeta clonada, en la PC o en la VPS donde se ejecuta la app.
- El arranque prepara la carpeta y los permisos de escritura, inicializa el esquema y agrega los datos iniciales sin duplicarlos ni sobrescribirlos en reinicios. Las credenciales de `.env` se usan para crear la cuenta inicial. Los directorios de archivos de trabajo permanecen fuera de `public/`.
- Ignorar `/storage/` y `/.env` en Git y excluir los datos de ejecución y secretos del contexto de construcción. Versionar `.env.example` con nombres de variables y valores de ejemplo sin credenciales reales.
- Mantener la aplicación reiniciable por Docker tras un reinicio de la VPS. Usar un puerto de host configurable con `APP_PORT` y publicar el puerto de PHP en `127.0.0.1` para uso local o con un proxy. Incluir en `.env.example` `ESTUDIO_EMAIL`, `ESTUDIO_PASSWORD` y `SESSION_SECURE`, con `SESSION_SECURE=0` para HTTP local y `1` para HTTPS.

### Local

Con Docker y Docker Compose instalados, copiar `.env.example` a `.env`, definir las credenciales de estudio y ejecutar desde el repo:

```sh
docker compose up -d --build
```

Abrir `http://localhost:8080` si se usa el puerto de ejemplo.

### VPS

Clonar el repo, crear `.env` con credenciales propias y ejecutar el mismo comando. Para acceso público, incluir un servicio Caddy bajo el perfil opcional `https` de Compose, con su configuración versionada y persistencia de certificados. En una VPS con los puertos 80 y 443 libres y un dominio que ya apunta al servidor, basta con definir `APP_DOMAIN`, `COMPOSE_PROFILES=https` y `SESSION_SECURE=1` en `.env`. Docker publica el sitio por HTTPS sin editar archivos de configuración del servidor.

Si la VPS ya tiene Nginx atendiendo ese dominio y redirigiendo a un puerto local, mantener el perfil `https` desactivado y usar ese puerto en `APP_PORT`. Para trasladar una instalación existente a otro equipo, copiar también `storage/`, que contiene SQLite y los archivos de trabajo.

## Entrega y revisión

Entregar el código y un `README.md` con una descripción breve, los pasos de arranque local y en VPS, las variables de entorno, la ubicación de los archivos y el guion de demostración. El guion sigue el flujo de registro, solicitud, publicación, selección y descarga desde las dos cuentas.

| Rúbrica | Evidencia que debe poder mostrarse | Puntos |
|---|---|---:|
| Mínimo 10 páginas | Las 12 rutas navegables de la tabla. | 5 |
| Hojas de estilo CSS | Archivo CSS compartido. | 5 |
| Diseño responsivo | Probar catálogo, formulario, galería y panel en celular y escritorio. | 5 |
| JavaScript | Resumen de solicitud y contador de selección. | 5 |
| PHP | Validación, persistencia, sesiones, carga de fotos y ZIP. | 5 |
| Formularios | Registro, inicio de sesión, solicitud, catálogos y carga de fotos. | 5 |
| Sesiones | Inicio, cierre, control por rol y acceso a trabajos propios. | 5 |
| **Total** | | **35** |

El alcance de la entrega digital termina en el ZIP de las fotografías seleccionadas.
