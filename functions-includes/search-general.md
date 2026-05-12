# Search General

Motor de búsqueda unificado para el buscador global del sitio (el del header).

Sistema paralelo e independiente del FULLTEXT viejo (`search-indexing.php`), que sigue siendo usado solo por los buscadores internos de los archives de Statements y Personnel. Los dos conviven, no se tocan entre sí.

## Estructura del archivo

El código está dividido en 8 bloques.

### 1. Limpieza de texto

Funciones que normalizan el texto antes de indexar o buscar: sacan acentos, signos de puntuación, comillas, espacios extra y palabras vacías (the, and, of, etc.). Garantiza que "Diya Vij", "diya-vij" y "DIYA VIJ" se traten como el mismo término.

### 2. Metapages (CPT oculto)

Registra un tipo de post invisible llamado `metapages` donde viven las landings de las secciones principales: Personnel, Statements, Policies & Programs y Timeline. No se ven en el admin. Son posts indexables que aparecen como resultado "Page" cuando alguien busca el nombre de la sección.

Cada landing tiene un slug interno (`landing-personnel`, etc.) y un permalink al archive correspondiente.

### 3. Mapping de chips y secciones

Define los chips que aparecen sobre los resultados (All, Personnel, Statements, Policies & Programs, Latest from ADL, Pages) y qué CPTs entran bajo cada uno. También define la lista de CPTs buscables y los labels que se muestran en cada card de resultado.

### 4. Recorrido de campos ACF

Helpers que recorren los campos complejos de ACF (flexible content, repeaters, groups) y extraen solo el texto buscable.

Aquí también se filtra el módulo "Video" para `new-yorkers` (no se indexa el contenido de ese layout) y se levantan los términos de taxonomía como texto adicional.

### 5. Indexación de posts

Lógica que se ejecuta cada vez que se guarda un post indexable: arma el texto buscable (título + campos ACF + taxonomías + fecha) y lo guarda en dos metas: `smr_index_title` y `smr_index_content`.

El reindex es automático: se engancha a los hooks `save_post` y `acf/save_post`. Importante: por usar `acf/save_post`, el Quick Edit del admin no dispara reindexación (limitación heredada del diseño original de KAR).

### 6. Indexación de landings (option pages)

Mismo mecanismo que el bloque 5 pero para las landings. Toma el "Page Title" de cada option page y lo guarda en la metapage correspondiente. Se dispara cuando se guarda la option page.

### 7. Motor de búsqueda con relevancia

Corazón del sistema. La query SQL busca el término en los metas de título y contenido, calcula un puntaje de relevancia (matches en título pesan más, match exacto en título pesa todavía más), ordena los resultados, agrupa por tipo para los chips, pagina y devuelve el set final.

### 8. Helpers de presentación

Funciones que la card de resultado consume para renderizarse: resuelven el label, el título a mostrar, el permalink (con el caso especial de Blog External URL que abre en pestaña nueva), el target del link y el texto secundario (rol y departamento para personnel, fecha y autor para blog, fecha sola para policies/statements).

## Cierre del archivo

Hook `posts_pre_query` que apaga la búsqueda nativa de WordPress en el front. Protección para que ningún código termine ejecutando la búsqueda vieja por error.

## Reindex manual

Archivo descartable: `reindex-general.php` en la raíz del theme.

- Sin parámetros: modo dry-run, muestra qué haría.
- Con `?run=1`: reindexa todo (metapages + landings + posts indexables).

Requiere usuario con `manage_options`. Borrar el archivo cuando termine la validación.

## Archivos relacionados

- `search.php`: template de la página de resultados. Usa el motor de este archivo, ignora la query nativa de WP.
- `partials/components/component-search-modal.php`: modal global del buscador (lupa del header).
- `partials/components/component-search-result-card.php`: card individual de resultado.
- `scss/main/pages/_search.scss`: estilos de la página de resultados.
- `scss/main/components/_component-search-modal.scss`: estilos del modal.
- `scss/main/components/_component-search-result-card.scss`: estilos de la card.
- `js/layouts/components/search-modal.js`: comportamiento del modal (abrir, cerrar, limpiar input).

## Convenciones internas

Todas las funciones públicas del archivo llevan prefijo `smr_` (Search Module). Los metas guardados en la base de datos llevan prefijo `smr_`. Esto deja el código aislado y permite buscarlo fácilmente.
