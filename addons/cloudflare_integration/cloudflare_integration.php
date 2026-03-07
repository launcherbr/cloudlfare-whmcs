<?php
/**
 * Cloudflare Cache Purge Plugin for WHMCS
 *
 * @package    WHMCS
 * @author     HubApp
 * @copyright  HubApp
 * @license    MIT
 * @version    1.1
 * @link       https://hubapp.com.br/
 */

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function cloudflare_integration_config() {
    return [
        'name' => 'Cloudflare - Limpeza de Cache',
        'description' => 'Módulo para limpeza do cache global ou por URLs específicas na Cloudflare direto do painel.',
        'author' => 'HubApp', // Autor atualizado
        'language' => 'portuguese-br',
        'version' => '1.1', // Versão mantida
        'fields' => [
            'apiToken' => [
                'FriendlyName' => 'API Token',
                'Type' => 'password',
                'Size' => '50',
                'Default' => '',
                'Description' => 'Token gerado no painel da Cloudflare (permissão: Zone.Cache Purge)',
            ],
            'zoneId' => [
                'FriendlyName' => 'Zone ID',
                'Type' => 'text',
                'Size' => '50',
                'Default' => '',
                'Description' => 'ID da Zona (encontrado na página inicial do domínio na Cloudflare)',
            ]
        ]
    ];
}

function cloudflare_integration_activate() {
    return [
        'status' => 'success',
        'description' => 'Módulo ativado com sucesso. Configure o API Token e Zone ID.'
    ];
}

function cloudflare_integration_deactivate() {
    return [
        'status' => 'success',
        'description' => 'Módulo desativado com sucesso.'
    ];
}

function cloudflare_integration_output($vars) {
    $apiToken = $vars['apiToken'];
    $zoneId = $vars['zoneId'];

    // Processa a requisição de limpeza de cache
    if (isset($_POST['purge_type'])) {
        $data = [];
        $mensagemSucesso = "";

        if ($_POST['purge_type'] == 'all') {
            $data = ["purge_everything" => true];
            $mensagemSucesso = "O cache global foi totalmente limpo.";
        } elseif ($_POST['purge_type'] == 'custom' && !empty($_POST['custom_urls'])) {
            // Separa as URLs por quebra de linha e limpa espaços vazios
            $urlsRaw = explode("\n", $_POST['custom_urls']);
            $urlsClean = array_values(array_filter(array_map('trim', $urlsRaw)));
            
            if (count($urlsClean) > 0) {
                // A API da Cloudflare aceita no máximo 30 URLs por requisição no plano gratuito/Pro
                $urlsLimitadas = array_slice($urlsClean, 0, 30);
                $data = ["files" => $urlsLimitadas];
                $mensagemSucesso = "Cache limpo para " . count($urlsLimitadas) . " URL(s) específica(s).";
            }
        }

        if (!empty($data)) {
            $ch = curl_init();
            $url = "https://api.cloudflare.com/client/v4/zones/" . $zoneId . "/purge_cache";
            
            $headers = [
                "Authorization: Bearer " . $apiToken,
                "Content-Type: application/json"
            ];
            
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            $result = json_decode($response, true);
            
            if ($httpCode == 200 && $result['success']) {
                echo '<div class="alert alert-success" style="margin-top:20px;">
                        <strong>Sucesso!</strong> ' . $mensagemSucesso . '
                      </div>';
            } else {
                $erroMsg = isset($result['errors'][0]['message']) ? $result['errors'][0]['message'] : 'Erro desconhecido ou URLs em formato inválido.';
                echo '<div class="alert alert-danger" style="margin-top:20px;">
                        <strong>Erro ao limpar o cache:</strong> ' . $erroMsg . '
                      </div>';
            }
        } else {
            echo '<div class="alert alert-warning" style="margin-top:20px;">
                    <strong>Aviso:</strong> Nenhuma URL foi informada para limpeza.
                  </div>';
        }
    }

    // Interface do Painel - O erro foi corrigido aqui
    echo '
    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 20px;">
        <div style="flex: 1; min-width: 300px; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background: #fff;">
            <h3 style="margin-top: 0; color: #d9534f;"><i class="fas fa-globe"></i> Limpeza Global</h3>
            <p>Força a limpeza de <strong>todo o cache</strong> do WHMCS. Ideal para atualizações de versão ou grandes mudanças de layout.</p>
            <form method="post" action="">
                <input type="hidden" name="purge_type" value="all" />
                <button type="submit" class="btn btn-danger" onclick="return confirm(\'Tem certeza que deseja limpar todo o cache da Cloudflare?\');">
                    Limpar Tudo (Purge Everything)
                </button>
            </form>
        </div>

        <div style="flex: 2; min-width: 300px; padding: 20px; border: 1px solid #ddd; border-radius: 5px; background: #fff;">
            <h3 style="margin-top: 0; color: #0275d8;"><i class="fas fa-file-alt"></i> Limpeza por URL</h3>
            <p>Limpa o cache apenas das páginas ou arquivos (imagens, CSS) especificados. <em>(Máx: 30 URLs)</em></p>
            <form method="post" action="">
                <input type="hidden" name="purge_type" value="custom" />
                <div class="form-group">
                    <label>Insira as URLs completas (uma por linha):</label>
                    <textarea name="custom_urls" class="form-control" rows="4" placeholder="Ex:
https://seudominio.com/assets/css/style.css
https://seudominio.com/logo.png"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    Limpar URLs Específicas
                </button>
            </form>
        </div>
    </div>';
}