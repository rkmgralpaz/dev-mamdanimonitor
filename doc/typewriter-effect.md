# Efecto Typewriter (Máquina de escribir)

Sistema para animar texto palabra por palabra.

## Uso

Agregar el atributo `data-animate-text="typewriter"` a cualquier contenedor de texto.

```html
<div class="mi-texto" data-animate-text="typewriter">
    Este texto aparecerá palabra por palabra.
</div>
```

## Implementación Global (Automática)

El efecto ya está configurado globalmente en el tema (`scss/main/globals/_animate.scss`).

1.  **Activación**: Al agregar el atributo, JS divide el texto en `<span>`.
2.  **Animación**: Al entrar en pantalla (Scroll), el texto aparece automáticamente.

### Personalización (Opcional)

Si necesitas alterar el comportamiento (ej. disparar en `hover` en lugar de scroll, como en el Testimonio Imagen), debes sobrescribir los estilos globales:

```scss
.mi-componente {
    // 1. Ocultar el efecto global de 'is-visible'
    &.is-visible .word-reveal {
        opacity: 0 !important;
    }

    // 2. Definir tu propio trigger (ej. hover)
    &:hover .word-reveal {
        opacity: 1 !important;
        transform: translateY(0);
        
        // Loop de delay (ajusta el número según longitud de texto)
        @for $i from 1 through 200 {
            &:nth-child(#{$i}) {
                transition-delay: #{0.1 + ($i * 0.03)}s;
            }
        }
    }
}
```
