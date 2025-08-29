# Laravel PDF Viewer com PDFTron WebViewer

Este projeto demonstra como integrar o PDFTron WebViewer em uma aplicação Laravel para visualização e manipulação de arquivos PDF.

## Funcionalidades

- **Visualização de PDF**: Interface moderna para visualizar arquivos PDF
- **Upload de arquivos**: Faça upload de seus próprios PDFs
- **Drag & Drop**: Arraste e solte arquivos PDF diretamente na interface
- **Anotações**: Ferramentas para anotar e marcar PDFs (recursos do PDFTron)
- **Busca**: Busca de texto dentro dos documentos PDF
- **Zoom e navegação**: Controles completos de visualização

## Tecnologias Utilizadas

- **Laravel 11**: Framework PHP
- **PDFTron WebViewer**: Biblioteca JavaScript para visualização de PDF
- **Tailwind CSS**: Framework CSS para estilização
- **Vite**: Build tool para assets frontend

## Instalação

### 1. Clone o repositório
```bash
git clone <url-do-repositorio>
cd pdf-view
```

### 2. Instale as dependências
```bash
# Dependências PHP
composer install

# Dependências Node.js
npm install
```

### 3. Configure o ambiente
```bash
# Copie o arquivo de ambiente
cp .env.example .env

# Gere a chave da aplicação
php artisan key:generate

# Configure o banco de dados no .env (se necessário)
```

### 4. Configure o PDFTron WebViewer
```bash
# Os arquivos do WebViewer são copiados automaticamente durante npm install
# Mas você pode executar manualmente se necessário:
node copy-webviewer.js
```

### 5. Configure storage
```bash
# Crie o link simbólico para storage
php artisan storage:link

# Crie os diretórios necessários
mkdir -p storage/app/public/pdfs
```

### 6. Build dos assets
```bash
npm run build
```

### 7. Inicie o servidor
```bash
php artisan serve
```

## Licença do PDFTron

**IMPORTANTE**: O PDFTron WebViewer requer uma licença para uso em produção. 

- Para desenvolvimento e teste, você pode usar sem licença (com marca d'água)
- Para produção, você precisa obter uma licença em: https://www.pdftron.com/

Para configurar sua licença, edite o arquivo `resources/views/pdf/viewer.blade.php` e substitua:
```javascript
licenseKey: 'your-license-key-here'
```

## Estrutura do Projeto

```
├── app/Http/Controllers/PDFController.php    # Controller para operações PDF
├── resources/views/pdf/viewer.blade.php     # View principal do viewer
├── routes/web.php                           # Rotas da aplicação
├── public/build/webviewer/                  # Arquivos do PDFTron WebViewer
├── storage/app/public/pdfs/                 # Diretório de armazenamento dos PDFs
└── copy-webviewer.js                        # Script para copiar arquivos do WebViewer
```

## Rotas Disponíveis

- `GET /` - Página inicial
- `GET /pdf-viewer` - Interface do visualizador de PDF
- `POST /pdf/upload` - Upload de arquivos PDF
- `GET /pdf/serve/{filename}` - Servir arquivos PDF

## Uso

1. Acesse `http://localhost:8000`
2. Clique em "PDF Viewer" ou "Try the integrated PDF Viewer"
3. Faça upload de um arquivo PDF ou use o botão "Load Sample PDF"
4. Explore as funcionalidades do viewer

## Funcionalidades do PDFTron WebViewer

### Visualização
- Zoom in/out
- Rotação de páginas
- Modo de visualização (página única, contínua, etc.)
- Miniatura de páginas

### Anotações (com licença completa)
- Destacar texto
- Adicionar notas
- Desenhar formas
- Adicionar carimbos
- E muito mais

### Busca e Navegação
- Busca de texto
- Navegação por páginas
- Bookmarks (se disponíveis no PDF)

## Customização

### Modificar a Interface
Edite `resources/views/pdf/viewer.blade.php` para customizar:
- Layout da página
- Estilos CSS
- Configurações do WebViewer

### Configurações do WebViewer
No arquivo `viewer.blade.php`, você pode customizar:
```javascript
WebViewer({
    path: '/build/webviewer/lib',
    initialDoc: '',
    licenseKey: 'your-license-key-here',
    // Adicione outras configurações aqui
    fullAPI: true,
    enableRedaction: true,
    enableMeasurement: true,
    // ... outras opções
}, document.getElementById('viewer'));
```

### Adicionar Funcionalidades
Consulte a documentação oficial do PDFTron: https://www.pdftron.com/documentation/web/

## Segurança

- Validação de tipos de arquivo (apenas PDF)
- Limite de tamanho de upload (10MB por padrão)
- Armazenamento seguro em diretório protegido
- Tokens CSRF para uploads

## Troubleshooting

### Problemas Comuns

1. **WebViewer não carrega**
   - Verifique se os arquivos foram copiados: `node copy-webviewer.js`
   - Verifique se o build foi executado: `npm run build`

2. **Upload não funciona**
   - Verifique permissões do diretório storage
   - Verifique se o link simbólico foi criado: `php artisan storage:link`

3. **PDF não carrega**
   - Verifique se o arquivo existe em `storage/app/public/pdfs/`
   - Verifique as rotas e configurações

### Logs
Para debug, verifique os logs em:
- `storage/logs/laravel.log` (logs do Laravel)
- Console do navegador (logs do JavaScript)

## Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## Suporte

Para questões relacionadas ao PDFTron WebViewer:
- Documentação: https://www.pdftron.com/documentation/web/
- Suporte: https://www.pdftron.com/support/

Para questões do Laravel:
- Documentação: https://laravel.com/docs
- Comunidade: https://laracasts.com/discuss

## Changelog

### v1.0.0
- Integração inicial do PDFTron WebViewer
- Upload de arquivos PDF
- Visualização básica de PDFs
- Interface responsiva com Tailwind CSS

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
