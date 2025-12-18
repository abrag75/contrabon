const mix = require('laravel-mix');
const glob = require('glob');

// Tambahan konfigurasi agar webpack gak error resolve.*
mix.webpackConfig({
    resolve: {
        extensions: ['.*', '.wasm', '.mjs', '.js', '.jsx', '.json']
    }
});

// Compile semua file JS (rekursif)
glob.sync('resources/js/**/*.js').forEach(file => {
    mix.js(file, 'public/js');
});

// Compile CSS utama (kalau ada)
mix.postCss('resources/css/app.css', 'public/css');

// Production mode: aktifkan cache-busting
if (mix.inProduction()) {
    mix.sourceMaps(true, 'source-map').version();
}
