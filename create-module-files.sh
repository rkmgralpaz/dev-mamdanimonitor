#!/bin/bash

# Habilitar depuración para detectar errores si ocurren
set -e

# Verificar si se pasó un argumento (nombre)
if [ -z "$1" ]; then
    echo "Error: Debes proporcionar un nombre."
    exit 1
fi

# Preguntar si es un módulo, una página o un componente
read -p "¿Es un módulo, una página o un componente? (module/page/component): " TYPE
TYPE=$(echo "$TYPE" | tr '[:upper:]' '[:lower:]') # Convertir a minúsculas

if [[ "$TYPE" != "module" && "$TYPE" != "page" && "$TYPE" != "component" ]]; then
    echo "Error: Opción inválida. Usa 'module', 'page' o 'component'."
    exit 1
fi

NAME="$1"

# Validar el nombre (que no contenga caracteres raros)
if [[ ! "$NAME" =~ ^[a-zA-Z0-9_-]+$ ]]; then
    echo "Error: El nombre contiene caracteres no válidos."
    exit 1
fi

# Configurar rutas según el tipo
case "$TYPE" in
  page)
    PREFIX="page"
    PATH_PREFIX="pages"
    SCSS_IMPORT_FILE="scss/main/_pages.scss"
    ;;
  module)
    PREFIX="block"
    PATH_PREFIX="blocks"
    SCSS_IMPORT_FILE="scss/main/_blocks.scss"
    ;;
  component)
    PREFIX="component"
    PATH_PREFIX="components"
    SCSS_IMPORT_FILE="scss/main/_components.scss"
    ;;
esac

# Rutas de los archivos
SCSS_FILE="scss/main/${PATH_PREFIX}/_${PREFIX}-${NAME}.scss"
JS_FILE="js/layouts/${PATH_PREFIX}/${PREFIX}-${NAME}.js"
PHP_FILE="partials/${PATH_PREFIX}/${PREFIX}-${NAME}.php"
MAIN_JS="js/main.js"

# Crear directorios si no existen
mkdir -p "scss/main/${PATH_PREFIX}" "js/layouts/${PATH_PREFIX}" "partials/${PATH_PREFIX}"

# Crear archivo SCSS
if [ ! -f "$SCSS_FILE" ]; then
    echo " " > "$SCSS_FILE"
    echo "Archivo SCSS creado: $SCSS_FILE"
else
    echo "El archivo SCSS ya existe: $SCSS_FILE"
fi

# Crear archivo JS
if [ ! -f "$JS_FILE" ]; then
    echo -e "const startModule = (block) => {\n  block.classList.add('loaded');\n};\n\nexport { startModule };" > "$JS_FILE"
    echo "Archivo JS creado: $JS_FILE"
else
    echo "El archivo JS ya existe: $JS_FILE"
fi

# Crear archivo PHP
if [ ! -f "$PHP_FILE" ]; then
    touch "$PHP_FILE"
    echo "Archivo PHP creado: $PHP_FILE"
else
    echo "El archivo PHP ya existe: $PHP_FILE"
fi

# Añadir importación SCSS al archivo correspondiente
IMPORT_LINE="@forward '${PATH_PREFIX}/${PREFIX}-${NAME}';"
if ! grep -q "$IMPORT_LINE" "$SCSS_IMPORT_FILE"; then
    echo -e "\n$IMPORT_LINE" >> "$SCSS_IMPORT_FILE"
    echo "Importación SCSS añadida: $IMPORT_LINE"
else
    echo "La importación SCSS ya existe: $IMPORT_LINE"
fi

# Añadir módulo al main.js
JS_MODULE_ENTRY="{ selector: '.${PREFIX}-${NAME}', src: './layouts/${PATH_PREFIX}/${PREFIX}-${NAME}.js?ver='+siteVersion },"
if ! grep -q "$JS_MODULE_ENTRY" "$MAIN_JS"; then
    sed -i '' "/jsModules: \[/a\\
    $JS_MODULE_ENTRY
    " "$MAIN_JS"
    echo "Entrada JS añadida a main.js: $JS_MODULE_ENTRY"
else
    echo "La entrada JS ya existe en main.js."
fi

# Mensaje de éxito
echo "¡${PREFIX^} '${NAME}' creado exitosamente! "