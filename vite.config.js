import { defineConfig } from 'vite';

export default defineConfig({
  build: {
    outDir: 'wp-content/themes/timber-blocks-theme/assets',
    emptyOutDir: false,
    rollupOptions: {
      input: {
        app: 'wp-content/themes/timber-blocks-theme/src/scripts/app.js',
        'app-style': 'wp-content/themes/timber-blocks-theme/src/styles/app.scss',
        editor: 'wp-content/themes/timber-blocks-theme/src/styles/editor.scss',
        'hero-banner-style': 'wp-content/themes/timber-blocks-theme/blocks/hero-banner/style.scss',
        // 'hero-slideshow-script': 'wp-content/themes/timber-blocks-theme/blocks/hero-slideshow/index.js',
        'hero-slideshow-style': 'wp-content/themes/timber-blocks-theme/blocks/hero-slideshow/style.scss',
        'split-content-style': 'wp-content/themes/timber-blocks-theme/blocks/split-content/style.scss',
        'text-block-style': 'wp-content/themes/timber-blocks-theme/blocks/text/style.scss',
        'image-block-style': 'wp-content/themes/timber-blocks-theme/blocks/image/style.scss',
        'video-block-style': 'wp-content/themes/timber-blocks-theme/blocks/video/style.scss',
        'slideshow-style': 'wp-content/themes/timber-blocks-theme/blocks/slideshow/style.scss',
        'grid-gallery-style': 'wp-content/themes/timber-blocks-theme/blocks/grid-gallery/style.scss',
        'google-map-style': 'wp-content/themes/timber-blocks-theme/blocks/google-map/style.scss',
        'accordion-style': 'wp-content/themes/timber-blocks-theme/blocks/accordion/style.scss',
        'call-to-action-style': 'wp-content/themes/timber-blocks-theme/blocks/call-to-action/style.scss',
        'card-grid-style': 'wp-content/themes/timber-blocks-theme/blocks/card-grid/style.scss',
      },
      output: {
        entryFileNames: 'js/[name].js',
        assetFileNames: (assetInfo) => {
          if (assetInfo.name && assetInfo.name.endsWith('.css')) {
            return 'css/[name][extname]';
          }
          return 'assets/[name][extname]';
        },
      },
    },
  },
});
