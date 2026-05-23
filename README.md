# WP2LinkedIn Status Quick Access

![WordPress](https://img.shields.io/badge/WordPress-Plugin-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Admin-323330?logo=javascript&logoColor=F7DF1E)
![License](https://img.shields.io/badge/License-Private-lightgrey)

Plugin WordPress simple para editar el post meta `_linkedin_status` desde la seccion **Edicion rapida** del listado de entradas.

## Funcionalidad

- Agrega un selector en **Edicion rapida** para actualizar `_linkedin_status`.
- Usa las opciones de WP2LinkedIn si estan disponibles.
- Mantiene las mismas opciones editables del metabox original: `pending`, `manual_published` y `scheduled`.
- No agrega una columna visible al listado de entradas.
- Usa la columna existente `linkedin_status` de WP2LinkedIn para insertar el campo en **Edicion rapida**.
- Guarda el valor con `update_post_meta()`.
- Sincroniza `_linkedin_posted` y `_linkedin_posted_date` igual que el metabox de WP2LinkedIn.
- Genera logs locales de exito y error dentro de `logs/`.

## Requisitos

- WordPress.
- PHP 7.4 o superior.
- Plugin WP2LinkedIn activo, porque este plugin se engancha a su columna `linkedin_status` para mostrar el campo en **Edicion rapida**.

## Instalacion

1. Copiar este directorio dentro de `wp-content/plugins/`.
2. Activar **WP2LinkedIn Status Quick Access** desde el admin de WordPress.
3. Verificar que el tipo de contenido `post` use el meta `_linkedin_status`.

## Uso

1. Ir a **Entradas** en el administrador de WordPress.
2. Hacer clic en **Edicion rapida** sobre una entrada.
3. Elegir el nuevo **Estado LinkedIn**.
4. Guardar los cambios.

## Estados

El selector ofrece:

```text
pending => Pendiente
manual_published => Publicado manualmente
scheduled => Programado para publicar
```

El estado `published` se reconoce para lectura, pero queda deshabilitado en el selector, siguiendo la regla del metabox original de WP2LinkedIn que no permite elegirlo manualmente.

## Logs

El plugin escribe eventos en:

```text
logs/wp2linkedin-status-quick-access.log
```

Los logs incluyen nivel, fecha UTC, mensaje y contexto basico como `post_id`, `user_id`, `status` y `action`.

No se deben versionar archivos `.log`.

## Estructura

```text
wp2linkedin-status-quick-access.php
autoload.php
src/
|-- Admin/
|   `-- QuickEditLinkedInStatus.php
|-- Bootstrap/
|   `-- Plugin.php
`-- Support/
    `-- Logger.php
assets/
`-- js/
    `-- admin-quick-edit.js
logs/
```

## Validacion recomendada

```bash
php -l wp2linkedin-status-quick-access.php
php -l autoload.php
php -l src/Bootstrap/Plugin.php
php -l src/Admin/QuickEditLinkedInStatus.php
php -l src/Support/Logger.php
```

## Tests manuales

- Activar el plugin sin errores.
- Confirmar que no aparece una columna nueva adicional en **Entradas**.
- Abrir **Edicion rapida** y confirmar que aparece **Estado LinkedIn**.
- Cambiar el estado y guardar.
- Confirmar en la base de datos que `_linkedin_status` queda con el valor elegido.
- Revisar que el archivo de log registre el guardado exitoso.
