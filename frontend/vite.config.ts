import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { resolve } from 'node:path';

export default defineConfig({
  plugins: [react()],
  root: resolve(__dirname),
  server: {
    port: 5173,
    strictPort: true,
    fs: { allow: [resolve(__dirname, '..')] },
  },
  resolve: {
    dedupe: ['react', 'react-dom', 'react-router-dom'],
  },
});
