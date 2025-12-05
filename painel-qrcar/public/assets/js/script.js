/*-----------------------------------------------------------------------------------
 Template Name: Admiro
 Template URI: themes.pixelstrap.com/Admiro
 Description: This is Admin Template
 Author: Pixelstrap
 Author URI: https://themeforest.net/user/pixelstrap
 ----------------------------------------------------------------------------------- */
// 01. Loader js
// 02. Tap to top js
// 03. Header DropDown Toggle js
// 04. Full screen js
// 05. Header search js

import { FilePondHandler } from './modules/FilePondHandler.js';
import { DynamicModal } from './modules/DynamicModal.js';
import geraCsv from './modules/geraCSV.js';
import { PasswordValidator } from './modules/PasswordValidator.js';
import { TagsInput } from './modules/ImputMultiSelect.js';

document.addEventListener("DOMContentLoaded", function () {
  const body = document.querySelector("body");
  const html = document.querySelector("html");


  toastr.options = {
    closeButton: true,
    debug: false,
    newestOnTop: true,
    progressBar: true,
    positionClass: "toast-top-right",
    preventDuplicates: false,
    onclick: null,
    showDuration: "300",
    hideDuration: "1000",
    timeOut: "5000",
    extendedTimeOut: "1000",
    showEasing: "swing",
    hideEasing: "linear",
    showMethod: "fadeIn",
    hideMethod: "fadeOut"
};


    /*=====================
        01 Loader Js
    ==========================*/
    $(".loader-wrapper").fadeOut("slow", function () {
      $(this).remove();
    });
  /*=====================
        02 Tap to top js
    ==========================*/
  const button = document.querySelector(".tap-top");
  const displayButton = () => {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 100) {
        button.style.display = "block";
      } else {
        button.style.display = "none";
      }
    });
  };
  const scrollToTop = () => {
    button.addEventListener("click", () => {
      window.scroll({
        top: 0,
        left: 0,
        behavior: "smooth",
      });
      console.log(event);
    });
  };
  displayButton();
  scrollToTop();
  /*=====================
      03 Header DropDown Toggle
  ==========================*/
  body.addEventListener("click", function (event) {
    const headerDropdownMenu = document.querySelectorAll(".custom-menu");
    const dropdownEl = event.target.closest(".custom-dropdown");
    const visible = dropdownEl
      ?.querySelector(".custom-menu")
      .classList.contains("show");
    const dropdownMenuElement = event.target.closest(".custom-menu");
    if (!dropdownMenuElement) {
      headerDropdownMenu.forEach((item) => {
        item.classList.remove("show");
      });
    }
    if (!dropdownEl) return;
    const dropdownMenu = dropdownEl.querySelector(".custom-menu");
    if (!visible) dropdownMenu.classList.add("show");
  });
  /*=====================
      04 Full screen js
  ==========================*/
  $(document).ready(function () {
    $(".full-screen").click(function (event) {
      var elem = document.documentElement;
  
      if (
        (document.fullScreenElement && document.fullScreenElement !== null) ||
        (!document.mozFullScreen && !document.webkitIsFullScreen)
      ) {
        if (elem.requestFullScreen) {
          elem.requestFullScreen();
        } else if (elem.mozRequestFullScreen) {
          elem.mozRequestFullScreen();
        } else if (elem.webkitRequestFullScreen) {
          elem.webkitRequestFullScreen(Element.ALLOW_KEYBOARD_INPUT);
        }
      } else {
        if (document.cancelFullScreen) {
          document.cancelFullScreen();
        } else if (document.mozCancelFullScreen) {
          document.mozCancelFullScreen();
        } else if (document.webkitCancelFullScreen) {
          document.webkitCancelFullScreen();
        }
      }
    });
  });
  
  /*=====================
       05. Header search js
     ==========================*/
  const filterSidebarToggle = document.querySelector(".md-sidebar-toggle");
  const filterSidebarAside = document.querySelector(".md-sidebar-aside");
  filterSidebarToggle?.addEventListener("click", function () {
    filterSidebarAside.classList.toggle("open");
  });
  $(".search").click(function () {
    $(".search-full").addClass("open");
  });
  $(".close-search").click(function () {
    $(".search-full").removeClass("open");
    $("body").removeClass("offcanvas");
  });
  /*=====================
       05. Dark Mode js
    ==========================*/
    if(window.location.pathname.includes("layout-dark.html")){
      $("body").removeClass("light");
      $("body").addClass("dark-only");
      }else{
      $(".dark-mode").on("click", function () {
      const bodyModeDark = $("body").hasClass("dark-only");
      if(!window.location.pathname.includes("layout-dark.html")){
      if (!bodyModeDark) {
      $(".dark-mode").addClass("active");
      localStorage.setItem("mode", "dark-only");
      $("body").addClass("dark-only");
      $("body").removeClass("light");
      }
      else{
      $(".dark-mode").removeClass("active");
      localStorage.setItem("mode", "light");
      $("body").removeClass("dark-only");
      $("body").addClass("light");
      }
      }
      });
      $("body").addClass(
      localStorage.getItem("mode")
      ? localStorage.getItem("mode")
      : "light"
      );
      $(".dark-mode").addClass(
      localStorage.getItem("mode") === "dark-only" ? "active" : " "
      )}
  // product-page-js-start
  var toggleDataElements = document.querySelectorAll(".toggle-data");
  toggleDataElements.forEach(function (element) {
    element.addEventListener("click", function () {
      var productWrapperElements =
        document.querySelectorAll(".product-wrapper");
      productWrapperElements.forEach(function (wrapperElement) {
        wrapperElement.classList.toggle("sidebaron");
      });
    });
  });
  // product-page-js-end
  $(".prooduct-details-box .close").on("click", function (e) {
    var tets = $(this).parent().parent().parent().parent().addClass("d-none");
    console.log(tets);
  });
  /*=====================
    00. Background Image js
    ==========================*/
  $(".bg-center").parent().addClass("b-center");
  $(".bg-img-cover").parent().addClass("bg-size");
  $(".bg-img-cover").each(function () {
    var el = $(this),
      src = el.attr("src"),
      parent = el.parent();
    parent.css({
      "background-image": "url(" + src + ")",
      "background-size": "cover",
      "background-position": "center",
      display: "block",
    });
    el.hide();
  });
  /*=====================
    00. Language js
    ==========================*/
  var tnum = "en";

  $(document).ready(function () {
    if (localStorage.getItem("primary") != null) {
      var primary_val = localStorage.getItem("primary");
      $("#ColorPicker1").val(primary_val);
      var secondary_val = localStorage.getItem("secondary");
      $("#ColorPicker2").val(secondary_val);
    }

    $(document).click(function (e) {
      $(".translate_wrapper, .more_lang").removeClass("active");
    });
    $(".translate_wrapper .current_lang").click(function (e) {
      e.stopPropagation();
      $(this).parent().toggleClass("active");

      setTimeout(function () {
        $(".more_lang").toggleClass("active");
      }, 5);
    });

    /*TRANSLATE*/
    translate(tnum);

    $(".more_lang .lang").click(function () {
      $(this).addClass("selected").siblings().removeClass("selected");
      $(".more_lang").removeClass("active");

      var i = $(this).find("i").attr("class");
      var lang = $(this).attr("data-value");
      var tnum = lang;
      translate(tnum);

      $(".current_lang .lang-txt").text(lang);
      $(".current_lang i").attr("class", i);
    });
  });

  function translate(tnum) {
    $(".lan-1").text(trans[0][tnum]);
    $(".lan-2").text(trans[1][tnum]);
    $(".lan-3").text(trans[2][tnum]);
  }

  var trans = [
    {
      en: "General",
      es: "Paneloj",
      fr: "GÃ©nÃ©rale",
    },
    {
      en: "Widgets",
      es: "Vidin",
      fr: "widgets",
    },
    {
      en: "Page layout",
      es: "Paneloj",
      fr: "Tableaux",
    },
  ];


