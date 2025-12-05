export default class GetQuantityQuestionsPerCategory {
    constructor(selectCategory, dinamycTotalOrders){
        this.category = document.getElementById(selectCategory);
        this.ordersField = document.getElementById(dinamycTotalOrders);

        this.init();
    }

    init() {
        this.category.addEventListener('change', () => this.getTotalQuestions());
    }

    async getTotalQuestions() {
        const categoryId = this.category.value;

        // Verifica se o ID da categoria é válido
        if (!categoryId) {
            console.error('Categoria não selecionada ou inválida.');
            return;
        }

        try {
            const response = await fetch(`http://127.0.0.1:8000/api/mapeamento/quantidade-de-questoes/${categoryId}`);

            if (!response.ok) {
                throw new Error(`Erro ao buscar total de questões: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                this.updateOrdersField(data.data.total);
            } else {
                console.error(data.message || 'Erro desconhecido.');
            }
        } catch (error) {
            console.error('Erro na requisição:', error);
        }
    }

    updateOrdersField(total) {
        this.ordersField.innerHTML = '';

        for (let i = 1; i <= total + 1; i++) {
            const option = document.createElement('option');
            option.value = i;
            option.textContent = i;

            if (i === total + 1) {
                option.selected = true;
            }

            this.ordersField.appendChild(option);
        }
    }

}