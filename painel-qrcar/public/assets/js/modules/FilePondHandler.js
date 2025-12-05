export class FilePondHandler {
    constructor() {
        FilePond.setOptions({
            labelIdle: 'Arraste e solte seus arquivos ou <span class="filepond--label-action">clique aqui</span>',
            labelInvalidField: 'O campo contém arquivos inválidos',
            labelFileWaitingForSize: 'Aguardando a leitura do arquivo...',
            labelFileSizeNotSupported: 'Tamanho de arquivo não suportado',
            labelFileLoadError: 'Erro ao carregar o arquivo',
            labelFileProcessing: 'Carregando...',
            labelFileProcessingComplete: 'Upload completo!',
            labelFileProcessingError: 'Erro ao carregar o arquivo',
            labelFileRemoveError: 'Erro ao remover o arquivo',
        })
        FilePond.registerPlugin(
            FilePondPluginImagePreview,
            FilePondPluginImageExifOrientation,
            FilePondPluginFileValidateSize,
            FilePondPluginImageEdit
        ); 
    }

    register(inputId, preloadedImageUrl = null) {

        const pond = FilePond.create(
            document.querySelector(inputId), {
                storeAsFile: true,
                stylePanelLayout: 'compact circle',
                styleButtonProcessItemPosition: 'bottom center',
                styleButtonRemoveItemPosition: 'bottom center', 
                files: preloadedImageUrl 
                    ? [{ source: preloadedImageUrl, options: { type: 'remote' } }] 
                    : [],
                // Estilo direto para aumentar o tamanho do painel
                imagePreviewHeight: 540,
            }
        );
    }

    register1(inputId, preloadedImageUrl = null) {

        const pond = FilePond.create(
            document.querySelector(inputId), {
                storeAsFile: true,
                files: preloadedImageUrl 
                    ? [{ source: preloadedImageUrl, options: { type: 'remote' } }] 
                    : [],
                // Estilo direto para aumentar o tamanho do painel
                imagePreviewHeight: 540,
            }
        );
    }
}