/*=====================
       00. submit token reset password
    ==========================*/
    if($('[data-submit-token="enviar-token-recuperar-senha"]').length){
      $('[data-submit-token="enviar-token-recuperar-senha"]').click(() => {
          const email = $('[data-email="campo-email-recuperar-senha"]').val();
          const toastElement = document.getElementById("erro-campo-de-email");
          const toastEmail = new bootstrap.Toast(toastElement);
          const token = $("input[name='_token']").val();
  
          if (!email) {
              $("#toast-mensagem-de-erro").text("Email vazio");
              $(toastElement).removeClass('bg-danger bg-warning bg-success bg-info');          
              $(toastElement).addClass('bg-danger');
              toastEmail.show();
              return;
          }
  
          $.ajax({
              url: "/recuperar-senha/token",
              method: "POST",
              data: { 
                  email: email,
                  "_token": token
              },
              success: function(response) {
                  $("#toast-mensagem-de-erro").text(response.mensagem);
                  $(toastElement).removeClass('bg-danger bg-warning bg-success bg-info');
                  
                  if(response.status == 200) {
                      $(toastElement).addClass('bg-success');
                  } else {
                      $(toastElement).addClass('bg-warning');
                  }
                  
                  toastEmail.show();
              },
              error: function(xhr) {
                  let errorMessage = "Erro ao processar a solicitação";
                  
                  // Tenta obter mensagem de erro da resposta JSON
                  try {
                      const response = JSON.parse(xhr.responseText);
                      if (response.error) {
                          errorMessage = response.error;
                      } else if (response.messages && response.messages.email) {
                          errorMessage = response.messages.email[0];
                      }
                  } catch (e) {
                      console.error("Erro ao analisar resposta:", e);
                  }
                  
                  $("#toast-mensagem-de-erro").text(errorMessage);
                  $(toastElement).removeClass('bg-danger bg-warning bg-success bg-info');
                  $(toastElement).addClass('bg-danger');
                  toastEmail.show();
              }
          });
      });
  }

  /*=====================
       00. Slides
    ==========================*/

  // campo de imagem usada no slide do usuário
  let slideProfile = document.querySelector("#image");
  if(slideProfile){
      let filePondHandler = new FilePondHandler();
      filePondHandler.register1('#slide-file', slideProfile.value);
  } else {
      if(document.querySelector("#slide-file")){
          let filePondHandler = new FilePondHandler();
          filePondHandler.register1('#slide-file');
      }
  }

  // Em slides habilita ou desbilita os campos de relção externa ou interna de um slide
  let relacao = $("#form-redirection-type");

  relacao.change(function () {
      const valor = $(this).val();
      const urlField = $("#url-field");
      const url = $("#form-url");
      const internalService = $("#form-internal-service");
      const internalServiceLabel = $("label[for='form-internal-service']");
      const target = $("#form-target");
      const targetLabel = $("label[for='form-target']");

      if (valor === "external") {
          // Mostrar campos externos
          urlField.show();
          url.show();
          target.show();
          targetLabel.show();

          // Esconder campos internos
          internalService.hide();
          internalServiceLabel.hide();

          // Resetar valor de campos internos
          internalService.val('');
      } else if (valor === "internal") {
          // Mostrar campos internos
          internalService.show();
          internalServiceLabel.show();

          // Esconder campos externos
          url.hide();
          urlField.hide();
          target.hide();
          targetLabel.hide();

          // Resetar valores de campos externos
          url.val('');
          target.val('');
      } else {
          // Caso nenhum seja selecionado, esconder todos
          url.hide();
          urlField.hide();
          internalService.hide();
          internalServiceLabel.hide();
          target.hide();
          targetLabel.hide();

          // Resetar todos os valores
          url.val('');
          internalService.val('');
          target.val('');
      }
  });


  // ----------------------------------------------------------------------------
  // -----------------  EXCLUSÃO  -----------------------------------------------
  // ----------------------------------------------------------------------------

    const arrayDeletes = [
      '/mapeamento/categorias/deletar',            //0
      '/mapeamento/questoes/deletar',                //1
      '/users/deletar',                               //2
      '/configuracoes/tipos-de-usuarios/deletar',      //3
      '/marketing/slides/deletar',                      //4
      '/marketing/popups/deletar',                       //5
      '/redes/deletar',                                   //6
      "/redes/tipos/deletar",                              //7
      "/telefones/excluir",                                //8
      "/produtos/deletar",                                //9
      "/beneficiarios/deletar",                          //10
      "/beneficiarios/ativar",                          //11
      "/credenciados/tipos/deletar",                   //12
      "/telefones/excluir",                           //13
      "/produtos/deletar",                           //14
      "/atualizacoes/delete",                       //15
      "/configuracoes/perfis/deletar",             //16
      "/usuarios/deletar",                        //17
      "/planos/deletar",                         //18
  ];

  let dynamicModalHandler = new DynamicModal();

  const deleteButtons = document.querySelectorAll(".delete-btn");

  deleteButtons.forEach((element) => {
      element.addEventListener('click', () => {
          const entityId = element.getAttribute('data-entity-id');
          const indexDelete = element.getAttribute('data-index-delete');
          const tipo = element.getAttribute('data-type');
          const actionBase = arrayDeletes[indexDelete];
          // console.log(entityId, indexDelete, actionBase);
          document.getElementById('item-name').textContent = element.getAttribute('data-name');
          
          dynamicModalHandler.configure(entityId, actionBase, tipo);
      })
  });

  // ----------------------------------------------------------------------------

  if (document.querySelector("#reembolso-csv")) {
    const botao = document.querySelector("#reembolso-csv");
    // botao.addEventListener("click", geraCsv('reembolsos'));
    botao.addEventListener("click", () => geraCsv('reembolso'));
  }

  // ----------------------------------------------------------------------------
  // -----------------  FIM EXCLUSÃO  -------------------------------------------
  // ----------------------------------------------------------------------------

