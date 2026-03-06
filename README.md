# dev-mamdanimonitor

Theme principal del sitio WordPress ADL Monitor (Mamdani Monitor).

## Desarrollo Local

- **Proyecto Local**: `/Users/rebecakarenmossetto/Local Sites/dev-mamdanimonitor/app/public/wp-content/themes/adl-monitor/`
- **URL local**: http://dev-mamdanimonitor.local
- **Theme name**: adl-monitor

## Workflow

1. **Cambios en GitHub**: Se hacen vía Claude o manualmente en este repo
2. **Pull local**: `git pull origin main` desde `~/github-repos/dev-mamdanimonitor`
3. **Deploy a producción**: FTP manual al servidor de producción

## Scripts disponibles

```bash
# Compilar Sass (watch mode - compressed)
npm run sass

# Instalar dependencias
npm install
```

## Estructura del Theme

Este theme usa:
- **Gulp 5** + **Dart Sass** para compilación de assets
- **ACF Pro** para flexible content page building
- **ES6 dynamic module loading** para JavaScript
- Ver `CLAUDE.md` en el theme para documentación completa de arquitectura

## Build Commands

```bash
# Install dependencies
npm install

# Start development with BrowserSync live reload (proxies localhost:10022)
npx gulp watch

# Build compiled CSS and minified JS
npx gulp build

# Compile SCSS only
npx gulp sass

# Minify JS only
npx gulp scripts
```

## Notas

- `node_modules/` está excluido del repo (ver `.gitignore`)
- BrowserSync proxies `http://localhost:10022/` (Local by Flywheel)
- Compiled output: `style.css` y `main.min.js` / `utils.min.js` en theme root
