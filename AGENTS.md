# Agents

Este repo usa `AGENTS.md` como fuente de contexto para agentes.

## Contexto del plugin

- Plugin WordPress: **WP2LinkedIn Status Quick Access**.
- Objetivo: permitir editar el post meta `_linkedin_status` desde **Edicion rapida** en el listado de entradas.
- Campo principal: `_linkedin_status`.
- Tipo de contenido actual: `post`.
- No agregar una columna visible al listado; este plugin solo agrega el control de **Edicion rapida** y guarda el meta.
- Se apoya en la columna existente `linkedin_status` del plugin WP2LinkedIn para insertar el control de **Edicion rapida**.
- El valor actual se precarga desde una clase CSS agregada a cada fila, sin crear columnas propias.
- Opciones editables de estado: `pending`, `manual_published`, `scheduled`. El estado `published` existe en WP2LinkedIn, se reconoce para lectura y se muestra deshabilitado si corresponde, pero no se guarda desde edicion manual.
- Si existen las funciones de WP2LinkedIn, usar `wplp_get_linkedin_statuses()` y `wplp_get_linkedin_status()` para mantener compatibilidad.
- El JS de admin esta en `assets/js/admin-quick-edit.js`.
- La logica principal esta en `src/Admin/QuickEditLinkedInStatus.php`.
- Mantener compatibilidad con PHP 7.4+.

## Validacion recomendada

```bash
php -l wp2linkedin-status-quick-access.php
php -l autoload.php
php -l src/Bootstrap/Plugin.php
php -l src/Admin/QuickEditLinkedInStatus.php
php -l src/Support/Logger.php
```