$(() => {
  function setupSelectAllEspecialidades() {
    $('#selecionar-todas-ativas').off('click').on('click', function() {
      const todasMarcadas = $('input[name="escolha-especialidades[]"]:checked').length === $('input[name="escolha-especialidades[]"]').length;
      
      $('input[name="escolha-especialidades[]"]').prop('checked', !todasMarcadas);
      $(this).text(todasMarcadas ? 'Selecionar Todas' : 'Deselecionar Todas');
    });
  }
  
  function setupSelectAllProdutos() {
    $('#selecionar-todos-produtos').off('click').on('click', function() {
      const todasMarcadas = $('input[name="produtos[]"]:checked').length === $('input[name="produtos[]"]').length;
      
      $('input[name="produtos[]"]').prop('checked', !todasMarcadas);
      $(this).text(todasMarcadas ? 'Selecionar Todos' : 'Deselecionar Todos');
    });
  }

  setupSelectAllEspecialidades();
  setupSelectAllProdutos();
});


    $("#form-cnpj").mask("00.000.000/0000-00");
    $("#form-crm").mask("0000000");
    $("[data-uf]").mask("AA");
    $("[data-ddd]").mask("00");
    $("[data-numero]").mask("0 0000-0000");
    $("[data-cep]").mask("00000-000");

    document.querySelectorAll('[data-cep]').forEach(input => {
        input.addEventListener('input', async function () {
            const cep = this.value.replace(/\D/g, ''); // Remove caracteres não numéricos
            const grupo = this.getAttribute('data-cep'); // Obtém o número do grupo
            console.log(cep)
            console.log(grupo)
            console.log(document.querySelector(`[data-logradouro="${grupo}"]`))
    
            // Limpa os campos enquanto o usuário digita
            document.querySelector(`[data-logradouro="${grupo}"]`).value = '';
            document.querySelector(`[data-complemento="${grupo}"]`).value = '';
            document.querySelector(`[data-bairro="${grupo}"]`).value = '';
            document.querySelector(`[data-cidade="${grupo}"]`).value = '';
            document.querySelector(`[data-estado="${grupo}"]`).value = '';
            document.querySelector(`[data-ddd="${grupo}"]`).value = '';
            document.querySelector(`[data-uf="${grupo}"]`).value = '';
    
            if (cep.length === 8) { // Verifica se o CEP tem 8 dígitos
                const endereco = await getAndress(cep);
                if (endereco) {
                    // Preenche os campos do grupo correspondente
                    document.querySelector(`[data-logradouro="${grupo}"]`).value = endereco.logradouro || '';
                    document.querySelector(`[data-complemento="${grupo}"]`).value = endereco.complemento || '';
                    document.querySelector(`[data-bairro="${grupo}"]`).value = endereco.bairro || '';
                    document.querySelector(`[data-cidade="${grupo}"]`).value = endereco.localidade || '';
                    document.querySelector(`[data-estado="${grupo}"]`).value = endereco.uf || '';
                    document.querySelector(`[data-ddd="${grupo}"]`).value = endereco.ddd || '';
                    document.querySelector(`[data-uf="${grupo}"]`).value = endereco.uf || '';
                } else {
                    alert('CEP inválido ou não encontrado.');
                }
            }
        });
    });

    let addressGroupCounter = 2;
    let phoneGroupCounter = 2;

    // Adicionar novos grupos de endereço
    if (document.querySelector('#add-address')) {
        const addAddress = document.querySelector('#add-address');
        addAddress.addEventListener('click', () => {
            const groupContainer = document.querySelector('[data-grupo-endereco]');

            const content = `
                <div class="address-group mb-4 mt-4 pb-4" data-grupo-endereco="${addressGroupCounter}">
                    <div class="row g-3" data-grupo="${addressGroupCounter}">
                        <div class="col-md-3">
                            <label class="form-label">CEP</label>
                            <input type="text" name="cep[]" class="form-control" placeholder="00000-000" required data-cep="${addressGroupCounter}">
                        </div>
                        
                        <div class="col-md-7">
                            <label class="form-label">Logradouro</label>
                            <input type="text" name="logradouro[]" class="form-control" placeholder="Logradouro" required data-logradouro="${addressGroupCounter}" readonly>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">Número</label>
                            <input type="text" name="log-numero[]" class="form-control" placeholder="Nº" required data-log-numero="${addressGroupCounter}">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Complemento</label>
                            <input type="text" name="complemento[]" class="form-control" placeholder="Complemento" data-complemento="${addressGroupCounter}">
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Bairro</label>
                            <input type="text" name="bairro[]" class="form-control" placeholder="Bairro" required data-bairro="${addressGroupCounter}" readonly>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Cidade</label>
                            <input type="text" name="cidade[]" class="form-control" placeholder="Cidade" required data-cidade="${addressGroupCounter}" readonly>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Estado</label>
                            <input type="text" name="estado[]" class="form-control" placeholder="Estado" required data-estado="${addressGroupCounter}" readonly>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">DDD</label>
                            <input type="text" name="ddd[]" class="form-control" placeholder="DDD" required data-ddd="${addressGroupCounter}" readonly>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">UF</label>
                            <input type="text" name="uf[]" class="form-control" placeholder="UF" required data-uf="${addressGroupCounter}" readonly>
                        </div>
                        
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-address" data-remover-endereco="${addressGroupCounter}">
                                <i class="fa-solid fa-trash"></i> Remover Endereço
                            </button>
                        </div>
                    </div>
                </div>
                `;

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = content;

            groupContainer.appendChild(tempDiv.firstElementChild);
            configureCepListener(); 
            configureRemoveListener(); 

            addressGroupCounter++
        });
    }

    // Adicionar novos grupos de telefones
    if (document.querySelector('#add-phones')) {
        const addPhone = document.querySelector('#add-phones');
        addPhone.addEventListener('click', () => {
            const groupContainer = document.querySelector('[data-numbers-container]');

            const content = `
                <div class="phone-group mb-3 border-bottom pb-3 mt-4" data-numbers-container="${phoneGroupCounter}">
                    <div class="row g-3" data-numbers-group="${phoneGroupCounter}">
                        <div class="col-md-2">
                            <label class="form-label">DDD</label>
                            <input type="text" name="ddd-phone[${phoneGroupCounter}][]" class="form-control" placeholder="DDD" required data-ddd data-ddd-phone="${phoneGroupCounter}">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Número</label>
                            <input type="text" name="number[${phoneGroupCounter}][]" class="form-control" placeholder="Número" required data-numero data-number-phone="${phoneGroupCounter}">
                        </div>
                        
                        <div class="col-md-4">
                            <div class="form-check pt-4">
                                <input type="checkbox" name="is_whatsapp[${phoneGroupCounter}][]" class="form-check-input" id="whatsapp${phoneGroupCounter}" data-whatsapp="${phoneGroupCounter}">
                                <label class="form-check-label" for="whatsapp${phoneGroupCounter}">WhatsApp</label>
                            </div>
                        </div>
                        
                        <div class="col-md-12 whatsapp-message-container" style="display:none;" data-whatsapp-message="${phoneGroupCounter}">
                            <label class="form-label">Mensagem do WhatsApp</label>
                            <textarea name="whatsapp_message[${phoneGroupCounter}][]" class="form-control" placeholder="Digite a mensagem padrão para WhatsApp" rows="2"></textarea>
                        </div>
                        
                        <div class="col-md-12 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-address" data-remove-phone="${phoneGroupCounter}">
                                <i class="fa-solid fa-trash"></i> Remover
                            </button>
                        </div>
                    </div>
                </div>
                `;

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = content;

            groupContainer.appendChild(tempDiv.firstElementChild);
            $("[data-ddd]").mask("00");
            $("[data-numero]").mask("0 0000-0000");

            configureWhatsappToggle();
            configureRemovePhone();
            phoneGroupCounter++
        });
    }

    const element = document.getElementById('escolha-especialidades');
    if(element) {
        const choices = new Choices(element, {
            removeItemButton: true,
        });
    }

    const element2 = document.getElementById('escolha-produtos');
    if(element2) {
        const choices = new Choices(element2, {
            removeItemButton: true,
        });
    }

});

