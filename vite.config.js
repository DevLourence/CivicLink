import { defineConfig } from 'vite'
import fs from 'fs'
import path from 'path'

export default defineConfig({
    base: './', // Ensures assets are linked relatively for XAMPP/Apache
    build: {
        outDir: 'dist',
    },
    plugins: [
        {
            name: 'php-mock-preview',
            configureServer(server) {
                server.middlewares.use((req, res, next) => {
                    if (req.url.endsWith('.php') || req.url.includes('.php?')) {
                        res.setHeader('Content-Type', 'text/html');
                        try {
                            const fileUrl = req.url.split('?')[0];
                            const filePath = path.join(process.cwd(), fileUrl);
                            if (fs.existsSync(filePath)) {
                                let content = fs.readFileSync(filePath, 'utf-8');
                                // Convert PHP echos to clean raw text placeholder to avoid breaking HTML attributes
                                content = content.replace(/<\?php\s+echo[\s\S]*?\?>/g, 'Data');
                                // Strip other PHP logic blocks
                                content = content.replace(/<\?php[\s\S]*?\?>/g, '');
                                res.end(content);
                                return;
                            }
                        } catch (e) {
                            console.error("Vite PHP Mock Error:", e);
                        }
                    }
                    next();
                });
            }
        }
    ]
})
