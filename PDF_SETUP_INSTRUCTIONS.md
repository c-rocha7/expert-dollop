# Configuração do PDFTron WebViewer com Laravel Sail

## Sobre a Implementação

Sua implementação do PDFTron WebViewer está pronta e funcionando! O projeto foi configurado para trabalhar com:

- ✅ **Laravel 12** com Sail (Docker)
- ✅ **Vite** para bundling
- ✅ **PDFTron WebViewer 11.7.1**
- ✅ **Tailwind CSS 4** para styling
- ✅ **Testes Pest** para validação

## URLs Disponíveis

- **Visualizador PDF**: http://localhost/pdf
- **Carregamento direto**: http://localhost/pdf/nome-do-arquivo.pdf

## Configuração da Chave de Licença

⚠️ **IMPORTANTE**: Para usar o PDFTron WebViewer em produção, você precisa obter uma chave de licença:

1. Acesse: https://apryse.com/
2. Crie uma conta ou faça login
3. Obtenha sua chave de trial/licença
4. Edite o arquivo `resources/js/pdf-viewer.js`, linha ~31:

```javascript
const defaultOptions = {
    path: '/build/lib/webviewer',
    licenseKey: 'SUA_CHAVE_AQUI', // Substitua 'YOUR_LICENSE_KEY' pela sua chave real
    initialDoc: null,
    ...options
};
```

## Comandos Docker/Sail

```bash
# Construir assets (desenvolvimento)
./vendor/bin/sail npm run dev

# Construir assets (produção)
./vendor/bin/sail npm run build

# Executar testes
./vendor/bin/sail artisan test

# Executar testes específicos do PDF
./vendor/bin/sail artisan test --filter=PdfViewerTest

# Iniciar containers
./vendor/bin/sail up -d

# Parar containers
./vendor/bin/sail down
```

## Funcionalidades Implementadas

### 1. Controller (`app/Http/Controllers/PdfController.php`)
- `index()`: Página principal do visualizador
- `show($filename)`: Carregamento direto de PDF específico

### 2. View (`resources/views/pdf/viewer.blade.php`)
- Interface responsiva com Tailwind CSS
- Upload de arquivos via input
- Container para o WebViewer
- Suporte a dark mode

### 3. JavaScript (`resources/js/pdf-viewer.js`)
- Classe `PdfViewerManager` para gerenciar o WebViewer
- Inicialização automática
- Upload de arquivos
- Navegação por páginas
- Event listeners configurados

### 4. Configuração Vite (`vite.config.js`)
- Plugin `vite-plugin-static-copy` configurado
- Assets do WebViewer copiados para `/build/lib/webviewer`

## Como Usar

1. Acesse http://localhost/pdf
2. Clique em "Carregar PDF" e selecione um arquivo
3. O PDF será exibido no WebViewer com todas as funcionalidades disponíveis

## Estrutura de Arquivos PDF

Os PDFs podem ser armazenados em:
- `storage/app/public/pdfs/` (acessível via `/storage/pdfs/nome.pdf`)
- Upload direto via interface web

## Próximos Passos

1. **Obter chave de licença** do PDFTron
2. **Customizar interface** conforme necessário
3. **Adicionar funcionalidades específicas**:
   - Anotações
   - Assinatura digital
   - Formulários
   - Marca d'água
4. **Implementar autenticação** se necessário
5. **Configurar storage** para upload de PDFs

## Troubleshooting

- Se o WebViewer não carregar, verifique se executou `./vendor/bin/sail npm run build`
- Se assets não foram encontrados, verifique os arquivos em `public/build/lib/webviewer/`
- Para problemas de permissão, execute `./vendor/bin/sail artisan storage:link`

## Testes

Execute os testes para validar a implementação:

```bash
./vendor/bin/sail artisan test --filter=PdfViewerTest
```

✅ Todos os testes devem passar, validando que a implementação está funcionando corretamente.
