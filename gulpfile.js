'use strict';

const gulp = require('gulp');
const sass = require('gulp-dart-sass');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');
const { pipeline } = require('stream');
const browserSync = require('browser-sync').create();
const reload = browserSync.reload;


exports.serve = () => {
  browserSync.init({
    proxy: 'http://localhost:10022/',
    host: '192.168.100.96',
    open: false,
    notify: false
  })
  gulp.watch('./scss/framework/*.scss', buildStyles)
  gulp.watch('./scss/framework/variables/*.scss', buildStyles)
  gulp.watch('./scss/main/blocks/*.scss', buildStyles)
  gulp.watch('./scss/main/globals/*.scss', buildStyles)
  gulp.watch('./scss/main/pages/*.scss', buildStyles)
  gulp.watch('./scss/main/new-yorkers/*.scss', buildStyles)
  gulp.watch('./scss/main/components/*.scss', buildStyles)
  gulp.watch('./scss/main/themes/*.scss', buildStyles)
  gulp.watch('./scss/main/*.scss', buildStyles)
  gulp.watch('./scss/*.scss', buildStyles)
  gulp.watch('./js/acf/*.js', buildScripts)
  gulp.watch('./js/layouts/blocks/*.js', buildScripts)
  gulp.watch('./js/layouts/components/*.js', buildScripts)
  gulp.watch('./js/layouts/globals/*.js', buildScripts)
  gulp.watch('./js/layouts/pages/*.js', buildScripts)
  gulp.watch('./js/layouts/header.js', buildScripts)
  gulp.watch('./js/layouts/footer.js', buildScripts)
  gulp.watch('./js/globals.js', buildScripts)
  gulp.watch('./js/utils.js', buildScripts)
  gulp.watch('./js/main.js', buildScripts)
  gulp.watch("**/*.php").on("change", reload);
}


const buildStyles = () => gulp.src('./scss/*.scss')
  .pipe(sass.sync({ outputStyle: 'compressed' }))
  .pipe(gulp.dest('./'))
  .pipe(browserSync.stream())


const buildScripts = (cb) => {
  return pipeline(
    gulp.src(['./js/main.js', './js/utils.js']),
    uglify(),
    rename((path) => {
      path.basename += '.min';
    }),
    gulp.dest('./js/'),
    (err) => {
      if (err) return cb(err);
      browserSync.reload();
      cb();
    }
  );
};

exports.buildScripts = buildScripts;
exports.buildStyles = buildStyles;
exports.default = gulp.series(buildStyles, buildScripts);
