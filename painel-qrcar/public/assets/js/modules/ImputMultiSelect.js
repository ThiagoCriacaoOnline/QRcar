export class TagsInput {
        constructor(container) {
            this.container = container;
            this.input = container.querySelector('[data-tags-input]');
            this.tagsDisplay = container.querySelector('.tags-display');
            this.hiddenInput = document.getElementById('hiddenTagsInput');
            this.tags = [];
            
            this.init();
        }
        
        init() {
            // Carregar tags existentes do hidden input
            this.loadExistingTags();
            
            // Event listeners
            this.input.addEventListener('keydown', this.handleKeyDown.bind(this));
            this.input.addEventListener('blur', this.handleBlur.bind(this));
            
            // Prevenir submissão do form ao pressionar Enter no input de tags
            this.input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });
        }
        
        loadExistingTags() {
            const existingTags = this.hiddenInput.value;
            if (existingTags) {
                // Supondo que as tags estão separadas por vírgula
                const tagsArray = existingTags.split(',').map(tag => tag.trim()).filter(tag => tag);
                tagsArray.forEach(tag => this.addTag(tag));
            }
        }
        
        handleKeyDown(e) {
            if (e.key === ',' || e.key === 'Enter' || e.key === 'Tab') {
                e.preventDefault();
                this.addTagFromInput();
            } else if (e.key === 'Backspace' && this.input.value === '' && this.tags.length > 0) {
                this.removeTag(this.tags.length - 1);
            }
        }
        
        handleBlur() {
            if (this.input.value.trim() !== '') {
                this.addTagFromInput();
            }
        }
        
        addTagFromInput() {
            const value = this.input.value.trim();
            if (value !== '') {
                this.addTag(value);
                this.input.value = '';
            }
        }
        
        addTag(text) {
            // Remover vírgulas do texto da tag
            const tagText = text.replace(/,/g, '').trim();
            
            if (tagText !== '' && !this.tags.includes(tagText)) {
                this.tags.push(tagText);
                this.renderTags();
                this.updateHiddenInput();
            }
        }
        
        removeTag(index) {
            this.tags.splice(index, 1);
            this.renderTags();
            this.updateHiddenInput();
        }
        
        renderTags() {
            this.tagsDisplay.innerHTML = '';
            
            this.tags.forEach((tag, index) => {
                const tagElement = document.createElement('div');
                tagElement.className = 'tag-item';
                tagElement.innerHTML = `
                    ${tag}
                    <button type="button" class="tag-remove" data-index="${index}">&times;</button>
                `;
                this.tagsDisplay.appendChild(tagElement);
            });
            
            // Adicionar event listeners para os botões de remover
            this.tagsDisplay.querySelectorAll('.tag-remove').forEach(button => {
                button.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const index = parseInt(button.getAttribute('data-index'));
                    this.removeTag(index);
                });
            });
            
            // Manter o input visível após as tags
            this.tagsDisplay.appendChild(this.input);
        }
        
        updateHiddenInput() {
            this.hiddenInput.value = this.tags.join(', ');
        }
    }

    // Inicializar quando o DOM estiver carregado
    document.addEventListener('DOMContentLoaded', function() {
        const tagsContainer = document.querySelector('.tags-input-container');
        if (tagsContainer) {
            new TagsInput(tagsContainer);
        }
        
        // Aplicar máscara monetária nos campos de preço
        if (typeof $.fn.mask !== 'undefined') {
            $('#form-preco').mask('###.##0,00', { reverse: true, placeholder: "0,00" });
            $('#form-preco-extra').mask('###.##0,00', { reverse: true, placeholder: "0,00" });
        }
    });