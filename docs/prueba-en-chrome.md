# Prueba de aceptación en Chrome · Estudio Lumen

Pega el bloque de abajo en Claude o ChatGPT. Ten abierta la aplicación en [localhost:8080](http://localhost:8080) y usa cuentas y fotos de prueba. Introduce la contraseña del estudio directamente en el formulario del sitio. Está en el `.env` local.

Tres archivos de ejemplo están disponibles en `public/assets/`. Puedes usar `retrato.jpg`, `arquitectura.jpg` y `boda.jpg`. Marca los dos primeros y deja el tercero fuera.

## Prompt para copiar

```text
Prueba el flujo completo de Estudio Lumen en Chrome, en http://localhost:8080.
Trabaja sobre una solicitud nueva identificada como “Prueba Chrome” en sus indicaciones. Usa dos cuentas cliente de prueba, A y B, y la cuenta del estudio que yo abriré cuando corresponda.

Si puedes controlar la pestaña, ejecuta los pasos y pide que yo intervenga para elegir los archivos del equipo, introducir la contraseña del estudio o abrir el ZIP si lo necesitas. Si solo tienes acceso al chat, guíame paso a paso y espera mi evidencia antes de marcar un resultado. Mantén localhost en el equipo y no me pidas pegar el .env ni compartir contraseñas aquí. No cambies registros de otras personas.

1. Como visitante, abre Servicios y pulsa Solicitar. Comprueba que pide iniciar sesión. Registra e inicia sesión como cliente A. Verifica que el servicio siga seleccionado, elige un producto activo y formato Color, y escribe “Prueba Chrome” en Indicaciones. Confirma que el resumen responde al cambiar las opciones. Envía la solicitud y anota su folio en Mis trabajos. Debe decir Solicitado y todavía no debe ofrecer galería ni ZIP.
2. Cierra sesión y entra como estudio. En Trabajos, abre el detalle del folio. Carga tres JPG o PNG de prueba, cada uno de hasta 10 MB. Comprueba que el estado sigue en Solicitado antes de pulsar Publicar galería. Abre una foto en otra pestaña y guarda su URL para el paso de permisos. Pulsa Publicar galería y verifica En selección.
3. Vuelve a cliente A. Desde Mis trabajos, pulsa Elegir fotos. Guarda la URL de la galería y abre las tres imágenes. Confirma sin marcar ninguna y espera un mensaje de validación. Marca dos fotos distintas, comprueba que el contador indica 2 de 3, desmarca una y vuelve a marcarla. Anota qué dos archivos elegiste. Pulsa Confirmar selección. El estado debe cambiar a Selección confirmada y las dos fotos deben seguir marcadas al recargar. La selección ya no debe poder editarse.
4. Vuelve al estudio. En el detalle, verifica que aparecen exactamente esas dos fotos en Fotos elegidas. Pulsa Generar entrega y confirma que el estado cambia a Listo.
5. Vuelve a cliente A. Descarga el ZIP desde Mis trabajos. Guarda la URL del enlace. Abre la descarga y compara sus entradas con los dos nombres anotados. Debe contener exactamente las dos fotos elegidas, una vez cada una, y excluir la tercera.
6. Cierra sesión y registra a cliente B. Comprueba que no ve el folio en Mis trabajos. Abre las tres URL guardadas de galería, foto y ZIP. Deben mostrar que el recurso no está disponible. Cierra sesión y comprueba que las mismas URL piden iniciar sesión.
7. Revisa la galería como cliente A y el detalle como estudio a 390 px de ancho y en escritorio. Confirma que la cuadrícula, el contador y las acciones se usan sin desplazamiento horizontal.
8. Para probar persistencia, pídeme ejecutar “docker compose up -d --force-recreate app” en la carpeta del proyecto. Cuando el sitio vuelva a responder, inicia sesión otra vez si hace falta. Comprueba que el folio sigue en Listo, las fotos abren y el ZIP conserva las dos entradas.

Devuelve una tabla con paso, resultado (OK, Falló o Bloqueado), evidencia observada y detalle para reproducir cualquier fallo. Distingue lo probado en Chrome de lo que me pediste comprobar localmente. Si quedan pasos pendientes, no des por aprobado el flujo.
```