$(document).ready(function() {
  // Adiciona o atributo data-search dinamicamente a todas as linhas
  $('tbody tr').each(function() {
      const nomeFantasia = $(this).find('strong').text().toLowerCase();
      const razaoSocial = $(this).find('small:contains("Razão Social:")').text().replace('Razão Social:', '').trim().toLowerCase();
      $(this).attr('data-search', nomeFantasia + ' ' + razaoSocial);
  });

  // Função de filtro otimizada
  function filterTable() {
      const searchText = $('#searchInput').val().toLowerCase().trim();
      let hasResults = false;
      
      $('tbody tr').each(function() {
          const rowText = $(this).data('search');
          if (searchText === '' || rowText.includes(searchText)) {
              $(this).removeClass('d-none');
              hasResults = true;
          } else {
              $(this).addClass('d-none');
          }
      });
      
      // Mostrar/ocultar mensagem de nenhum resultado
      $('#noResults').toggleClass('d-none', hasResults || searchText === '');
  }
  
  // Evento de digitação na pesquisa com debounce para performance
  let searchTimeout;
  $('#searchInput').on('keyup', function() {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(filterTable, 300);
  });
  
  // Limpar pesquisa
  $('#clearSearch').on('click', function() {
      $('#searchInput').val('').trigger('keyup').focus();
  });
  
  // Focar no campo de pesquisa ao carregar a página
  $('#searchInput').focus();
});



