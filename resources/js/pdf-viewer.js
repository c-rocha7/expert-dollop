import WebViewer from '@pdftron/webviewer';

class PdfViewerManager {
    constructor() {
        this.instance = null;
        this.viewerElement = null;
        this.initialized = false;
    }

    /**
     * Inicializa o WebViewer
     * @param {string} elementId - ID do elemento DOM onde o viewer será montado
     * @param {Object} options - Opções de configuração do WebViewer
     */
    async initialize(elementId = 'pdf-viewer', options = {}) {
        this.viewerElement = document.getElementById(elementId);

        if (!this.viewerElement) {
            console.error(`Elemento com ID '${elementId}' não encontrado`);
            return false;
        }

        // Limpar conteúdo anterior
        this.viewerElement.innerHTML = '';

        const defaultOptions = {
            path: '/build/lib/webviewer', // Caminho para os assets do WebViewer
            licenseKey: 'demo:1756503724613:607e74110300000000f906064c3f4319bc3a268493f4144431c92ca576', // Substitua pela sua chave de licença
            initialDoc: null,
            ...options
        };

        try {
            this.instance = await WebViewer(defaultOptions, this.viewerElement);
            this.initialized = true;

            // Configurações adicionais após inicialização
            this.setupEventListeners();

            console.log('WebViewer inicializado com sucesso');
            return true;
        } catch (error) {
            console.error('Erro ao inicializar WebViewer:', error);
            return false;
        }
    }

    /**
     * Configura os event listeners do WebViewer
     */
    setupEventListeners() {
        if (!this.instance) return;

        const { documentViewer, annotationManager } = this.instance.Core;

        // Evento quando documento é carregado
        documentViewer.addEventListener('documentLoaded', () => {
            console.log('Documento PDF carregado');
        });

        // Evento quando página é alterada
        documentViewer.addEventListener('pageNumberUpdated', (pageNumber) => {
            console.log(`Página atual: ${pageNumber}`);
        });
    }

    /**
     * Carrega um documento PDF
     * @param {string|File} source - URL do PDF ou objeto File
     */
    async loadDocument(source) {
        if (!this.initialized || !this.instance) {
            console.error('WebViewer não foi inicializado');
            return false;
        }

        try {
            await this.instance.UI.loadDocument(source);
            console.log('Documento carregado:', source);
            return true;
        } catch (error) {
            console.error('Erro ao carregar documento:', error);
            return false;
        }
    }

    /**
     * Configura upload de arquivo via input
     * @param {string} inputId - ID do elemento input file
     */
    setupFileUpload(inputId = 'pdf-file') {
        const fileInput = document.getElementById(inputId);

        if (!fileInput) {
            console.error(`Input com ID '${inputId}' não encontrado`);
            return;
        }

        fileInput.addEventListener('change', (event) => {
            const file = event.target.files[0];

            if (file && file.type === 'application/pdf') {
                this.loadDocument(file);
            } else if (file) {
                alert('Por favor, selecione um arquivo PDF válido.');
            }
        });
    }

    /**
     * Obtém informações do documento atual
     */
    getDocumentInfo() {
        if (!this.instance) return null;

        const { documentViewer } = this.instance.Core;
        const doc = documentViewer.getDocument();

        if (!doc) return null;

        return {
            pageCount: documentViewer.getPageCount(),
            currentPage: documentViewer.getCurrentPage(),
            filename: doc.getFilename()
        };
    }

    /**
     * Navega para uma página específica
     * @param {number} pageNumber - Número da página
     */
    goToPage(pageNumber) {
        if (!this.instance) return;

        const { documentViewer } = this.instance.Core;
        documentViewer.setCurrentPage(pageNumber);
    }

    /**
     * Destroi a instância do WebViewer
     */
    destroy() {
        if (this.instance) {
            // WebViewer não tem método destroy direto, então limpamos o container
            if (this.viewerElement) {
                this.viewerElement.innerHTML = '';
            }
            this.instance = null;
            this.initialized = false;
        }
    }
}

// Instância global do manager
const pdfViewer = new PdfViewerManager();

// Inicialização quando DOM estiver pronto
document.addEventListener('DOMContentLoaded', async () => {
    // Inicializar o WebViewer
    await pdfViewer.initialize('pdf-viewer', {
        // Configurações específicas podem ser passadas aqui
    });

    // Configurar upload de arquivo
    pdfViewer.setupFileUpload('pdf-file');

    // Se há um PDF inicial definido pela view
    if (window.initialPdfPath) {
        await pdfViewer.loadDocument(window.initialPdfPath);
    }
});

export default pdfViewer;
