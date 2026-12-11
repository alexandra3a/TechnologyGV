const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css', [
        require('postcss-import'),
        require('tailwindcss'),
        require('autoprefixer'),
    ]);

mix.scripts(['public/app/js/jquery-3.3.1.min.js'
    ,'public/app/js/jquery.validate.js'
    ,'public/app/js/jquery-confirm.js'
    ,'public/app/plugins/fancybox/jquery.fancybox.min.js'
    ,'public/app/plugins/numeric/jquery.numeric.js'
    ,'public/app/js/toastr.js'
    ,'public/app/plugins/jQueryUI/jquery-ui.min.js'
    ,'public/app/plugins/cropme/cropme.min.js'
    ,'public/app/js/base.js']
,'public/js/all.js');

if (mix.inProduction()) {
    mix.version();
}