async function getAndress(cep) {
  console.log(cep, `https://viacep.com.br/ws/${cep}/json/`)
  try {
      const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
      if (!response.ok) {
          throw new Error('Erro ao buscar o endereço.');
      }
      const endereco = await response.json();
      if (endereco.erro) {
          throw new Error('CEP não encontrado.');
      }
      return endereco; // Retorna o objeto com os dados do endereço
  } catch (error) {
      console.error('Erro:', error.message);
      return null;
  }
}

function configureCepListener() {
  $("[data-cep]").mask("00000-000");
  document.querySelectorAll('[data-cep]').forEach(input => {
      input.addEventListener('input', async function () {
          const cep = this.value.replace(/\D/g, ''); // Remove caracteres não numéricos
          const grupo = this.getAttribute('data-cep'); // Obtém o número do grupo

          // Limpa os campos enquanto o usuário digita
          document.querySelector(`[data-logradouro="${grupo}"]`).value = '';
          document.querySelector(`[data-complemento="${grupo}"]`).value = '';
          document.querySelector(`[data-bairro="${grupo}"]`).value = '';
          document.querySelector(`[data-cidade="${grupo}"]`).value = '';
          document.querySelector(`[data-estado="${grupo}"]`).value = '';
          document.querySelector(`[data-ddd="${grupo}"]`).value = '';
          document.querySelector(`[data-uf="${grupo}"]`).value = '';

          if (cep.length === 8) { // Verifica se o CEP tem 8 dígitos
              const endereco = await getAndress(cep);
              if (endereco) {
                  // Preenche os campos do grupo correspondente
                  document.querySelector(`[data-logradouro="${grupo}"]`).value = endereco.logradouro || '';
                  document.querySelector(`[data-complemento="${grupo}"]`).value = endereco.complemento || '';
                  document.querySelector(`[data-bairro="${grupo}"]`).value = endereco.bairro || '';
                  document.querySelector(`[data-cidade="${grupo}"]`).value = endereco.localidade || '';
                  document.querySelector(`[data-estado="${grupo}"]`).value = endereco.uf || '';
                  document.querySelector(`[data-ddd="${grupo}"]`).value = endereco.ddd || '';
                  document.querySelector(`[data-uf="${grupo}"]`).value = endereco.uf || '';
              } else {
                  alert('CEP inválido ou não encontrado.');
              }
          }
      });
  });
}

