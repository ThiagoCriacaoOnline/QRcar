export default class DynamicFieldManager {
    constructor(selectElementId, dynamicFieldsContainerId, selectId = null) {
        this.selectElement = document.getElementById(selectElementId);
        this.dynamicFieldsContainer = document.getElementById(dynamicFieldsContainerId);
        this.selectId = selectId;
        
        this.init();
    }

    // Inicializa o evento de alteração
    init() {
        this.selectElement.addEventListener('change', () => this.handleFieldChange());
    }

    // Manipula a mudança no tipo de resposta
    handleFieldChange() {
        const selectedType = this.selectElement.value;

        // Limpa os campos dinâmicos
        this.dynamicFieldsContainer.innerHTML = '';

        // Gera os campos dinâmicos conforme o tipo selecionado
        if (selectedType === 'yes_or_no') {
            this.renderYesOrNoField();
        } else if (['select', 'checkbox', 'radio'].includes(selectedType)) {
            this.renderOptionsField();
        } else if (selectedType === 'text') {
            this.renderTextField();
        }
    }

    // Renderiza o campo para "Sim ou Não"
    renderYesOrNoField() {
        this.dynamicFieldsContainer.innerHTML = `
            <div class="mb-3">
                <label class="form-label">Resposta (Sim ou Não)</label>
                <input type="text" class="form-control" value="Sim ou Não" readonly>
            </div>
            `;
    }

    // Renderiza os campos para tipos com múltiplas opções (Select, Checkbox, Radio)
    renderOptionsField() {
        if (this.selectId === null) {
            this.dynamicFieldsContainer.innerHTML = `
                <div class="mb-3">
                    <label class="form-label">Opções</label>
                    <div id="options-container">
                        <div class="input-group mb-2">
                            <input type="text" name="options[]" class="form-control" placeholder="Digite uma opção">
                            <button type="button" class="btn btn-danger remove-option">Remover</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary" id="add-option">Adicionar Opção</button>
                </div>`;
        } else {
            this.dynamicFieldsContainer.innerHTML = `
                <div class="mb-3">
                    <label class="form-label">Opções</label>
                    <div id="options-container">
                        <div class="input-group mb-2">
                            <input type="text" name="options${this.selectId}[]" class="form-control" placeholder="Digite uma opção">
                            <button type="button" class="btn btn-danger remove-option">Remover</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary" id="add-option">Adicionar Opção</button>
                </div>`;
        }

        this.attachOptionEvents();
    }

    // Renderiza o campo para "Texto" e permite adicionar mais campos de texto
    renderTextField() {
        this.dynamicFieldsContainer.innerHTML = `
            <div class="mb-3">
                <label class="form-label">Texto de Resposta</label>
                <div id="text-fields-container">
                    <div class="input-group mb-2">
                        <input type="text" name="response_text[]" class="form-control" placeholder="Digite o texto da resposta">
                    </div>
                </div>
                <button type="button" class="btn btn-primary" id="add-text-field">Adicionar Texto</button>
            </div>`;

        this.attachTextFieldEvents();
    }

    // Adiciona eventos para adicionar/remover opções
    attachOptionEvents() {
        const addOptionButton = document.getElementById('add-option');
        const optionsContainer = document.getElementById('options-container');

        if (!addOptionButton || !optionsContainer) return;

        // Evento para adicionar opções
        addOptionButton.addEventListener('click', () => {
            const newOption = document.createElement('div');
            newOption.className = 'input-group mb-2';

            if (this.selectId !== null) {
                newOption.innerHTML = `
                    <input type="text" name="options${this.selectId}[]" class="form-control" placeholder="Digite uma opção">
                    <button type="button" class="btn btn-danger remove-option">Remover</button>`;
            } else {
                newOption.innerHTML = `
                    <input type="text" name="options[]" class="form-control" placeholder="Digite uma opção">
                    <button type="button" class="btn btn-danger remove-option">Remover</button>`;
            }

            optionsContainer.appendChild(newOption);

            // Adiciona evento de remover na nova opção
            newOption.querySelector('.remove-option').addEventListener('click', () => {
                newOption.remove();
            });
        });

        // Adiciona eventos de remoção nas opções já existentes
        optionsContainer.querySelectorAll('.remove-option').forEach(btn => {
            btn.addEventListener('click', function () {
                btn.parentElement.remove();
            });
        });
    }

    // Adiciona eventos para adicionar/remover campos de texto
    attachTextFieldEvents() {
        const addTextFieldButton = document.getElementById('add-text-field');
        const textFieldsContainer = document.getElementById('text-fields-container');

        if (!addTextFieldButton || !textFieldsContainer) return;

        // Evento para adicionar campos de texto
        addTextFieldButton.addEventListener('click', () => {
            const newTextField = document.createElement('div');
            newTextField.className = 'input-group mb-2';
            newTextField.innerHTML = `
                <input type="text" name="response_text[]" class="form-control" placeholder="Digite o texto da resposta">
                <button type="button" class="btn btn-danger remove-text-field">Remover</button>`;
            textFieldsContainer.appendChild(newTextField);

            // Adiciona evento de remover no novo campo de texto
            newTextField.querySelector('.remove-text-field').addEventListener('click', () => {
                newTextField.remove();
            });
        });
    }
}
