// Função para marcar notificação como lida
function marcarComoLida(element) {
    const notificacaoId = element.dataset.notificacao;

    fetch(`/notificacoes/marcar-como-lida/${notificacaoId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) { 
            element.closest('li').remove();
            atualizarContadorNotificacoes();
        }
    })
    .catch(error => {
        console.error('Erro ao marcar notificação:', error);
        alert('Não foi possível marcar a notificação como lida');
    });
}

// Função para tocar o som de notificação
function tocarSomNotificacao() {
    const audio = new Audio('/assets/audio/notification.wav');
    audio.volume = 0.5; // Volume a 50%
    audio.play().catch(error => {
        console.log('Não foi possível tocar o som:', error);
    });
}

// Função para atualizar o contador e lista de notificações
function atualizarContadorNotificacoes() {
    const badgeElement = document.getElementById('notification-icon-badge');
    const notificationData = document.getElementById('notification-data');
    const notificacoesContainer = document.querySelector('.activity-timeline');
    
    
    // Guarda o valor atual do contador
    const contadorAnterior = badgeElement ? parseInt(badgeElement.textContent) : 0;

    Promise.all([
        fetch('/notificacoes/contador'),
        fetch('/notificacoes/lista-parcial')
    ])
    .then(async ([contadorResponse, listaResponse]) => {
        const contadorData = await contadorResponse.json();
        const listaHtml = await listaResponse.text();

        // Atualiza o contador
        if (contadorData.total > 0) {
            if (!badgeElement) {
                // Se o badge não existe, cria um novo
                const notificationIcon = document.querySelector('.bx-bell').parentElement;
                const newBadge = document.createElement('span');
                newBadge.id = 'notification-icon-badge';
                newBadge.className = 'badge bg-secondary rounded-pill header-icon-badge pulse pulse-secondary';
                newBadge.textContent = contadorData.total;
                notificationIcon.appendChild(newBadge);
            } else {
                badgeElement.textContent = contadorData.total;
                badgeElement.style.display = 'block';
            }

            if (notificationData) {
                notificationData.textContent = `(${contadorData.total} Não lidas)`;
            }

            // Atualiza a estrutura do dropdown se estiver vazio
            if (notificacoesContainer) {
                if (!notificacoesContainer.querySelector('.p-3')) {
                    notificacoesContainer.innerHTML = `
                        
                        ${listaHtml}
                       
                    `;
                } else {
                    // Atualiza apenas a lista de notificações
                    const listaContainer = notificacoesContainer.querySelector('.dropdown-divider').nextElementSibling;
                    if (listaContainer) {
                        listaContainer.innerHTML = listaHtml;
                    }
                }
            }
        } else {
            // Quando não há notificações
            if (badgeElement) {
                badgeElement.remove();
            }
            if (notificationData) {
                notificationData.textContent = '0 Não lidas';
            }
            if (notificacoesContainer) {
                notificacoesContainer.innerHTML = `
                    <div class="p-5 empty-item1">
                        <div class="text-center">
                            <span class="avatar avatar-xl avatar-rounded bg-secondary-transparent">
                                <i class="ri-notification-off-line fs-2"></i>
                            </span>
                            <h6 class="fw-semibold mt-3">Sem novas notificações</h6>
                        </div>
                    </div>
                `;
            }
        }

        // Reaplica os event listeners
        document.querySelectorAll('.marcar-lida').forEach(button => {
            button.addEventListener('click', function() {
                marcarComoLida(this);
            });
        });
        
        // Se o novo contador for maior que o anterior, toca o som
        if (contadorData.total > contadorAnterior) {
            tocarSomNotificacao();
        }
    })
    .catch(error => {
        console.error('Erro ao atualizar notificações:', error);
    });
}

// Inicia a atualização automática
document.addEventListener('DOMContentLoaded', () => {
    atualizarContadorNotificacoes(); // Primeira execução
    setInterval(atualizarContadorNotificacoes, 20000); // Atualizações a cada 5 segundos
});
