export default class SubQuestionsHandler {
    constructor(dynamicAddfields) {
        this.field = document.querySelector('[data-add-information]'); 
        this.addFields = document.querySelector(dynamicAddfields);
        this.addCount = 0; 

        if (!this.field || !this.addFields) {
            throw new Error('Elemento necessário não foi encontrado na DOM.');
        }

        this.init();
    }

    init() {
        this.field.addEventListener('change', () => this.handleFieldChange());
    }

    handleFieldChange() {
        const inputType = document.querySelector('#input-type');
        
        if (!inputType) {
            throw new Error('Elemento #input-type não encontrado na DOM.');
        }

        inputType.addEventListener("change", () => {
            const allowedTypes = ['yes_or_no', 'text'];
            if (!allowedTypes.includes(inputType.value)) {
                this.resetFields(); 
            }
        });
    
        // Verifica se o tipo de resposta é "yes_or_no" ou "text"
        const allowedTypes = ['yes_or_no', 'text'];
    
        if (allowedTypes.includes(inputType.value)) {
            if (this.field.type === 'checkbox') {
                if (this.field.checked) {
                    this.field.value = true;
                    this.addFieldsInContainer();
                } else {
                    this.field.value = false;
                    this.resetFields();
                }
            }
        } else {
            // Se o tipo não for permitido
            this.field.checked = false; 
            this.field.value = false;
            this.resetFields(); 
    
            const existingAlert = document.querySelector('[data-alert="additional-info"]');
            if (!existingAlert) {
                const alertContainer = document.querySelector('[data-box-information]');
                
                // Adiciona o alerta ao container
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger alert-dismissible fade show custom-alert-icon shadow-sm';
                alert.setAttribute('role', 'alert');
                alert.setAttribute('data-alert', 'additional-info');
                alert.innerHTML = `
                    <svg class="svg-danger" xmlns="http://www.w3.org/2000/svg" height="1.5rem" viewBox="0 0 24 24" width="1.5rem" fill="#000000">
                        <path d="M0 0h24v24H0z" fill="none"/>
                        <path d="M15.73 3H8.27L3 8.27v7.46L8.27 21h7.46L21 15.73V8.27L15.73 3zM12 17.3c-.72 0-1.3-.58-1.3-1.3 0-.72.58-1.3 1.3-1.3.72 0 1.3.58 1.3 1.3 0 .72-.58 1.3-1.3 1.3zm1-4.3h-2V7h2v6z"/>
                    </svg>
                    Adição de informações adicionais só é permitida para <strong>"Sim ou Não"</strong> ou <strong>"Texto"</strong>.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
    
                alertContainer.appendChild(alert);
    
                // Remove o alerta após 5 segundos
                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }
        }
    }
    
    resetFields() {
        this.field.checked = false;
        this.addCount = 0; 
        this.addFields.innerHTML = ''; 
    }

    addFieldsInContainer() {
        const fieldContainer = document.createElement('div');
        fieldContainer.classList.add('sub-question-container', 'mb-3', 'mt-4');
        fieldContainer.setAttribute('data-index', this.addCount);

        fieldContainer.innerHTML = `
            <div class="mb-3">
                <label for="sub-text${this.addCount}" class="form-label fs-14 text-dark">Texto da sub-questão</label>
                <input type="text" name="sub-text${this.addCount}" value="" class="form-control" id="sub-question-text${this.addCount}" placeholder="">
            </div>

            <div class="mb-3">
                <label for="sub-input-type${this.addCount}" class="form-label fs-14 text-dark" data-select="${this.addCount}">Tipo de sub-resposta</label>
                <select name="sub_input_type${this.addCount}" class="form-select" id="sub-input-type${this.addCount}">
                    <option value="yes_or_no">Sim ou Não</option>
                    <option value="select">Seleção (Select)</option>
                    <option value="checkbox">Caixa de seleção (Checkbox)</option>
                    <option value="radio">Botão de rádio (Radio)</option>
                    <option value="text">Texto (Text)</option>
                </select>
            </div>

            <div id="sub-dynamic-fields${this.addCount}"></div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="sub-required${this.addCount}" id="flexSwitchCheckChecked${this.addCount}" checked="true">
                    <label class="form-check-label" for="flexSwitchCheckChecked${this.addCount}">Obrigatório responder esta questão?</label>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <button type="button" class="btn btn-secondary btn-add-field">Adicionar Campo</button>
                <button type="button" class="btn btn-danger btn-remove-field">Remover</button>
            </div>
        `;

        this.addFields.appendChild(fieldContainer);

        // Adicionar eventos aos botões
        fieldContainer.querySelector('.btn-add-field').addEventListener('click', () => this.addFieldsInContainer());
        fieldContainer.querySelector('.btn-remove-field').addEventListener('click', () => this.removeField(fieldContainer));

        this.addCount++;
    }

    removeField(fieldContainer) {
        const index = parseInt(fieldContainer.getAttribute('data-index'));
        fieldContainer.remove();
        this.addCount--;
    
        // Reajustar IDs e nomes dos campos
        const containers = this.addFields.querySelectorAll('.sub-question-container');
        containers.forEach((container, newIndex) => {
            container.setAttribute('data-index', newIndex);
    
            // Ajustar os IDs e atributos
            const textInput = container.querySelector('input[type="text"]');
            const selectInput = container.querySelector('select');
            const requiredSwitch = container.querySelector('input[type="checkbox"]');
    
            textInput.name = `sub-text${newIndex}`;
            textInput.id = `sub-question-text${newIndex}`;
    
            selectInput.name = `sub_input_type${newIndex}`;
            selectInput.id = `sub-input-type${newIndex}`;
    
            requiredSwitch.name = `sub-required${newIndex}`;
            requiredSwitch.id = `flexSwitchCheckChecked${newIndex}`;
        });
    
        // Se não houver mais campos, desmarcar o campo principal
        if (containers.length === 0) {
            this.field.checked = false;
        }
    }
}