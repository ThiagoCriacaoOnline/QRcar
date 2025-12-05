<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Importação ShopCar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            padding: 30px;
        }

        h1 {
            margin-bottom: 20px;
        }

        .container {
            max-width: 700px;
            background: #1e293b;
            padding: 20px;
            border-radius: 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .box {
            background: #020617;
            padding: 15px;
            border-radius: 8px;
        }

        .box span {
            display: block;
            font-size: 26px;
            font-weight: bold;
            margin-top: 5px;
            color: #38bdf8;
        }

        .progress-container {
            height: 25px;
            background: #020617;
            border-radius: 999px;
            overflow: hidden;
            margin: 20px 0;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #22c55e, #38bdf8);
            width: 0%;
            transition: 0.4s ease;
        }

        .log {
            background: #020617;
            height: 180px;
            overflow-y: auto;
            padding: 10px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 13px;
        }

        .buttons {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            background: #38bdf8;
            color: #020617;
            cursor: pointer;
            font-weight: bold;
        }

        button.stop {
            background: #ef4444;
            color: #fff;
        }

    </style>

</head>
<body>

<div class="container">
    <h1>🚗 Importação ShopCar</h1>

    <div class="grid">
        <div class="box">Total Fonte <span id="total">-</span></div>
        <div class="box">Último ID Banco <span id="ultimo">-</span></div>
        <div class="box">Processados <span id="processados">-</span></div>
        <div class="box">Faltam <span id="faltam">-</span></div>
    </div>

    <div class="progress-container">
        <div id="progressBar" class="progress-bar"></div>
    </div>

    <div id="percentual" style="text-align:right; font-size:18px; margin-bottom:15px;">0%</div>

    <div class="log" id="log"></div>

    <div class="buttons">
        <button onclick="executarLoop()">▶ Iniciar</button>
        <button class="stop" onclick="pararLoop()">⛔ Parar</button>
    </div>
</div>

<script>
const baseUrl = "http://192.168.1.182:8000/api/v1/shopcar";

let rodando = false;

const totalEl = document.getElementById("total");
const ultimoEl = document.getElementById("ultimo");
const processadosEl = document.getElementById("processados");
const faltamEl = document.getElementById("faltam");
const progressBar = document.getElementById("progressBar");
const percentualEl = document.getElementById("percentual");
const logEl = document.getElementById("log");

const espera = (ms) => new Promise(resolve => setTimeout(resolve, ms));

function log(msg) {
    const now = new Date().toLocaleTimeString();
    logEl.innerHTML += `[${now}] ${msg}<br>`;
    logEl.scrollTop = logEl.scrollHeight;
}

async function executarLoop() {
    if (rodando) return;

    rodando = true;
    log("🚀 Importação iniciada...");

    while (rodando) {
        try {
            const response = await fetch(baseUrl);
            const data = await response.json();

            if (data.erro) {
                log("❌ ERRO: " + data.mensagem);
                rodando = false;
                return;
            }

            totalEl.innerText = data.total_fonte;
            ultimoEl.innerText = data.ultimo_id_banco;
            processadosEl.innerText = data.processados_nesta_execucao;
            faltamEl.innerText = data.faltam;

            const processadosTotal = data.total_fonte - data.faltam;
            const percentual = ((processadosTotal / data.total_fonte) * 100).toFixed(1);

            progressBar.style.width = percentual + "%";
            percentualEl.innerText = percentual + "%";

            log(`✅ Importados: ${processadosTotal}/${data.total_fonte} | Faltam: ${data.faltam}`);

            if (data.faltam <= 0) {
                log("🎉 Importação finalizada com sucesso!");
                rodando = false;
                return;
            }

            await espera(1000);

        } catch (error) {
            log("❌ Erro na requisição: " + error.message);
            rodando = false;
        }
    }
}

function pararLoop() {
    rodando = false;
    log("⛔ Processo interrompido pelo usuário.");
}
</script>

</body>
</html>
