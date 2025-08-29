import { copyFileSync, mkdirSync, existsSync } from 'fs';
import { join, dirname } from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);

// Função para copiar diretório recursivamente
import { cpSync } from 'fs';

const sourceDir = join(__dirname, 'node_modules/@pdftron/webviewer/public');
const targetDir = join(__dirname, 'public/build/webviewer');

try {
    // Criar diretório de destino se não existir
    if (!existsSync(targetDir)) {
        mkdirSync(targetDir, { recursive: true });
    }

    // Copiar arquivos
    cpSync(sourceDir, targetDir, { recursive: true });

    console.log('WebViewer files copied successfully!');
} catch (error) {
    console.error('Error copying WebViewer files:', error);
    process.exit(1);
}
