# ☁️ WHMCS Cloudflare Cache Purge

Um módulo Addon leve, nativo e direto ao ponto para WHMCS que permite aos administradores gerenciar e limpar o cache da Cloudflare diretamente pelo painel administrativo. Desenvolvido para facilitar o dia a dia de quem atualiza templates, arquivos estáticos ou precisa forçar a atualização de páginas específicas do sistema.

**Versão:** 1.1  
**Autor:** HubApp  
**Compatibilidade:** WHMCS 8.x / 7.x  

## ✨ Funcionalidades

* **🧹 Limpeza Global (Purge Everything):** Esvazia completamente o cache da zona associada. Possui confirmação de segurança para evitar cliques acidentais.
* **🎯 Limpeza Específica (Custom Purge):** Limpa apenas os arquivos que você desejar (ex: uma nova imagem de logo ou um CSS atualizado). Suporta até 30 URLs simultâneas por requisição.
* **🔒 Seguro e Nativo:** Utiliza o sistema de credenciais criptografadas do próprio WHMCS para armazenar seu API Token no banco de dados.

## ⚠️ Recomendação Crucial: Regra de Cache (Cache Rules)

Para que o WHMCS funcione perfeitamente com a Cloudflare (sem o risco de exibir o carrinho ou a fatura de um cliente para outro), é **obrigatório** configurar uma regra para que a Cloudflare não faça cache de páginas dinâmicas em PHP.

No painel da Cloudflare, acesse **Regras (Rules) > Regras de Cache (Cache Rules)** e crie a seguinte regra:

1. **Nome da regra:** `Ignorar Cache WHMCS (PHP)`
2. **Quando as solicitações recebidas coincidirem... (If...)**
   * **Campo:** `URI cheio` (Full URI)
   * **Operador:** `contém` (contains)
   * **Valor:** `.php`
3. **Então... (Then...)**
   * **Elegibilidade de cache:** Selecione `Ignorar cache` (Bypass cache)
4. Salve e implante a regra.

*Nota: Com essa regra, a Cloudflare continuará entregando todos os seus arquivos estáticos (CSS, JS, Imagens) em alta velocidade, mas deixará o processamento dinâmico (faturas, tickets, senhas) 100% em tempo real direto do seu servidor.*

## ⚙️ Pré-requisitos

* WHMCS instalado e funcionando.
* Extensão PHP `cURL` ativada no servidor.
* Uma conta ativa na Cloudflare gerenciando o domínio do seu WHMCS.

## 🚀 Instalação

1. Faça o download deste repositório.
2. Faça o upload da pasta `cloudflare_integration` para o diretório de módulos Addon do seu WHMCS:
   `/caminho_do_seu_whmcs/modules/addons/`
3. Acesse o painel administrativo do seu WHMCS.
4. Vá em **Configurações (Ícone de Engrenagem) > Módulos Addon** (ou *System Settings > Addon Modules*).
5. Localize **Cloudflare - Limpeza de Cache** e clique em **Ativar**.
6. Clique em **Configurar** no próprio módulo e marque a caixa para conceder permissão de acesso ao seu grupo de administradores.

## 🔑 Configuração (Gerando Credenciais na Cloudflare)

Para que o módulo funcione, informe o **Zone ID** e o **API Token**.

**Como obter o Zone ID:**
1. Na página inicial de "Visão Geral" (Overview) do seu domínio na Cloudflare, role a página para baixo.
2. Copie a sequência alfanumérica em **Zone ID** (na coluna da direita).

**Como criar o API Token:**
1. Vá em **Meu Perfil** (My Profile) > **API Tokens**.
2. Clique em **Criar Token** (Create Token) > **Criar Token Personalizado** (Get started).
3. Dê um nome ao token (ex: *WHMCS Cache Purge*).
4. Em **Permissões** (Permissions), defina: `Zona` | `Cache Purge` | `Editar` (Edit).
5. Em **Recursos da Zona** (Zone Resources), defina: `Incluir` | `Zona Específica` | *Selecione o seu domínio*.
6. Continue e crie o Token. Copie a chave gerada e insira nas configurações do Addon no WHMCS.

## 💻 Como Usar

Com o módulo configurado, acesse o menu superior do WHMCS:
**Addons > Cloudflare - Limpeza de Cache**

A interface apresentará duas opções:
1. **Limpeza Global:** Clique no botão vermelho "Limpar Tudo".
2. **Limpeza por URL:** Digite as URLs completas na caixa de texto (uma por linha) e clique em "Limpar URLs Específicas".

---
**Desenvolvido com 💙 por HubApp | Launcher Tecnologia.**
