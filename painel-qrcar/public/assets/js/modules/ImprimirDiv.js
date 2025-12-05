export default function imprimirDiv(button, div) {
    if ($(button) && $(div)) {
        $(button).on('click', button, function () {
            if ($(div).length) {
                // Usa o print.js para imprimir o conteúdo da div
                printJS({
                    printable: div,
                    type: 'html',
                    targetStyles: ['*'] // Inclui todos os estilos aplicados
                });
            }
        });
    }
}
