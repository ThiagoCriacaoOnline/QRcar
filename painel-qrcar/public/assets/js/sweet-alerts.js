(function () {
    'use strict';
    /* for basic sweet alert */
    if(document.getElementById('basic-alert')){
        document.getElementById('basic-alert').onclick = function () {
            Swal.fire('Olá, esta é uma mensagem de alerta simples')
        };
    }

    if(document.getElementById('alert-text')){
        document.getElementById('alert-text').onclick = function () {
            Swal.fire(
                'A Internet?',
                'Essa coisa ainda existe?',
                'question'
            )
        }
    }

    if(document.getElementById('alert-footer')){
        document.getElementById('alert-footer').onclick = function () {
            Swal.fire({
                icon: 'error',
                title: 'Ops...',
                text: 'Algo deu errado!',
                footer: '<a href="">Por que estou vendo isso?</a>'
            })
        }
    }

    if(document.getElementById('long-window')) {
        document.getElementById('long-window').onclick = function () {
            Swal.fire({
                imageUrl: 'https://placeholder.pics/svg/300x1500',
                imageHeight: 1500,
                imageAlt: 'Uma imagem alta'
            })
        }
    }

    if(document.getElementById('alert-description')) {
        document.getElementById('alert-description').onclick = function () {
            Swal.fire({
                title: '<strong>Exemplo <u>HTML</u></strong>',
                icon: 'info',
                html:
                    'Você pode usar <b>texto em negrito</b>, ' +
                    '<a href="https://sweetalert2.github.io/" target="blank">links</a> ' +
                    'e outras tags HTML',
                showCloseButton: true,
                showCancelButton: true,
                focusConfirm: false,
                confirmButtonText:
                    '<i class="fe fe-thumbs-up"></i> Ótimo!',
                confirmButtonAriaLabel: 'Curtir, ótimo!',
                cancelButtonText:
                    '<i class="fe fe-thumbs-down"></i>',
                cancelButtonAriaLabel: 'Não gostei'
            })
        }
    }



    // // Botão de aprovar reembolso
    // if (document.getElementById('aprovar-reembolso')) {
    //     document.getElementById('aprovar-reembolso').onclick = function () {
    //         Swal.fire({
    //             title: 'Você tem certeza de que este reembolso está pronto para ser aprovado?',
    //             showDenyButton: true,
    //             confirmButtonText: 'Sim, pode aprovar',
    //             denyButtonText: `Ainda não tenho certeza`,
    //             showLoaderOnConfirm: true,
    //         }).then((result) => {
    //             if (result.isConfirmed) {
    //                 // Exibe um modal com múltiplos inputs
    //                 Swal.fire({
    //                     title: 'Informe os detalhes',
    //                     html: `
    //                         <div>
    //                             <label for="dataPagamento">Data (prevista) de Pagamento:</label>
    //                             <input type="date" id="dataPagamento" class="swal2-input" placeholder="DD/MM/AAAA">
    //                         </div>
    //                         <div>
    //                             <label for="valorPagamento">Valor do Pagamento:</label>
    //                             <input type="text" id="valorPagamento" class="swal2-input" placeholder="R$">
    //                         </div>
    //                     `,
    //                     focusConfirm: false,
    //                     showCancelButton: true,
    //                     confirmButtonText: 'Salvar',
    //                     cancelButtonText: 'Cancelar',
    //                     showLoaderOnConfirm: true,
    //                     didOpen: () => {

    //                         $('#valorPagamento').mask('R$ 000.000,00');
    //                     },
    //                     preConfirm: () => {
    //                         const dataPagamento = $('#dataPagamento').val();
    //                         const valorPagamento = $('#valorPagamento').val();

    
    //                         // Validação de campos obrigatórios
    //                         if (!dataPagamento || valorPagamento === "") {
    //                             Swal.showValidationMessage('Por favor, preencha todos os campos.');
    //                             return false;
    //                         }
    
    //                         // Validação de data (não pode ser menor que hoje)
    //                         const hoje = new Date();
    //                         const dataSelecionada = new Date(dataPagamento);
    //                         if (dataSelecionada < hoje) {
    //                             Swal.showValidationMessage('A data de pagamento não pode ser menor que hoje.');
    //                             return false;
    //                         }
    
    //                         // Validação de valor (deve ser maior ou igual a 0)
    //                         if (valorPagamento < 0) {
    //                             Swal.showValidationMessage('O valor do pagamento deve ser maior ou igual a 0.');
    //                             return false;
    //                         }
    
    //                         return { dataPagamento, valorPagamento };
    //                     }
    //                 }).then((inputResult) => {
    //                     if (inputResult.isConfirmed) {
    //                         const reembolsoButton = document.querySelector("#aprovar-reembolso");
    //                         const reembolsoId = reembolsoButton.dataset.reembolso;

    //                         // Realiza a chamada AJAX com os dados
    //                         $.ajax({
    //                             url: `/reembolso/${reembolsoId}/acoes`,
    //                             method: "POST",
    //                             data: {
    //                                 acao: 1,
    //                                 id: reembolsoId,
    //                                 dataPagamento: inputResult.value.dataPagamento,
    //                                 valorPagamento: inputResult.value.valorPagamento,
    //                                 "_token": document.querySelector("input[name='_token']").value
    //                             },
    //                             success: function(response) {
    //                                 Swal.fire('Salvo!', '', 'success')
    //                                     .then(() => {
    //                                         const btnVoltar = $("[data-voltar]").attr('href');
    //                                         localStorage.setItem("btnReembolsoVoltar", btnVoltar);
    //                                         // Recarregar a página
    //                                         location.reload();
                                            
    //                                     });
    //                             },
    //                             error: function(error) {
    //                                 Swal.fire('Alterações não salvas', '', 'info');
    //                             }
    //                         });
    //                     }
    //                 });
    //             } else if (result.isDenied) {
    //                 Swal.fire('Ação cancelada', '', 'info');
    //             }
    //         });
    //     }
    // }

    // // Botão de solicitar ajustes
    // if(document.getElementById('ajustes-reembolso')) {
    //     document.getElementById('ajustes-reembolso').onclick = function () {

    //         $.ajax({
    //             url: "/reembolso/motivos-pendencias",
    //             method: "GET",
    //             success: function(resposta) {
    //                 const motivos = Array.from(resposta.motivos || []);
    //                 console.log(motivos)
                    
    //                 let options = '<option value="">Selecione um motivo</option>';
    //                 $.each(motivos, (idx, value) => {
    //                     options += `<option value="${value.id}">${value.motivo}</option>`;
    //                 })

    //                 Swal.fire({
    //                     title: 'Informe os detalhes',
    //                     html: `
    //                         <div class="row mt-5 mb-5">
    //                             <div class="col-3 mb-3">
    //                                 <label for="motivo" class="form-label">Motivo:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <select id="motivo" class="form-select">
    //                                     ${options}
    //                                 </select>
    //                             </div>

    //                             <div class="col-3 mb-3"> 
    //                                 <label for="observacoes" class="form-label">Observações:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <textarea id="observacoes" class="form-control" rows="4" placeholder="Digite aqui..."></textarea>
    //                             </div>
    //                         </div>
    //                     `,
    //                     showCancelButton: true,
    //                     confirmButtonText: 'Enviar',
    //                     preConfirm: () => {
    //                         // Pegar os valores preenchidos nos campos
    //                         const motivo = document.getElementById('motivo').value;
    //                         const observacoes = document.getElementById('observacoes').value;

    //                         if (!motivo) {
    //                             Swal.showValidationMessage('Por favor, preencha o motivo da solicitação!');
    //                             return false;
    //                         }
            
    //                         return { motivo, observacoes};
    //                     }
    //                 }).then(result => {
    //                     if (result.isConfirmed) {
    //                         const motivo = $("#motivo").val();
    //                         const observacoes = $("#observacoes").val();
    //                         const token = $("input[name='_token']").val()

    //                         const reembolsoButton = document.querySelector("#ajustes-reembolso");
    //                         const reembolsoId = reembolsoButton.dataset.reembolso;

    //                         $.ajax({
    //                             url: `/reembolso/${reembolsoId}/acoes`,
    //                             method: "POST",
    //                             data: {
    //                                 acao: 2,
    //                                 id: reembolsoId,
    //                                 motivo: motivo,
    //                                 observacoes: observacoes,
    //                                 "_token": token
    //                             },
    //                             success: (response) => {
    //                                 Swal.fire(response.message, '', 'success')
    //                                 .then(() => {  
    //                                     const btnVoltar = $("[data-voltar]").attr('href');
    //                                     localStorage.setItem("btnReembolsoVoltar", btnVoltar);
    //                                     location.reload();
    //                                 });
    //                             },
    //                             error: (error) => {
    //                                 Swal.fire(error.message, '', 'info');
    //                             }
    //                         });

    //                     }
    //                 });
    //             },
    //             error: function(error) {
    //                 Swal.fire('Alterações não salvas', '', 'info');
    //             }
    //         });

    //     }
    // }

    // // Botão de enviar para avaliação técnica - reembolso
    // if(document.getElementById('avaliacao-tecnica-reembolso')) {
    //     document.getElementById('avaliacao-tecnica-reembolso').onclick = function () {
    //         Swal.fire({
    //             title: 'Revisou tudo mesmo antes de enviar para a avaliação técnica?',
    //             showDenyButton: true,
    //             confirmButtonText: 'Sim, pode enviar',
    //             denyButtonText: `Ainda não tenho certeza`,
    //         }).then((result) => {
    //             if(result.isConfirmed) {
    //                 $.ajax({
    //                     url: "/reembolso/perfis",
    //                     method: "GET",
    //                     success: (response) => {
    //                         const roles = response.roles;
    //                         const options = roles
    //                                         .filter(role => role.name.toLowerCase() !== 'admin')
    //                                         .map(role => `<option value="${role.id}">${role.name}</option>`)
    //                                         .join('');

    //                         Swal.fire({
    //                             title: 'Informe o perfil para realizar a avaliação',
    //                             html: `
    //                                 <div class="mb-4">
    //                                     <label for="perfilAvaliador" class="form-label">Perfil do avaliador:</label><br>
    //                                     <select id="perfilAvaliador" class="form-select">
    //                                         <option value="">Selecione um perfil...</option>
    //                                         ${options}
    //                                     </select>
    //                                 </div>
    //                                 <div class="mb-4">
    //                                     <label for="prioridade" class="form-label">Prioridade:</label><br>
    //                                     <select id="prioridade" class="form-select">
    //                                         <option value="baixa">Baixa</option>
    //                                         <option value="media">Média</option>
    //                                         <option value="alta">Alta</option>
    //                                     </select>
    //                                 </div>
    //                                 <div>
    //                                     <label for="observacoes" class="form-label">Observações:</label><br>
    //                                     <textarea class="form-control" id="observacoes"></textarea>
    //                                 </div>
    //                             `,
    //                             focusConfirm: false,
    //                             showCancelButton: true,
    //                             confirmButtonText: 'Enviar',
    //                             cancelButtonText: 'Cancelar',
    //                             preConfirm: () => {
    //                                 const perfilSelecionado = $('#perfilAvaliador').val();
    //                                 const prioridade = $('#prioridade').val();
    //                                 const observacoes = $('#observacoes').val();
        
    //                                 if (!perfilSelecionado) {
    //                                     Swal.showValidationMessage('Por favor, selecione um perfil.');
    //                                     return false;
    //                                 }
            
    //                                 return { perfilId: perfilSelecionado, prioridade: prioridade, obs: observacoes };
    //                             }
    //                         }).then((result) => {
    //                             if(result.isConfirmed) {
    //                                 const reembolsoButton = document.querySelector("#avaliacao-tecnica-reembolso");
    //                                 const reembolsoId = reembolsoButton.dataset.reembolso;
    //                                 const perfilSelecionado = result.value.perfilId;
    //                                 const prioridade = result.value.prioridade;
    //                                 const obs = result.value.obs;

    //                                 $.ajax({
    //                                     url: `/reembolso/${reembolsoId}/acoes`,
    //                                     method: "POST",
    //                                     data: { 
    //                                         perfil: perfilSelecionado,
    //                                         prioridade: prioridade,
    //                                         obs: obs,
    //                                         acao: 3,
    //                                         id: reembolsoId,
    //                                         "_token": document.querySelector("input[name='_token']").value
    //                                     },
    //                                     success: (response) => {
    //                                         Swal.fire({
    //                                             title: response.message,
    //                                             text: `Enviado para ${response.enviadoPara} com prioridade ${response.prioridade}`,
    //                                             icon: 'success'
    //                                         }).then(() => {
    //                                             location.reload();
    //                                         });
    //                                     },
    //                                     error: (error) => {
    //                                         console.log(error)
    //                                         Swal.fire(error.responseJSON.message);
    //                                     }
    //                                 });
    //                             }
    //                         });    
    //                     }
    //                 });
    //             }
    //         });
    //     }
    // }

    // // Botão de aprovar solicitação de procedimentos
    // if (document.getElementById('aprovar-solicitacao')) {
    //     document.getElementById('aprovar-solicitacao').onclick = function () {
    //         Swal.fire({
    //             title: 'Você tem certeza de que deseja aprovar esta solicitação?',
    //             showDenyButton: true,
    //             confirmButtonText: 'Sim, pode aprovar',
    //             denyButtonText: `Ainda não tenho certeza`,
    //         }).then((result) => {
    //             if (result.isConfirmed) {
    //                 // Exibe um modal com múltiplos inputs
    //                 Swal.fire({
    //                     title: 'Informe os detalhes',
    //                     html: `
    //                         <div>
    //                             <label for="senhaAtendimento">Senha de atendimento:</label>
    //                             <input type="text" id="senhaAtendimento" class="swal2-input" placeholder="XX9999999">
    //                         </div>
    //                     `,
    //                     focusConfirm: false,
    //                     showCancelButton: true,
    //                     confirmButtonText: 'Salvar',
    //                     cancelButtonText: 'Cancelar',
    //                     preConfirm: () => {
    //                         const senhaAtendimento = $('#senhaAtendimento').val();
    //                         // Validação de campos obrigatórios
    //                         if (!senhaAtendimento ) {
    //                             Swal.showValidationMessage('Por favor, informe a senha de autorização.');
    //                             return false;
    //                         }
    //                         return { senhaAtendimento };
    //                     },
    //                     didOpen: () => {
    //                         Swal.showLoading();
    //                     }
    //                 }).then((inputResult) => {
    //                     if (inputResult.isConfirmed) {
    //                         const solicitacaoButton = document.querySelector("#aprovar-solicitacao");
    //                         const solicitacaoId = solicitacaoButton.dataset.procedimento;
    //                         // Realiza a chamada AJAX com os dados
    //                         $.ajax({
    //                             url: `/procedimentos/${solicitacaoId}/acoes`,
    //                             method: "POST",
    //                             data: {
    //                                 acao: 1,
    //                                 id: solicitacaoId,
    //                                 senhaAtendimento: inputResult.value.senhaAtendimento,
    //                                 "_token": document.querySelector("input[name='_token']").value
    //                             },
    //                             success: function(response) {
    //                                 Swal.fire(response.message, '', 'success')
    //                                     .then(() => {
    //                                         const btnVoltar = $("[data-voltar]").attr('href');
    //                                         localStorage.setItem("btnReembolsoVoltar", btnVoltar);
    //                                         location.reload();
    //                                     });
    //                             },
    //                             error: function(error) {
    //                                 Swal.fire('Alterações não salvas', '', 'info');
    //                             }
    //                         });
    //                     }
    //                 });
    //             } else if (result.isDenied) {
    //                 Swal.fire('Ação cancelada', '', 'info');
    //             }
    //         });
    //     }
    // }

    // // BOTÃO DE AVALIAÇÃO TÉCNICA - PROCEDIMENTOS
    // if(document.querySelector("#avaliacao-tecnica")) {
    //     document.querySelector("#avaliacao-tecnica").onclick = function () {
    //         Swal.fire({
    //             title: 'Revisou tudo mesmo antes de enviar para a avaliação técnica?',
    //             showDenyButton: true,
    //             confirmButtonText: 'Sim, pode enviar',
    //             denyButtonText: `Ainda não tenho certeza`,
    //         }).then((result) => {
    //             if(result.isConfirmed) {
    //                 $.ajax({
    //                     url: "/procedimentos/perfis",
    //                     method: "GET",
    //                     success: (response) => {
    //                         const roles = response.roles;
    //                         const options = roles
    //                                         .filter(role => role.name.toLowerCase() !== 'admin')
    //                                         .map(role => `<option value="${role.id}">${role.name}</option>`)
    //                                         .join('');

    //                         Swal.fire({
    //                             title: 'Informe o perfil para realizar a avaliação',
    //                             html: `
    //                                 <div class="mb-4">
    //                                     <label for="perfilAvaliador" class="form-label">Perfil do avaliador:</label><br>
    //                                     <select id="perfilAvaliador" class="form-select">
    //                                         <option value="">Selecione um perfil...</option>
    //                                         ${options}
    //                                     </select>
    //                                 </div>
    //                                 <div class="mb-4">
    //                                     <label for="prioridade" class="form-label">Prioridade:</label><br>
    //                                     <select id="prioridade" class="form-select">
    //                                         <option value="baixa">Baixa</option>
    //                                         <option value="media">Média</option>
    //                                         <option value="alta">Alta</option>
    //                                     </select>
    //                                 </div>
    //                                 <div>
    //                                     <label for="observacoes" class="form-label">Observações:</label><br>
    //                                     <textarea class="form-control" id="observacoes"></textarea>
    //                                 </div>
    //                             `,
    //                             focusConfirm: false,
    //                             showCancelButton: true,
    //                             confirmButtonText: 'Enviar',
    //                             cancelButtonText: 'Cancelar',
    //                             preConfirm: () => {
    //                                 const perfilSelecionado = $('#perfilAvaliador').val();
    //                                 const prioridade = $('#prioridade').val();
    //                                 const observacoes = $('#observacoes').val();
        
    //                                 if (!perfilSelecionado) {
    //                                     Swal.showValidationMessage('Por favor, selecione um perfil.');
    //                                     return false;
    //                                 }
            
    //                                 return { perfilId: perfilSelecionado, prioridade: prioridade, obs: observacoes };
    //                             }
    //                         }).then((result) => {
    //                             if(result.isConfirmed) {
    //                                 const solicitacaoButton = document.querySelector("#avaliacao-tecnica");
    //                                 const solicitacaoId = solicitacaoButton.dataset.procedimento;
    //                                 const perfilSelecionado = result.value.perfilId;
    //                                 const prioridade = result.value.prioridade;
    //                                 const obs = result.value.obs;

    //                                 $.ajax({
    //                                     url: `/procedimentos/${solicitacaoId}/acoes`,
    //                                     method: "POST",
    //                                     data: { 
    //                                         perfil: perfilSelecionado,
    //                                         prioridade: prioridade,
    //                                         obs: obs,
    //                                         acao: 4,
    //                                         id: solicitacaoId,
    //                                         "_token": document.querySelector("input[name='_token']").value
    //                                     },
    //                                     success: (response) => {
    //                                         Swal.fire({
    //                                             title: response.message,
    //                                             text: `Enviado para ${response.enviadoPara} com prioridade ${response.prioridade}`,
    //                                             icon: 'success'
    //                                         }).then(() => {
    //                                             location.reload();
    //                                         });
    //                                     },
    //                                     error: (error) => {
    //                                         Swal.fire('Erro ao enviar para avaliação técnica', '', 'error');
    //                                     }
    //                                 });
    //                             }
    //                         });    
    //                     }
    //                 });
    //             }
    //         });
    //     }
    // }

    // // REPROVAR SOLICITAÇÃO DE PROCEDIMENTO
    // if(document.getElementById('reprovar-solicitacao')) {
    //     document.getElementById('reprovar-solicitacao').onclick = function () {
    //         $.ajax({
    //             url: "/procedimentos/respostas",
    //             method: "GET",
    //             success: function(dados) {
    //                 const status = Array.from(dados.respostas || []);
    //                 let options = '<option value="">Selecione o status</option>';
    //                 $.each(status, (idx, value) => {
    //                     options += `<option value="${value.id}">${value.resposta}</option>`;
    //                 })

    //                 Swal.fire({
    //                     title: 'Informe os detalhes para negativa',
    //                     html: `
    //                         <div class="row mt-5 mb-5">
    //                             <div class="col-3 mb-3">
    //                                 <label for="motivo" class="form-label">*Motivo:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <select id="motivo" class="js-example-basic-single form-select">
    //                                     ${options}
    //                                 </select>
    //                             </div>

    //                             <div class="col-3 mb-3"> 
    //                                 <label for="observacoes" class="form-label">Comentário adicional:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <textarea id="observacoes" class="form-control" rows="4" placeholder="Digite aqui..."></textarea>
    //                             </div>
    //                             </div>
    //                             <span class="text-muted float-end">Campos com * são de preenchimento obrigatório</span>

    //                     `,
    //                     customClass: {
    //                         popup: 'swal2-popup'
    //                     },
    //                     showCancelButton: true,
    //                     confirmButtonText: 'Enviar',
    //                     preConfirm: () => {
    //                         const motivo = document.getElementById('motivo').value;
    //                         const observacoes = document.getElementById('observacoes').value;

    //                         if (!status) {
    //                             Swal.showValidationMessage('Por favor, preencha o motivo da negativa.');
    //                             return false;
    //                         }
            
    //                         return { motivo, observacoes};
    //                     }
    //                 }).then(result => {
    //                     if (result.isConfirmed) {
    //                         const motivo = result.value.motivo;
    //                         const observacoes = result.value.observacoes;
    //                         const token = $("input[name='_token']").val()

    //                         const procedimentoButton = document.querySelector("#reprovar-solicitacao");
    //                         const procedimentoId = procedimentoButton.dataset.procedimento;

    //                         $.ajax({
    //                             url: `/procedimentos/${procedimentoId}/acoes`,
    //                             method: "POST",
    //                             data: {
    //                                 acao: 2,
    //                                 id: procedimentoId,
    //                                 motivo: motivo,
    //                                 observacoes: observacoes,
    //                                 "_token": token
    //                             },
    //                             success: (response) => {
    //                                 Swal.fire(response.message, '', 'success')
    //                                 .then(() => {
    //                                     const btnVoltar = $("[data-voltar]").attr('href');
    //                                     localStorage.setItem("btnProcedimentoVoltar", btnVoltar);
    //                                     location.reload();
    //                                 });
    //                             },
    //                             error: (error) => {
    //                                 Swal.fire(error.message, '', 'info');
    //                             }
    //                         });
    //                     }
    //                 });
    //             },
    //             error: function(error) {
    //                 const errorMessage = error.responseJSON?.message || error.responseText ? JSON.parse(error.responseText).message : 'Alterações não salvas';

    //                 Swal.fire(errorMessage, '', 'info');
    //             }
    //         });
    //     }
    // }

    //  // REPROVAR SOLICITAÇÃO DE Reembolso
    //  if(document.getElementById('reprovar-reembolso')) {
    //     document.getElementById('reprovar-reembolso').onclick = function () {
    //         $.ajax({
    //             url: "/reembolso/motivos",
    //             method: "GET",
    //             success: function(dados) {
    //                 const motivos = Array.from(dados.motivos || []);
    //                 console.log(motivos);
    //                 let options = '<option value="">Selecione o status</option>';
    //                 $.each(motivos, (idx, value) => {
    //                     options += `<option value="${value.id}">${value.resposta}</option>`;
    //                 })

    //                 Swal.fire({
    //                     title: 'Informe os detalhes para negativa',
    //                     html: `
    //                         <div class="row mt-5 mb-5">
    //                             <div class="col-3 mb-3">
    //                                 <label for="motivo" class="form-label">Motivo *:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <select id="motivo" class="js-example-basic-single form-select">
    //                                     ${options}
    //                                 </select>
    //                             </div>

    //                             <div class="col-3 mb-3"> 
    //                                 <label for="observacoes" class="form-label">Comentário adicional:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <textarea id="observacoes" class="form-control" rows="4" placeholder="Digite aqui..."></textarea>
    //                             </div>
    //                             </div>
    //                             <span class="text-muted float-end">Campos com * são de preenchimento obrigatório</span>

    //                     `,
    //                     customClass: {
    //                         popup: 'swal2-popup'
    //                     },
    //                     showCancelButton: true,
    //                     confirmButtonText: 'Enviar',
    //                     preConfirm: () => {
    //                         const motivo = document.getElementById('motivo').value;
    //                         const observacoes = document.getElementById('observacoes').value;

    //                         if (!motivo) {
    //                             Swal.showValidationMessage('Por favor, preencha o motivo da negativa.');
    //                             return false;
    //                         }
            
    //                         return { motivo, observacoes};
    //                     }
    //                 }).then(result => {
    //                     if (inputResult.isConfirmed) {
    //     const reembolsoButton = document.querySelector("#aprovar-reembolso");
    //     const reembolsoId = reembolsoButton.dataset.reembolso;

    //     // Exibe modal de carregamento antes de enviar a requisição
    //     Swal.fire({
    //         title: 'Processando...',
    //         text: 'Aguardando resposta do servidor...',
    //     allowOutsideClick: false,
    //     allowEscapeKey: false,
    //     didOpen: () => {
    //         Swal.showLoading();

    //         // Executa AJAX após exibir o loading
    //         $.ajax({
    //             url: `/reembolso/${reembolsoId}/acoes`,
    //             method: "POST",
    //             data: {
    //                 acao: 1,
    //                 id: reembolsoId,
    //                 dataPagamento: inputResult.value.dataPagamento,
    //                 valorPagamento: inputResult.value.valorPagamento,
    //                 "_token": document.querySelector("input[name='_token']").value
    //             },
    //             success: function(response) {
    //                 Swal.fire({
    //                     icon: 'success',
    //                     title: 'Salvo!',
    //                     showConfirmButton: true
    //                 }).then(() => {
    //                     const btnVoltar = $("[data-voltar]").attr('href');
    //                     localStorage.setItem("btnReembolsoVoltar", btnVoltar);
    //                     location.reload();
    //                 });
    //             },
    //             error: function(error) {
    //                 Swal.fire({
    //                     icon: 'error',
    //                     title: 'Erro ao salvar',
    //                     text: 'Tente novamente.'
    //                 });
    //             }
    //         });
    //     }
    //     });
    //     }

    //                     });
    //             },
    //             error: function(error) {
    //                 const errorMessage = error.responseJSON?.message || error.responseText ? JSON.parse(error.responseText).message : 'Alterações não salvas';

    //                 Swal.fire(errorMessage, '', 'info');
    //             }
    //         });
    //     }
    // }

    
    // // BOTÃO SOLICITAR AJUSTES - PROCEDIMENTOS
    // if(document.getElementById('ajustar-solicitacao')) {
    //     document.getElementById('ajustar-solicitacao').onclick = function () {
    //         $.ajax({
    //             url: "/procedimentos/motivosPendencia",
    //             method: "GET",
    //             success: function(resposta) {
    //                 const motivos = Array.from(resposta.motivos || []);
                    
    //                 let options = '<option value="">Selecione um motivo</option>';
    //                 $.each(motivos, (idx, value) => {
    //                     options += `<option value="${value.id}">${value.description}</option>`;
    //                 })
    //                 Swal.fire({
    //                     title: 'Informe os detalhes',
    //                     html: `
    //                         <div class="row mt-5 mb-5">
    //                             <div class="col-3 mb-3">
    //                                 <label for="motivo" class="form-label">Motivo:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <select id="motivo" class="form-select">
    //                                     ${options}
    //                                 </select>
    //                             </div>

    //                             <div class="col-3 mb-3"> 
    //                                 <label for="observacoes" class="form-label">Observações:</label>
    //                             </div>
    //                             <div class="col-9 mb-3">
    //                                 <textarea id="observacoes" class="form-control" rows="4" placeholder="Digite aqui..."></textarea>
    //                             </div>
    //                         </div>
    //                     `,
    //                     showCancelButton: true,
    //                     confirmButtonText: 'Enviar',
    //                     preConfirm: () => {
    //                         // Pegar os valores preenchidos nos campos
    //                         const motivo = document.getElementById('motivo').value;
    //                         const observacoes = document.getElementById('observacoes').value;

    //                         if (!motivo) {
    //                             Swal.showValidationMessage('Por favor, preencha o motivo da solicitação!');
    //                             return false;
    //                         }
            
    //                         return { motivo, observacoes};
    //                     }
    //                 }).then(result => {
    //                     if (result.isConfirmed) {
    //                         const motivo = $("#motivo").val();
    //                         const observacoes = $("#observacoes").val();
    //                         const token = $("input[name='_token']").val()

    //                         const procedimentoButton = document.querySelector("#ajustar-solicitacao");
    //                         const procedimentoId = procedimentoButton.dataset.procedimento;

    //                         $.ajax({
    //                             url: `/procedimentos/${procedimentoId}/acoes`,
    //                             method: "POST",
    //                             data: {
    //                                 acao: 3,
    //                                 id: procedimentoId,
    //                                 motivo: motivo,
    //                                 observacoes: observacoes,
    //                                 "_token": token
    //                             },
    //                             success: (response) => {
    //                                 Swal.fire(response.message, '', 'success')
    //                                 .then(() => {
    //                                     const btnVoltar = $("[data-voltar]").attr('href');
    //                                     localStorage.setItem("btnReembolsoVoltar", btnVoltar);
    //                                     location.reload();
    //                                 });
    //                             },
    //                             error: (error) => {
    //                                 const errorMessage = error.responseJSON?.message || error.responseText ? JSON.parse(error.responseText).message : 'Ocorreu um erro desconhecido';

    //                                 Swal.fire(errorMessage, '', 'error');
    //                             }
    //                         });
    //                     }
    //                 });
    //             },
    //             error: function(error) {
    //                 Swal.fire('Alterações não salvas', '', 'info');
    //             }
    //         });
    //     }
    // }
    

    if(document.getElementById('alert-dialog')) {
        document.getElementById('alert-dialog').onclick = function () {
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Seu trabalho foi salvo',
                showConfirmButton: false,
                timer: 1500
            })
        }
    }

    if(document.getElementById('alert-confirm')){
        document.getElementById('alert-confirm').onclick = function () {
            Swal.fire({
                title: 'Você tem certeza?',
                text: "Você não poderá reverter isso!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sim, exclua!',
                cancelButtonText: 'Não, cancelar!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                        'Excluído!',
                        'Seu arquivo foi excluído.',
                        'success'
                    )
                }
            })
        }
    }

    if(document.getElementById('alert-parameter')) {

        document.getElementById('alert-parameter').onclick = function () {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success ms-2',
                    cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })
    
            swalWithBootstrapButtons.fire({
                title: 'Você tem certeza?',
                text: "Você não poderá reverter isso!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, exclua!',
                cancelButtonText: 'Não, cancelar!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    swalWithBootstrapButtons.fire(
                        'Excluído!',
                        'Seu arquivo foi excluído.',
                        'success'
                    )
                } else if (
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    swalWithBootstrapButtons.fire(
                        'Cancelado',
                        'Seu arquivo imaginário está seguro :)',
                        'error'
                    )
                }
            })
        }
    }

    if(document.getElementById('alert-image')) {
        document.getElementById('alert-image').onclick = function () {
            Swal.fire({
                title: 'Que legal!',
                text: 'Modal com uma imagem personalizada.',
                imageUrl: '../assets/images/media/media-59.jpg',
                imageWidth: 400,
                imageHeight: 200,
                imageAlt: 'Imagem personalizada',
            })
        }
    }

    if(document.getElementById('alert-custom-bg')) {
        document.getElementById('alert-custom-bg').onclick = function () {
            Swal.fire({
                title: 'Largura, padding, cor, fundo personalizados.',
                width: 600,
                padding: '3em',
                color: '#716add',
                background: 'url(../assets/images/media/media-19.jpg)',
                backdrop: `
                  rgba(0,0,0,0.3)
                  url(../assets/images/gif's/1.gif)
                  left top
                  no-repeat
                `
            })
        }
    }

    if(document.getElementById('alert-auto-close')) {
        document.getElementById('alert-auto-close').onclick = function () {
            let timerInterval
            Swal.fire({
                title: 'Alerta de fechamento automático!',
                html: 'Fecharei em <b></b> milissegundos.',
                timer: 2000,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading()
                    const b = Swal.getHtmlContainer().querySelector('b')
                    timerInterval = setInterval(() => {
                        b.textContent = Swal.getTimerLeft()
                    }, 100)
                },
                willClose: () => {
                    clearInterval(timerInterval)
                }
            }).then((result) => {
                /* Leia mais sobre como lidar com os encerramentos abaixo */
                if (result.dismiss === Swal.DismissReason.timer) {
                    console.log('Eu fui fechado pelo timer')
                }
            })
        }
    }

    if(document.getElementById('alert-ajax')) {

        document.getElementById('alert-ajax').onclick = function () {
            Swal.fire({
                title: 'Digite seu nome de usuário do Github',
                input: 'text',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                confirmButtonText: 'Procurar',
                showLoaderOnConfirm: true,
                preConfirm: (login) => {
                    return fetch(`https://jsonplaceholder.typicode.com/posts`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(response.statusText)
                            }
                            return response.json()
                        })
                        .catch(error => {
                            Swal.showValidationMessage(
                                `Falha na solicitação: ${error}`
                            )
                        })
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: `${result.value.login}'s avatar`,
                        imageUrl: result.value.avatar_url
                    })
                }
            })
        }
    }


    if (document.getElementById('upload')) {
        document.getElementById('upload').onclick = function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Realizar upload de redes credenciadas a partir de planilha',
                html: `
                    <p>Selecione o arquivo XLSX com os dados das redes credenciadas.</p>
                    <p><small>Certifique-se de que o arquivo segue o modelo correto.</small></p>
                `,
                showDenyButton: true,
                confirmButtonText: 'Sim, quero carregar a planilha',
                denyButtonText: `Cancelar`,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    // Modal para upload do arquivo
                    Swal.fire({
                        title: 'Carregue aqui a planilha XLSX com as redes credenciadas',
                        html: `
                            <input type="file" id="planilha" accept=".xlsx,.xls" class="swal2-input">
                            <p class="text-muted mt-2">Formatos aceitos: .xlsx, .xls</p>
                        `,
                        focusConfirm: false,
                        showCancelButton: true,
                        confirmButtonText: 'Enviar',
                        cancelButtonText: 'Voltar',
                        preConfirm: () => {
                            const fileInput = document.getElementById('planilha');
                            const file = fileInput.files[0];

                            if (!file) {
                                Swal.showValidationMessage('Por favor, selecione um arquivo.');
                                return false;
                            }

                            // Apenas arquivos XLSX/XLS
                            if (!file.name.endsWith('.xlsx') && !file.name.endsWith('.xls')) {
                                Swal.showValidationMessage('O arquivo deve ser do tipo XLSX ou XLS.');
                                return false;
                            }

                            // Verificar tamanho do arquivo (máximo 10MB)
                            if (file.size > 10 * 1024 * 1024) {
                                Swal.showValidationMessage('O arquivo não pode ser maior que 10MB.');
                                return false;
                            }

                            return file;
                        }
                    }).then((inputResult) => {
                        if (inputResult.isConfirmed) {
                            const formData = new FormData();
                            formData.append('planilha', inputResult.value);
                            
                            
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                        document.querySelector('input[name="_token"]')?.value;
                            
                            if (!csrfToken) {
                                Swal.fire('Erro', 'Token de segurança não encontrado. Recarregue a página.', 'error');
                                return;
                            }
                            
                            formData.append('_token', csrfToken);

                            // Mostrar loading durante o processamento
                            Swal.fire({
                                title: 'Processando planilha',
                                html: `
                                    <div class="text-center">
                                        <div class="spinner-border text-primary mb-3" role="status">
                                            <span class="visually-hidden">Carregando...</span>
                                        </div>
                                        <p>Validando e processando os dados, aguarde...</p>
                                    </div>
                                `,
                                showConfirmButton: false,
                                allowOutsideClick: false
                            });

                            // Fazer requisição AJAX
                            fetch('/redes/upload', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Erro na resposta do servidor');
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Sucesso!',
                                        html: `
                                            <p>Planilha processada com sucesso!</p>
                                            <div class="text-start mt-3">
                                                <p><strong>Estatísticas do processamento:</strong></p>
                                                <ul>
                                                    <li>Especialidades: ${data.data.especialidades_processadas || 0}</li>
                                                    <li>Tipos de credenciado: ${data.data.tipos_credenciado_processados || 0}</li>
                                                    <li>Produtos: ${data.data.produtos_processados || 0}</li>
                                                    <li>Credenciados: ${data.data.credenciados_processados || 0}</li>
                                                </ul>
                                            </div>
                                        `,
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    let errorMessage = `<p>${data.message}</p>`;
                                    
                                    if (data.errors && data.errors.length > 0) {
                                        errorMessage += `
                                            <div class="text-start mt-3">
                                                <p><strong>Erros encontrados:</strong></p>
                                                <ul class="text-danger">
                                        `;
                                        
                                        data.errors.forEach(error => {
                                            errorMessage += `<li>${error}</li>`;
                                        });
                                        
                                        errorMessage += `
                                                </ul>
                                                <p class="text-muted mt-2">Corrija os erros e tente novamente.</p>
                                            </div>
                                        `;
                                    }
                                    
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erro no processamento',
                                        html: errorMessage,
                                        confirmButtonText: 'Entendi'
                                    });
                                }
                            })
                            .catch(error => {
                                console.error('Erro:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erro',
                                    text: 'Ocorreu um erro durante o upload. Tente novamente.'
                                });
                            });
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('Ação cancelada', '', 'info');
                }
            });
        };
    }


    if (document.getElementById('upload-atualizacoes')) {
        document.getElementById('upload-atualizacoes').onclick = function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Realizar upload de atualizações de redes credenciadas a partir de planilha',
                showDenyButton: true,
                confirmButtonText: 'Sim, quero carregar a planilha',
                denyButtonText: `Ainda não tenho certeza`,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    // Modal para upload do arquivo
                    Swal.fire({
                        title: 'Carregue aqui a planilha CSV com as atualizações',
                        html: `
                            <input type="file" id="planilha" accept=".csv" class="swal2-input">
                        `,
                        focusConfirm: false,
                        showCancelButton: true,
                        confirmButtonText: 'Enviar',
                        cancelButtonText: 'Cancelar',
                        preConfirm: () => {
                            const fileInput = document.getElementById('planilha');
                            const file = fileInput.files[0];

                            if (!file) {
                                Swal.showValidationMessage('Por favor, selecione um arquivo CSV.');
                                return false;
                            }

                            // Apenas arquivos CSV
                            if (file.type !== 'text/csv' && !file.name.endsWith('.csv')) {
                                Swal.showValidationMessage('O arquivo deve ser do tipo CSV.');
                                return false;
                            }

                            return file;
                        }
                    }).then((inputResult) => {
                        if (inputResult.isConfirmed) {
                            const formData = new FormData();
                            formData.append('planilha', inputResult.value);
                            formData.append('_token', document.querySelector("input[name='_token']").value);

                            $.ajax({
                                url: '/redes/upload',
                                method: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    Swal.fire('Upload realizado!', '', 'success')
                                        .then(() => location.reload());
                                },
                                error: function(error) {
                                    Swal.fire('Erro ao enviar a planilha', '', 'error');
                                }
                            });
                        }
                    });
                } else if (result.isDenied) {
                    Swal.fire('Ação cancelada', '', 'info');
                }
            });
        }


    }
})();
