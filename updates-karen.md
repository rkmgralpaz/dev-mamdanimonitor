## Cambios para paletas de colores secuencial 

### 1. En [`partials/new-yorkers/archive-layout-dispatcher.php`](./partials/new-yorkers/archive-layout-dispatcher.php)
Pegar esto arriba de todo

```php
if (!function_exists('ny_get_sequential_palette')) {
    function ny_get_sequential_palette() {
        static $ny_palette_index = 0;
        $palettes = [
            ['theme' => 'theme--1', 'mode' => 'theme--mode-bright'],
            ['theme' => 'theme--2', 'mode' => 'theme--mode-light'],
            ['theme' => 'theme--3', 'mode' => 'theme--mode-light'],
            ['theme' => 'theme--4', 'mode' => 'theme--mode-light'],
        ];
        $palette = $palettes[$ny_palette_index % count($palettes)];
        $ny_palette_index++;
        return $palette;
    }
}
```

### 2. En [`partials/new-yorkers/testimonial-text.php`](./partials/new-yorkers/testimonial-text.php) y [`testimonial-image.php`](./partials/new-yorkers/testimonial-image.php)
Borrar todo el bloque viejo que dice `Random Theme Generator` y agregar esto:

```php
    $palette = ny_get_sequential_palette();
    $test_theme_class = $palette['theme'];
    $test_mode_class = $palette['mode'];
    $animate_delay = $animate_delay ?? 0;
```

## Agregar Cursor "view-more" a Imágenes
En [`partials/new-yorkers/testimonial-image.php`](./partials/new-yorkers/testimonial-image.php), agregar el atributo `data-cursor="view-more"` al div principal:

```php
<div class="new-yorkers-item__testimonial new-yorkers-item__testimonial--image" 
     data-animate="fade-up" 
     ... 
     data-cursor="view-more">
```

## Cambio de color del cursor en Bright Theme
Para que el cursor cambie a azul oscuro (`#0122aa`) cuando está sobre el fondo azul brillante, se modificó el JS para registrar el tema y el CSS para aplicar el color:

**En [`scss/main/globals/_cursor.scss`](./scss/main/globals/_cursor.scss):**
```scss
.type-new-yorkers .custom-cursor {
    &.theme--1.theme--mode-bright {
        --cursor-bg: #0122aa;
    }
}
```