function configureRemoveListener() {
    document.querySelectorAll('.remove-address').forEach(button => {
        button.addEventListener('click', function () {
            const grupo = this.getAttribute('data-remover-endereco');
            const groupToRemove = document.querySelector(`[data-grupo="${grupo}"]`);
            if (groupToRemove) {
                groupToRemove.remove();
            }
        });
    });
}

function configureRemovePhone() {
    console.log(document.querySelectorAll('[data-remove-phone]'));
    document.querySelectorAll('[data-remove-phone]').forEach(button => {
        button.addEventListener('click', function () {
            const grupo = this.getAttribute('data-remove-phone');
            const groupToRemove = document.querySelector(`[data-numbers-group="${grupo}"]`);
            if (groupToRemove) {
                groupToRemove.remove();
            }
        });
    });
}

function configureWhatsappToggle() {
    document.querySelectorAll('[data-whatsapp]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const grupo = this.getAttribute('data-whatsapp');
            const messageContainer = document.querySelector(`[data-whatsapp-message="${grupo}"]`);
            if (messageContainer) {
                messageContainer.style.display = this.checked ? '' : 'none';
            }
        });
    });
}

$(() => {
   const resetPasswordInput = document.getElementById('reset-newpassword');
    const resetConfirmPasswordInput = document.getElementById('reset-confirmpassword');
    if (resetPasswordInput && resetConfirmPasswordInput) {
        new PasswordValidator('reset-newpassword', 'reset-confirmpassword', '.password-requirements', 'button-addon22');
    }

    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirmpassword');
    if (passwordInput && confirmPasswordInput) {
        new PasswordValidator('password', 'confirmpassword', '.password-requirements', 'button-addon21');
    }
})

