<?php
// api_cotacoes.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('America/Sao_Paulo'); // Definir timezone

function getCotacoesDoDia($codigoMoeda, DateTime $data) {
    $dataFormatada = $data->format('m-d-Y');
    $url = "https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/"
         . "CotacaoMoedaDia(moeda='{$codigoMoeda}',dataCotacao=@dataCotacao)?@dataCotacao='{$dataFormatada}'"
         . "&\$orderby=dataHoraCotacao%20asc&\$format=json";

    $json = curlGetJson($url);
    return $json['value'] ?? [];
}

function curlGetJson($url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_FAILONERROR => true,
        CURLOPT_FOLLOWLOCATION => true
    ]);
    
    $resposta = curl_exec($ch);
    
    if (curl_errno($ch)) {
        error_log('Erro cURL: ' . curl_error($ch));
        curl_close($ch);
        return null;
    }
    
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        error_log("HTTP Error {$httpCode} ao acessar: {$url}");
        return null;
    }

    return json_decode($resposta, true);
}

function getUltimaCotacaoUtil($codigoMoeda, DateTime $dataBase) {
    $data = clone $dataBase;
    for ($i = 0; $i < 7; $i++) {
        $cotacoes = getCotacoesDoDia($codigoMoeda, $data);
        if (!empty($cotacoes)) {
            return end($cotacoes);
        }
        $data->modify('-1 day');
    }
    return null;
}

function getMelhorCotacaoAtualizada($codigoMoeda) {
    try {
        $hoje = new DateTime();
        $cotacoesHoje = getCotacoesDoDia($codigoMoeda, $hoje);
        $primeiraHoje = $cotacoesHoje[0] ?? null;
        $ultimaAnterior = getUltimaCotacaoUtil($codigoMoeda, (clone $hoje)->modify('-1 day'));

        if ($primeiraHoje && $ultimaAnterior) {
            $compraHoje = floatval($primeiraHoje['cotacaoCompra']);
            $compraAnterior = floatval($ultimaAnterior['cotacaoCompra']);

            return ($compraHoje > $compraAnterior) ? [
                'data' => $primeiraHoje['dataHoraCotacao'],
                'compra' => $compraHoje
            ] : [
                'data' => $ultimaAnterior['dataHoraCotacao'],
                'compra' => $compraAnterior
            ];
        } elseif ($primeiraHoje) {
            return [
                'data' => $primeiraHoje['dataHoraCotacao'],
                'compra' => floatval($primeiraHoje['cotacaoCompra'])
            ];
        } elseif ($ultimaAnterior) {
            return [
                'data' => $ultimaAnterior['dataHoraCotacao'],
                'compra' => floatval($ultimaAnterior['cotacaoCompra'])
            ];
        }
        return null;
    } catch (Exception $e) {
        error_log("Erro ao obter cotação {$codigoMoeda}: " . $e->getMessage());
        return null;
    }
}

function aplicarTaxa($valor, $taxa = 11) {
    if ($valor === null) return null;
    // Calcula com máxima precisão e converte para float
    return (float)($valor * (1 + $taxa / 100));
}

function formatarMoeda($valor) {
    if ($valor === null) return '---';
    return 'R$ ' . number_format($valor, 4, ',', '.'); 
}

function obterCotacoesFormatadas($taxa = 11, $minutosCache = 15) {
    $hoje = new DateTime();

    $diaSemana = (int)$hoje->format('N');
    if ($diaSemana >= 6) {
        return [
            'status' => 'fechado',
            'mensagem' => 'Cotações indisponíveis no final de semana'
        ];
    }

    $horaAtual = new DateTime();
    $horaInicio = new DateTime('10:25');
    $horaFim = new DateTime('16:30');

    if ($horaAtual < $horaInicio || $horaAtual > $horaFim) {
        return [
            'status' => 'fechado',
            'mensagem' => 'Aguardando cotações...'
        ];
    }

    $arquivoCache = sys_get_temp_dir() . '/easylog_cotacoes_cache.json';
    
    // Verifica cache válido
    if (file_exists($arquivoCache) && 
        (time() - filemtime($arquivoCache) < $minutosCache * 60)) {
        $cache = json_decode(file_get_contents($arquivoCache), true);
        if (isset($cache['USD']['valor_final'])) {
            return $cache;
        }
    }
    
    // Obtém cotações brutas com fallback
    $cotacoesBrutas = [];
    $moedas = ['USD', 'EUR', 'GBP'];
    
    foreach ($moedas as $moeda) {
        $cotacao = getMelhorCotacaoAtualizada($moeda);
        if ($cotacao !== null) {
            $cotacoesBrutas[$moeda] = $cotacao;
        }
    }
    
    // Processa as cotações
    $cotacoesProcessadas = [];
    foreach ($moedas as $moeda) {
        $cotacao = $cotacoesBrutas[$moeda] ?? null;
        $valorBase = $cotacao['compra'] ?? null;
        $valorComTaxa = aplicarTaxa($valorBase, $taxa);
        
        $cotacoesProcessadas[$moeda] = [
            'valor_base' => $valorBase,
            'taxa_aplicada' => $taxa,
            'valor_final' => $valorComTaxa,
            'valor_formatado' => formatarMoeda($valorComTaxa),
            'data' => $cotacao['data'] ?? null,
            'disponivel' => $valorBase !== null
        ];
    }
    
    // Salva no cache apenas se obteve alguma cotação
    if (!empty($cotacoesBrutas)) {
        file_put_contents($arquivoCache, json_encode($cotacoesProcessadas));
    }
    
    return $cotacoesProcessadas;
}

// Função opcional - pode ser removida se não for usada
function obterCotacoesComCache($minutos = 10) {
    return obterCotacoesFormatadas(11, $minutos);
}
?>