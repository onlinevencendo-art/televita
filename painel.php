<?php
require_once __DIR__ . '/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Configurações Globais
$options = new Options();
$options->set('isRemoteEnabled', true); 
$options->set('defaultFont', 'Arial');

function formatarData($data) {
    if (!$data) return "";

    // Substitui barras por hifens antes de ler a data, evitando o erro
    $dataLimpa = str_replace('/', '-', $data);
    $dataObjeto = date_create($dataLimpa);
    
    // Se a data for inválida, retorna como foi digitada
    if (!$dataObjeto) return $data;

    $dia = date_format($dataObjeto, 'd');
    $mesNum = date_format($dataObjeto, 'm');
    $ano = date_format($dataObjeto, 'Y');

    $meses = [
        "01"=>"Janeiro","02"=>"Fevereiro","03"=>"Março","04"=>"Abril",
        "05"=>"Maio","06"=>"Junho","07"=>"Julho","08"=>"Agosto",
        "09"=>"Setembro","10"=>"Outubro","11"=>"Novembro","12"=>"Dezembro"
    ];

    return $dia . " de " . $meses[$mesNum] . " de " . $ano;
}

if (isset($_POST['gerar'])) {

    // 2. Carrega o HTML base
    $html = file_get_contents("upa.html");

    // 3. Lógica do QR Code
    // Utilizamos a API do goqr.me para gerar a imagem baseada no link enviado
    $linkQRCode = $_POST['qr_link'] ?: "https://google.com"; // Link padrão caso esteja vazio
    $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($linkQRCode);

    // 4. Organiza os dados para substituição
    $dataFormatada = formatarData($_POST['data']);
    
    $dados = [
        "{{ENDERECO}}"      => nl2br(htmlspecialchars($_POST['endereco'])),
        "{{PACIENTE}}"      => htmlspecialchars($_POST['paciente']),
        "{{ORGAO}}"         => htmlspecialchars($_POST['orgao']),
        "{{DATA}}"          => date("d/m/Y", strtotime($_POST['data'])),
        "{{HORA}}"          => $_POST['hora'],
        "{{DIAS}}"          => $_POST['dias'],
        "{{CID}}"           => htmlspecialchars($_POST['cid']),
        "{{MEDICO}}"        => htmlspecialchars($_POST['medico']),
        "{{CRM}}"           => htmlspecialchars($_POST['crm']),
        "{{DATA_EXTENSO}}"  => $dataFormatada,
        "{{QR_CODE}}"       => $qrCodeUrl // Aqui injetamos a URL da imagem gerada pela API
    ];

    // 5. Substitui os placeholders
    foreach ($dados as $chave => $valor) {
        $html = str_replace($chave, $valor, $html);
    }

    // 6. Inicializa o Dompdf
    $dompdf = new Dompdf($options); 
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $dompdf->stream("atestado_" . time() . ".pdf", ["Attachment" => true]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel UPA - Gerador de Atestados</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { color: #2c3e50; text-align: center; border-bottom: 2px solid #27ae60; padding-bottom: 10px; }
        label { font-weight: bold; display: block; margin-top: 10px; color: #34495e; }
        input, textarea {
            width: 100%;
            margin-top: 5px;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .qr-section {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 4px;
            border-left: 5px solid #3498db;
            margin-bottom: 15px;
        }
        button {
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            font-size: 18px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover { background-color: #219150; }
    </style>
</head>
<body>

    <h2>Painel Administrativo UPA</h2>

    <form method="POST">
        <div class="qr-section">
            <label>Link de Validação (QR Code, sempre o mesmo):</label>
            <input type="url" name="qr_link" placeholder="https://SEU-DOMINIO/validar.php?service=upa" required>
        </div>

        <label>Endereço da Unidade:</label>
        <textarea name="endereco" rows="2" placeholder="Rua, Número, Bairro..."></textarea>

        <label>Nome do Paciente:</label>
        <input type="text" name="paciente" required>

        <label>Órgão Emissor:</label>
        <input type="text" name="orgao" value="UPA 24h">

        <div style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Data:</label>
                <input type="date" name="data" required>
            </div>
            <div style="flex: 1;">
                <label>Hora:</label>
                <input type="time" name="hora">
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Dias de Afastamento:</label>
                <input type="number" name="dias" value="1">
            </div>
            <div style="flex: 1;">
                <label>CID:</label>
                <input type="text" name="cid" placeholder="Ex: Z00.0">
            </div>
        </div>

        <label>Médico Responsável:</label>
        <input type="text" name="medico" required>

        <label>CRM:</label>
        <input type="text" name="crm" required>

        <button type="submit" name="gerar">📄 Gerar PDF com QR Code</button>
    </form>

</body>
</html>