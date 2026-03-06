# Sistema de Búsqueda con FULLTEXT - ADL Monitor

## Qué es FULLTEXT

FULLTEXT es un índice especial de MySQL diseñado para búsquedas en texto completo. A diferencia de índices normales o búsquedas LIKE, está optimizado para:

- Buscar palabras dentro de grandes bloques de texto
- Calcular relevancia automáticamente
- Escalar a miles de registros sin perder performance

## Indexación Automática

### Archivo: `functions-includes/search-indexing.php`

### ¿Cuándo se indexa?

Cada vez que se guarda un post de tipo `statements` o `personnel`, se ejecuta automáticamente.

### ¿Qué se indexa?

```php
// Título del post
get_the_title()

// Todos los campos ACF del post
get_field('date')
get_field('author')
get_field('blurb_extract')
// etc...
```

**Importante:** NO se indexan taxonomías (filter-type). Solo campos directos del post.

### ¿Cómo se guarda?

1. Se concatenan todos los campos en un string
2. Se guarda en un meta field especial: `_searchable_content`
3. MySQL crea/actualiza automáticamente el índice FULLTEXT sobre ese field

### Creación del índice FULLTEXT

```sql
ALTER TABLE wp_postmeta
ADD FULLTEXT INDEX searchable_content_idx (meta_value)
```

Este índice:

- Divide el texto en palabras individuales (tokenización)
- Crea un mapa invertido: palabra → posts donde aparece
- Ignora palabras muy comunes ("stopwords": the, a, is, etc.)
- Solo indexa palabras de 4+ caracteres por defecto

## Algoritmo de Relevancia

MySQL usa **Natural Language Mode** que calcula relevancia basándose en:

### 1. Term Frequency (TF)

Cuántas veces aparece la palabra en el documento.

- Más apariciones = mayor relevancia

### 2. Inverse Document Frequency (IDF)

Qué tan rara es la palabra en toda la colección.

- Palabras raras = mayor peso
- Palabras muy comunes = menor peso

### 3. Longitud del documento

Documentos más cortos con la palabra tienen ventaja.

- Evita que documentos largos siempre ganen

### Fórmula simplificada

```
Score = (TF en documento) × (IDF global) / (longitud documento)
```

### Ejemplo práctico

Búsqueda: "education"

**Post A:**

- Contiene "education" 3 veces
- Longitud: 100 palabras
- TF = 3/100 = 0.03

**Post B:**

- Contiene "education" 1 vez
- Longitud: 20 palabras
- TF = 1/20 = 0.05

Si solo 5 de 100 posts mencionan "education":

- IDF es alto (palabra rara)
- Post B probablemente tenga mayor relevancia (mejor proporción)

## Ejecución de Búsqueda

### Archivos: `partials/statements-list.php` y `partials/personnel-list.php`

### Query SQL

```php
$search_query = $wpdb->prepare("
    SELECT DISTINCT
        p.ID,
        MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE) as relevance
    FROM {$wpdb->posts} p
    INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
    WHERE p.post_type = 'statements'
      AND p.post_status = 'publish'
      AND pm.meta_key = '_searchable_content'
      AND MATCH(pm.meta_value) AGAINST(%s IN NATURAL LANGUAGE MODE)
    ORDER BY relevance DESC
", $search_term, $search_term);
```

### Desglose de la query

**MATCH(pm.meta_value) AGAINST('term')**

- Busca en el índice FULLTEXT
- Devuelve score de relevancia (0 = no match, >0 = match)

**ORDER BY relevance DESC**

- Ordena resultados de mayor a menor relevancia
- Posts más relevantes aparecen primero

**WHERE MATCH(...) AGAINST(...)**

- Filtra solo posts que tienen coincidencias
- Sin esto, devolvería todos los posts con relevance=0

**p.post_type = 'statements'**

- Solo busca en el post type específico
- Statements y personnel se buscan por separado

### Procesamiento de resultados

```php
$search_results = $wpdb->get_results($search_query);

if (!empty($search_results)) {
    $post_ids = wp_list_pluck($search_results, 'ID');

    $args['post__in'] = $post_ids;
    $args['orderby'] = 'post__in'; // Mantiene orden por relevancia
} else {
    $args['post__in'] = array(0); // Query vacía
}

$query = new WP_Query($args);
```

## FULLTEXT vs LIKE

### Búsqueda tradicional (LIKE)

