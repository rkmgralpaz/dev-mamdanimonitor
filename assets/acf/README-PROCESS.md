# NOTA PARA IA - ACF Flexible Layout Thumbnails

## Proceso automático

**IMPORTANTE**: Preguntar al usuario si quiere GIF o WebP antes de procesar.

### Imagen única → WebP

Cuando encuentres una imagen en `assets/acf/temp/`:

1. Pregunta el nombre del layout si no es obvio
2. Convierte a WebP: `cwebp -q 85 "imagen.png" -o "../acf-flex-content-thumb-{nombre}.webp"`
3. Elimina el archivo original de `temp/`
4. Agrega entrada en `acf-flex-content-thumb-alt-texts.json` con descripción breve del uso

### Múltiples imágenes → GIF animado

Cuando encuentres múltiples imágenes para crear un GIF:

1. Pregunta el nombre del layout
2. **Orden de imágenes**:
   - Si están enumeradas (1.png, 2.png, etc.): usar ese orden
   - Si NO están enumeradas: ordenar por fecha de creación (cronológico)
3. Crea GIF: `magick -delay 100 -loop 0 imagen1.png imagen2.png ... -resize 1200x -colors 128 ../acf-flex-content-thumb-{nombre}.gif`
   - `-delay 100` = 1 segundo por frame
   - `-resize 1200x` = mantiene calidad visual
   - `-colors 128` = balance calidad/tamaño
4. Elimina archivos originales de `temp/`
5. Agrega entrada en `acf-flex-content-thumb-alt-texts.json`

## Estructura

- **Temporal**: `assets/acf/temp/` (usuario deja capturas aquí)
- **Final**: `assets/acf/` (thumbnails en WebP)
- **Alt texts**: `assets/acf/acf-flex-content-thumb-alt-texts.json`

## Patrón de nombres

```
acf-flex-content-thumb-{nombre}.webp
```

## Formato alt-text JSON

Descripciones breves y prácticas del layout **(en inglés)**:

```json
{
  "acf-flex-content-thumb-{nombre}": "Brief description of what the layout does"
}
```
