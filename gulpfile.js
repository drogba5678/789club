// Load plugins
const cleanCSS = require("gulp-clean-css");
const gulp = require("gulp");
const rename = require("gulp-rename");
const uglify = require('gulp-uglify-es').default;
const concat = require("gulp-concat");
const babel = require('gulp-babel');
const pkg = require('./package.json');

const cssPath = [
  './public/vendor/bootstrap/css/bootstrap.min.css',
  './css/all.css',
  './css/normalize.css',
  './css/nano.css',
  './css/style.css'
];
const jsPath = [
  './public/vendor/bootstrap/js/bootstrap.min.js',
  './js/jquery.nanoscroller.min.js',
  './js/jquery.validate.min.js',
  './js/jquery.form.validate.js',
  './js/nanoplayer.4.min.js',
  './js/ua-parser.min.js',
  './js/staging.js',
  './js/app.sdfsdfdsfsf.js'
];
const jsPathHd = [
  './public/vendor/jquery/jquery.min.js',
  './js/cryptojs.min.js',
  './js/conf.js',
  './js/ua-parser.min.js',
  './js/re.js'
];

const jslc = [
  './js/lc.js'
];
// CSS task
function css() {
  return gulp
    .src(cssPath)
    .pipe(concat('style.min.css'))
    .pipe(cleanCSS())
    .pipe(gulp.dest("./public/build"))
}

// JS task
function js() {
  return gulp
    .src(jsPath)
    .pipe(babel())
    .pipe(uglify())
    .pipe(concat('app.min.js'))
    .pipe(gulp.dest('./public/build'))
}
function jsHd() {
  return gulp
    .src(jsPathHd)
    .pipe(babel())
    .pipe(uglify())
    .pipe(concat('apphd.min.js'))
    .pipe(gulp.dest('./public/build'))
}
function jsLc() {
  return gulp
    .src(jslc)
    .pipe(babel())
    .pipe(uglify())
    .pipe(concat('lc.min.js'))
    .pipe(gulp.dest('./public/build'))
}
// Watch files
function watchFiles() {
  gulp.watch(cssPath, css);
  gulp.watch(jsPath, js);
  gulp.watch(jsPathHd, jsHd);
  gulp.watch(jslc, jsLc);
}

gulp.task("default", gulp.parallel(css, js, jsHd, jsLc));
gulp.task("dev", gulp.parallel(watchFiles));

