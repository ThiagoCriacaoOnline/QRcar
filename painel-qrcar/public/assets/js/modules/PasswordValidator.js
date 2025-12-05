export class PasswordValidator {
    constructor(passwordFieldId, confirmPasswordFieldId, requirementsListSelector, submitButtonId) {
        this.passwordField = document.getElementById(passwordFieldId);
        this.confirmPasswordField = document.getElementById(confirmPasswordFieldId);
        this.requirementsList = document.querySelector(requirementsListSelector);
        this.submitButton = document.getElementById(submitButtonId);

        this.passwordField.addEventListener('input', () => this.validatePassword());
        this.confirmPasswordField.addEventListener('input', () => this.validatePassword());
    }

    // Função para verificar os requisitos da senha
    validatePassword() {
        const password = this.passwordField.value;
        const confirmPassword = this.confirmPasswordField.value;

        // Regras de validação
        const minLength = password.length >= 6;
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const noSequentialNumbers = !/(012|123|234|345|456|567|678|789)/.test(password);

        // Verificar e aplicar as regras
        this.applyRequirementStyle(0, minLength);
        this.applyRequirementStyle(1, hasUpperCase);
        this.applyRequirementStyle(2, hasLowerCase);
        this.applyRequirementStyle(3, noSequentialNumbers);

        // Verificar se as senhas coincidem
        if (password !== confirmPassword) {
            this.confirmPasswordField.setCustomValidity('As senhas não coincidem');
        } else {
            this.confirmPasswordField.setCustomValidity('');
        }

        // Desabilitar ou habilitar o botão de submit com base na validade da senha
        this.toggleSubmitButton();
    }

    // Função para aplicar o estilo nos requisitos
    applyRequirementStyle(index, isValid) {
        const listItem = this.requirementsList.children[index];

        if (isValid) {
            listItem.style.textDecoration = "line-through"; // Risca o item
            listItem.style.color = "#004387"; 
            listItem.style.fontWeight = "bold"; 
        } else {
            listItem.style.textDecoration = "none";
            listItem.style.color = "";
            listItem.style.fontWeight = "normal"; 
        }
    }

    // Função para habilitar ou desabilitar o botão de submit
    toggleSubmitButton() {
        const password = this.passwordField.value;
        const confirmPassword = this.confirmPasswordField.value;

        const minLength = password.length >= 6;
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const noSequentialNumbers = !/(012|123|234|345|456|567|678|789)/.test(password);

        const isValid = minLength && hasUpperCase && hasLowerCase && noSequentialNumbers && password === confirmPassword;

        // Desabilitar o botão de submit se os requisitos não forem atendidos
        this.submitButton.disabled = !isValid;
    }
}