```sql
WHERE meta_value LIKE '%education%'
```

**Problemas:**

- Escanea TODA la tabla secuencialmente
- Muy lento con muchos registros
- Sin concepto de relevancia
- No distingue palabras completas vs parciales

### Búsqueda FULLTEXT

```sql
WHERE MATCH(meta_value) AGAINST('education')
```

**Ventajas:**

- Usa índice pre-calculado (muy rápido)
- Busca palabras completas por defecto
- Score de relevancia automático
- Ignora stopwords
- Escalable a millones de registros
- Complejidad: O(log n) vs O(n)

## Limitaciones de FULLTEXT

### 1. Longitud mínima de palabra

Por defecto: 4 caracteres

- "New" → NO se indexa
- "York" → SÍ se indexa
- "NYC" → NO se indexa

### 2. Stopwords

Palabras muy comunes se ignoran automáticamente:

- the, and, or, but, is, at, which, on, etc.

### 3. Threshold del 50%

Si una palabra aparece en más del 50% de los documentos, se ignora.

- Previene que palabras super comunes dominen los resultados

### 4. Requisitos técnicos

- Requiere MySQL 5.6+ con InnoDB
- WordPress usa InnoDB por defecto (compatible)

## Flujo Completo

### Indexación

```
1. Usuario guarda post de statements/personnel
   ↓
2. Hook save_post se dispara
   ↓
3. Se recopilan título + todos los campos ACF
   ↓
4. Se concatenan en un string único
   ↓
5. Se guarda en meta: _searchable_content
   ↓
6. MySQL actualiza índice FULLTEXT automáticamente
   ↓
7. Tokeniza texto en palabras
   ↓
8. Calcula TF, IDF, longitud
   ↓
9. Guarda en estructura optimizada de índice
```

### Búsqueda

```
1. Usuario escribe "education policy" y busca
   ↓
2. URL cambia a ?search=education+policy
   ↓
3. PHP detecta parámetro search
   ↓
4. Se ejecuta query FULLTEXT en MySQL
   ↓
5. MySQL consulta índice pre-calculado
   ↓
6. Encuentra posts con "education" O "policy"
   ↓
7. Calcula score de relevancia para cada post
   ↓
8. Ordena por relevancia DESC
   ↓
9. Devuelve array de IDs ordenados
   ↓
10. WordPress Query carga posts en ese orden
   ↓
11. Se muestran resultados al usuario
```

## Características Específicas de Implementación

### Solo post types específicos

```php
WHERE p.post_type = 'statements'
```

- Statements y personnel se indexan por separado
- Cada uno tiene su propia búsqueda independiente

### Exclusión mutua con filtros

- Si hay búsqueda activa, filtros se resetean a "All"
- Si hay filtro activo, búsqueda se limpia
- Evita confusión de "¿qué está filtrando qué?"

### Conteo preciso

```php
$term_count = new WP_Query([
    'post_type' => $post_type,
    'tax_query' => [/* filtro específico */]
]);
```

- Cada filtro muestra conteo solo del post_type actual
- Si filtro tiene 0 posts, no se muestra

### Performance

- Índice se crea una sola vez al activar el tema
- Se actualiza automáticamente al guardar posts
- Búsquedas son O(log n) incluso con miles de posts
- No hay impacto en velocidad de carga normal

## Archivos Principales

**Backend (Indexación y Búsqueda):**

- `functions-includes/search-indexing.php` - Indexación automática
- `partials/statements-list.php` - Búsqueda en statements
- `partials/personnel-list.php` - Búsqueda en personnel
- `partials/components/component-archive-sidebar.php` - Conteo de filtros

**Frontend (Interfaz):**

- `partials/components/component-archive-search.php` - Input de búsqueda
- `js/globals.js` - Interactividad (cruz/flecha)
- `scss/main/pages/_archive-filters.scss` - Estilos

## Resumen Técnico

**Indexación:**

- Automática en hook save_post
- Junta título + ACF en string único
- MySQL crea índice invertido de palabras
- Solo para statements y personnel

**Búsqueda:**

- Query MATCH AGAINST en índice FULLTEXT
- Relevancia automática con TF-IDF
- Orden por score de relevancia DESC
- Filtrado por post_type específico

**Performance:**

- O(log n) con índice FULLTEXT
- O(n) con búsqueda LIKE tradicional
- Rápido incluso con 10,000+ posts
- Relevancia calculada sin código extra
