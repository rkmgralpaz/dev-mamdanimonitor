<?php

// Agrega estilos personalizados para el admin de ACF / Adds custom styles for ACF admin
function my_acf_admin_head()
{
?>
    <style type="text/css">
        /* 
        hace fijo el alto de las tabs (creo que en la nueva versión de acf ya no hace falta)
        .acf-postbox.seamless>.acf-fields>.acf-tab-wrap {
            height: 46px !important;
        } 
        */

        /* custom add media button (dentro de la toolbar del editor de texto) */
        .mce-custom-media-button {
            border-color: #2271b1 !important;
        }

        .mce-custom-media-button button {
            color: #2271b1 !important;
            padding-left: 5px !important;
            padding-right: 6px !important;
        }

        .mce-custom-media-button button .mce-txt {
            vertical-align: middle;
        }

        .mce-custom-media-button button i {
            padding-right: 5px !important;
            transform: translateY(1px) !important;
        }

        .mce-custom-media-button button i:before {
            font: normal 18px/1 dashicons !important;
            content: "\f104" !important;
            color: #2271b1 !important;
        }

        .mce-custom-media-button button:hover {
            color: white !important;
            background-color: #2271b1 !important;
        }

        .mce-custom-media-button button:hover i:before {
            color: white !important;
        }

        /* hace lo menos alto posible un campo de texto  wysiwyg */
        .wysiwyg-small-height iframe {
            max-height: 203px !important;
        }

        .mce-fullscreen .wysiwyg-small-height iframe {
            max-height: none !important;
        }

        /* hace más alto un campo de texto  wysiwyg */
        .wysiwyg-large-height iframe {
            max-height: 596px !important;
            height: 596px !important;
        }

        .mce-fullscreen .wysiwyg-large-height iframe {
            max-height: none !important;
        }

        /* elimina la tool de resize a los fields wysiwyg y textarea */
        .no-resize .mce-flow-layout-item.mce-last.mce-resizehandle {
            display: none !important;
        }

        .no-resize textarea {
            resize: none !important;
        }

        /* pone el textarea con estilo tipo code editor (se usa para embeds) */
        .text-code textarea,
        .text-code input {
            font-family: monospace;
            background: black;
            color: white;
        }

        .text-code.full-width {
            width: 100% !important;
        }

        /* message_divisor: se usa un divisor para crear separacion */
        .message_divisor {
            padding: 0 !important;
            margin: 0 !important;
            border-top-width: 0px !important;
            min-height: 0 !important;
        }

        .message_divisor .acf-label {
            padding: 0 !important;
            margin: 0 !important;

        }

        /* hace más alto el campo tipo relationship */
        .acf-realtionship-large .acf-relationship {
            height: 500px;
        }

        .acf-realtionship-large .acf-relationship .selection {
            height: 100%;
            height: calc(100% - 45px);
        }

        .acf-realtionship-large .acf-relationship .selection .choices,
        .acf-realtionship-large .acf-relationship .selection .values {
            height: 100%;
        }

        .acf-realtionship-large .acf-relationship .selection .choices ul,
        .acf-realtionship-large .acf-relationship .selection .values ul {
            height: 100%;
            height: calc(100% - 10px);
        }

        /* oculta fields */
        .acf-field.hide-field {
            display: none;
        }

        /* resetea un campo para que quede fuera de un acf tipo tab */
        .acf-out-of-tab {
            display: block !important;
        }

        /*  estilos para cuando es necesario meter fields clon dentro de un cf group para poder aplicarle lógica condicional (mostrar/ocultar dependiendo otros campos) */
        .clone-group {
            padding: 0 !important;
        }

        .clone-group .acf-label {
            margin: 0 !important;
        }

        .clone-group .acf-fields.-border {
            border: 1px solid transparent !important;
        }

        .clone-group .acf-fields.-top.-border {
            /* top: 4px; */
        }

        .clone-group.clon-items-min-width-50 .acf-field {
            min-width: 33.33% !important;
        }

        /* fin */

        /* texto rico para blog, con boton media (oculta el original, deja el customizado) / 
     Rich blog text, with media button (hide the original, leave the customized one)   */
        .content-with-media .wp-editor-tools {
            display: none;
        }

        /* selector de taxonomía agrupado en 4 columnas / Taxonomy selector grouped in 4 columns */
        .acf-taxonomy-selector-grouped,
        .acf-field-taxonomy-selector-grouped>.acf-input,
        .acf-field[data-name*="taxonomy"]>.acf-input>.acf-taxonomy-selector-grouped {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            width: 100%;
        }

        /* Asegurar que funcione dentro de repeaters */
        .acf-repeater .acf-taxonomy-selector-grouped,
        .acf-repeater .acf-field-taxonomy-selector-grouped>.acf-input {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        /* Los elementos hijos deben tomar todo el ancho disponible */
        .acf-taxonomy-selector-grouped>*,
        .acf-field-taxonomy-selector-grouped>.acf-input>* {
            width: 100%;
            min-width: 0;
        }

        @media screen and (max-width: 1400px) {

            .acf-taxonomy-selector-grouped,
            .acf-field-taxonomy-selector-grouped>.acf-input,
            .acf-repeater .acf-taxonomy-selector-grouped {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media screen and (max-width: 1024px) {

            .acf-taxonomy-selector-grouped,
            .acf-field-taxonomy-selector-grouped>.acf-input,
            .acf-repeater .acf-taxonomy-selector-grouped {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media screen and (max-width: 640px) {

            .acf-taxonomy-selector-grouped,
            .acf-field-taxonomy-selector-grouped>.acf-input,
            .acf-repeater .acf-taxonomy-selector-grouped {
                grid-template-columns: 1fr;
            }
        }

        /* ACF Error Messages - Remove paragraph margins */
        .acf-error-message p {
            margin: 0 !important;
        }

        #dashboard_boxes .acf-flexible-content>.acf-actions .acf-button,
        #dashboard_boxes .acf-fc-top-actions .acf-separator{
            display: none;
        }
        #dashboard_boxes .acf-flexible-content .layout .acf-fc-layout-actions-wrap .acf-fc-layout-controls > a{
            display: none;
        }

        .acf-field.inner-with-25 > *,
        .acf-field.inner-width-25 > *{/* por error de tipeo quedó en algunos lugares como 'with' en vez de 'width' */
            width: 25%;
        }
        .acf-field.inner-with-33 > *,
        .acf-field.inner-width-33 > *{
            width: 33.33%;
        }
        .acf-field.inner-with-50 > *,
        .acf-field.inner-width-50 > *{
            width: 50%;
        }
        .acf-field.inner-with-66 > *,
        .acf-field.inner-width-66 > *{
            width: 66.66%;
        }
        .acf-field.inner-with-75 > *,
        .acf-field.inner-width-75 > *{
            width: 75%;
        }
        
        .acf-field.closed-captions textarea{
            background-color: #f1f1f1;
            color: #2c3338;
            /* background-color: #333;
            color: #e5e5e5; */
            font-family: monospace;
        }

        
        .acf-field.acf-field-group.group-bg-color{
            background-color: #f9f9f9 !important;
            border-top: none;
        }
        /* ajusta los estilos del dashboard de ADL para mejorar el layout interno y la visualización de los field grupos anidados) */
        #dashboard-boxes .acf-field.acf-field-group.group-bg-color-childs .acf-field:not(.acf-field-group){
            background-color: #f9f9f9 !important;
            /* border-top: none; */
        }
        #dashboard-boxes .acf-field.acf-field-group.group-bg-color-childs .acf-field:not(.acf-field-group) .acf-clone-fields{
            border-top: solid 1px #ccd0d4;
        }
        #dashboard-boxes .acf-field.acf-field-group.group-bg-color-childs .acf-field:not(.acf-field-group) .acf-clone-fields,
        #dashboard-boxes .acf-field.acf-field-group.group-bg-color-childs .acf-field:not(.acf-field-group) .acf-clone-fields .acf-field{
            background-color: white !important;
        }

    </style>

<?php
}


?>