$(() => {
  $('#responsiveTable').DataTable({
    responsive: true,
    language: {
        "decimal": "",
        "emptyTable": "Nenhum dado disponível na tabela",
        "info": "Mostrando _START_ até _END_ de _TOTAL_ registros",
        "infoEmpty": "Mostrando 0 até 0 de 0 registros",
        "infoFiltered": "(filtrado de _MAX_ registros no total)",
        "infoPostFix": "",
        "thousands": ".",
        "lengthMenu": "Mostrar _MENU_ registros",
        "loadingRecords": "Carregando...",
        "processing": "Processando...",
        "search": "Pesquisar:",
        "zeroRecords": "Nenhum registro correspondente encontrado",
        "paginate": {
            "first": "Primeiro",
            "last": "Último",
            "next": "Próximo",
            "previous": "Anterior"
        },
        "aria": {
            "orderable": "Ordenar por esta coluna",
            "orderableReverse": "Inverter ordenação desta coluna"
        }
    },
    pageLength: 10,
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
  });
});


$(document).ready(function() {
    if($(".tags-input-container")){
      new TagsInput($(".tags-input-container"));
    }

    // Aplicar máscara monetária
    if($('#form-preco')) {
      $('#form-preco').mask('###.##0,00', { 
          reverse: true,
          placeholder: "0,00"
      });
    }

    if($('#form-preco-extra')) {
      $('#form-preco-extra').mask('###.##0,00', { 
          reverse: true,
          placeholder: "0,00"
      });
    }
});