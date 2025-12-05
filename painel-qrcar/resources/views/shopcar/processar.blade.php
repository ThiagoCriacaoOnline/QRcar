{{-- resources/views/shopcar/processar.blade.php --}}
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processar Fichas ShopCar</title>
</head>
<body>
    <h1>Processar Fichas Técnicas ShopCar</h1>
    
    <form id="processarForm">
        <div>
            <label>ID Início: <input type="number" name="inicio" value="13" required></label>
        </div>
        <div>
            <label>ID Fim: <input type="number" name="fim" value="5172" required></label>
        </div>
        <div>
            <label>Intervalo (segundos): <input type="number" name="intervalo" value="2" step="0.5" required></label>
        </div>
        <div>
            <label>Batch Size: <input type="number" name="batch" value="50" required></label>
        </div>
        
        <button type="submit">Iniciar Processamento</button>
    </form>
    
    <div>
        <a href="{{ route('shopcar.monitorar') }}" target="_blank">
            Abrir Monitor em Tempo Real
        </a>
    </div>
    
    <script>
        document.getElementById('processarForm').onsubmit = function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const params = new URLSearchParams(formData);
            
            // Abrir monitor em nova aba
            window.open('/shopcar/monitorar', '_blank');
            
            // Iniciar processamento
            fetch(`/shopcar/processar-batch?${params}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erro ao iniciar processamento');
                    }
                })
                .catch(error => {
                    alert('Erro: ' + error.message);
                });
        };
    </script>
</body>
</html>