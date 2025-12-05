export default async function geraCsv(tipo) {
    const url = "/"+tipo+"/csv";
    
    const urlFilter =  window.location.href;
    const urlObj = new URL(urlFilter);
    const path = urlObj.pathname;

    // Captura o filtro como a última parte do caminho (antes de parâmetros)
    const filtro = decodeURIComponent(path.split('/').pop()); // "todos" ou outro valor
    
    const paramsUrl = new URLSearchParams(urlObj.search);

    const inicio = paramsUrl.get('inicio');
    const fim = paramsUrl.get('fim');
    const protocolo = paramsUrl.get('protocolo') ?? '';
    const codigoEmpresa = paramsUrl.get('codigo_empresa');

    const params = {
        filtro: filtro,
        inicio: inicio,
        fim: fim,
        protocolo: protocolo,
        codigo_empresa: codigoEmpresa,
        token: document.querySelector('input[name="_token"]').value
    };

    console.log(params)
    const csrfToken = document.querySelector('input[name="_token"]').value;

    try {
        const loader = $('#loader');
        loader.removeClass("d-none");
        
        const response = await $.ajax({
            url: url,
            type: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            data: JSON.stringify(params),
            dataType: 'text'
        });
        
        loader.addClass("d-none");
    
        const blob = new Blob([response], { type: 'text/csv' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = tipo+`-${filtro}-${inicio}-${fim}-${protocolo}.csv`;
    
        link.click();
    } catch (error) {
        console.error('Erro ao gerar o CSV:', error);
        alert('Erro ao gerar o CSV, por favor tente novamente.');
        $('#loader').addClass("d-none");
    }
}
