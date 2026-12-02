import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'
import { defineConfig } from 'vite'

// https://vite.dev/config/
export default defineConfig(({ command }) => ({
  base: command === 'build' ? '/spa/' : '/',
  plugins: [
    tailwindcss(),
    react()
  ],
  build: {
    outDir: '../backend/public/spa',
    emptyOutDir: true,
    copyPublicDir: false,
  },
  server: {
    port: 6600,
    proxy: {
      '/api': {
        target: 'http://127.0.0.1:6610',
        changeOrigin: true,
      },
      '/media': {
        target: 'http://127.0.0.1:6610',
        changeOrigin: true,
      },
    },
  },
}))
