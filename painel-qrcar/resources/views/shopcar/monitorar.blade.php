<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoramento ShopCar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a1a1a; color: #fff; }
        .logs { height: 70vh; overflow-y: auto; background: #2d2d2d; border-radius: 5px; padding: 15px; }
        .log-entry { margin: 5px 0; padding: 8px; border-left: 3px solid #666; }
        .log-entry.success { border-left-color: #4CAF50; background: rgba(76, 175, 80, 0.1); }
        .log-entry.error { border-left-color: #f44336; background: rgba(244, 67, 54, 0.1); }
        .log-entry.warning { border-left-color: #ff9800; background: rgba(255, 152, 0, 0.1); }
        .log-entry.info { border-left-color: #2196F3; background: rgba(33, 150, 243, 0.1); }
        .stat-card { background: #2d2d2d; padding: 15px; border-radius: 5px; text-align: center; }
        .stat-value { font-size: 2em; font-weight: bold; }
        .progress-bar { height: 20px; background: #333; border-radius: 10px; overflow: hidden; }
        .progress-fill { height: 100%; background: #4CAF50; transition: width 0.3s; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-center">🚗 Monitoramento ShopCar Scraper</h1>
            </div>
        </div>
        
        <div class="row mb-4" id="stats">
            <!-- Stats serão atualizados via JS -->
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="logs" id="logs">
                    <!-- Logs serão adicionados aqui -->
                </div>
            </div>
        </div>
    </div>

    <script>
        let eventSource = null;
        let totalIds = 0;
        let processados = 0;
        let sucessos = 0;
        let erros = 0;
        let duplicados = 0;
        
        function conectarSSE() {
            // Obter parâmetros da URL
            const params = new URLSearchParams(window.location.search);
            
            eventSource = new EventSource('/shopcar/processar-batch?' + params.toString());
            
            eventSource.onopen = function() {
                adicionarLog('✅ Conectado ao servidor', 'info');
            };
            
            eventSource.addEventListener('inicio', function(event) {
                const data = JSON.parse(event.data);
                totalIds = data.total;
                adicionarLog(`🚀 ${data.mensagem}`, 'info');
                atualizarStats();
            });
            
            eventSource.addEventListener('processado', function(event) {
                const data = JSON.parse(event.data);
                
                processados++;
                if (data.salvo) {
                    sucessos++;
                    adicionarLog(`✅ ID ${data.id}: ${data.titulo} (${data.tempo}s)`, 'success');
                } else {
                    duplicados++;
                    adicionarLog(`🔁 ID ${data.id}: ${data.titulo} (Duplicado, ${data.tempo}s)`, 'warning');
                }
                
                atualizarStats();
            });
            
            eventSource.addEventListener('erro', function(event) {
                const data = JSON.parse(event.data);
                processados++;
                erros++;
                adicionarLog(`❌ ID ${data.id}: ${data.mensagem}`, 'error');
                atualizarStats();
            });
            
            eventSource.addEventListener('conclusao', function(event) {
                const data = JSON.parse(event.data);
                adicionarLog('🎉 Processamento concluído!', 'info');
                adicionarLog(`📊 Estatísticas: ${data.sucessos} sucessos, ${data.erros} erros, ${data.duplicados} duplicados`, 'info');
                eventSource.close();
            });
            
            eventSource.onerror = function(error) {
                console.error('Erro SSE:', error);
                adicionarLog('❌ Erro na conexão com o servidor', 'error');
                setTimeout(conectarSSE, 5000); // Reconectar após 5 segundos
            };
        }
        
        function adicionarLog(mensagem, tipo = 'info') {
            const logsDiv = document.getElementById('logs');
            const logEntry = document.createElement('div');
            logEntry.className = `log-entry ${tipo}`;
            logEntry.innerHTML = `[${new Date().toLocaleTimeString()}] ${mensagem}`;
            logsDiv.appendChild(logEntry);
            logsDiv.scrollTop = logsDiv.scrollHeight;
        }
        
        function atualizarStats() {
            const progresso = totalIds > 0 ? (processados / totalIds * 100).toFixed(1) : 0;
            
            document.getElementById('stats').innerHTML = `
                <div class="col-md-2">
                    <div class="stat-card">
                        <div class="stat-value">${processados}</div>
                        <div>Processados</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-card">
                        <div class="stat-value">${sucessos}</div>
                        <div>Sucessos</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-card">
                        <div class="stat-value">${erros}</div>
                        <div>Erros</div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="stat-card">
                        <div class="stat-value">${duplicados}</div>
                        <div>Duplicados</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div>Progresso: ${progresso}%</div>
                        <div class="progress-bar mt-2">
                            <div class="progress-fill" style="width: ${progresso}%"></div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Iniciar conexão quando a página carregar
        window.onload = function() {
            conectarSSE();
            atualizarStats();
        };
        
        // Tentar reconectar se a conexão for fechada
        window.addEventListener('beforeunload', function() {
            if (eventSource) {
                eventSource.close();
            }
        });
    </script>
</body>
</html>