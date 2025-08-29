#!/bin/bash

# Criar um PDF de exemplo usando wkhtmltopdf se estiver disponível
# ou curl um PDF de exemplo da internet

SAMPLE_PDF_DIR="storage/app/public/pdfs"
SAMPLE_PDF_PATH="$SAMPLE_PDF_DIR/sample.pdf"

# Criar diretório se não existir
mkdir -p "$SAMPLE_PDF_DIR"

# Tentar baixar um PDF de exemplo
echo "Baixando PDF de exemplo..."
curl -L -o "$SAMPLE_PDF_PATH" "https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf"

if [ $? -eq 0 ]; then
    echo "PDF de exemplo baixado com sucesso!"
else
    echo "Erro ao baixar PDF de exemplo. Criando um PDF simples..."

    # Se não conseguir baixar, criar um HTML simples e tentar converter para PDF
    cat > temp.html << EOF
<!DOCTYPE html>
<html>
<head>
    <title>PDF de Exemplo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
    <h1>PDF de Exemplo - PDFTron WebViewer</h1>
    <p>Este é um PDF de exemplo para testar o PDFTron WebViewer integrado ao Laravel.</p>
    <p>O PDFTron WebViewer oferece:</p>
    <ul>
        <li>Visualização de PDFs de alta qualidade</li>
        <li>Anotações e marcações</li>
        <li>Busca de texto</li>
        <li>Zoom e navegação</li>
        <li>E muito mais!</li>
    </ul>
    <p>Teste as funcionalidades fazendo upload de seus próprios arquivos PDF.</p>
</body>
</html>
EOF

    # Se wkhtmltopdf estiver disponível, usar para converter
    if command -v wkhtmltopdf &> /dev/null; then
        wkhtmltopdf temp.html "$SAMPLE_PDF_PATH"
        echo "PDF criado usando wkhtmltopdf!"
    else
        echo "wkhtmltopdf não encontrado. PDF de exemplo não criado."
    fi

    rm -f temp.html
fi
