# EspoCRM WhatsApp Integration

Extensão para o EspoCRM que integra o WhatsApp com atendimento multiusuário.

## Funcionalidades

- Entidade `WhatsAppMessage` para armazenar mensagens (entrada/saída).
- Webhook para receber mensagens do provedor de WhatsApp (Evolution API / WhatsApp Business API).
- Roteamento por responsável: cada mensagem é atribuída a um usuário (setor).
- ACL nativa do EspoCRM: usuários comuns veem apenas suas mensagens; `comercial@palmaris.com.br` e `contato@palmaris.com.br` (admins) veem todas.

## Estrutura

```
Files/          -> arquivos copiados para a raiz do EspoCRM
manifest.json   -> manifesto da extensão
```

## Instalação

1. Compacte a pasta em um `.zip` (manifest.json na raiz).
2. No EspoCRM: Administração → Extensões → Instalar (upload do .zip).
3. Reconstrua (Rebuild) se solicitado.

## Configuração do PlugaWAPI (WhatsApp não oficial)

O PlugaWAPI é um gateway WhatsApp self-hosted (Go) que pareia por QR Code e suporta
mensagens de texto/mídia, grupos, contatos e webhooks.

1. Rode o PlugaWAPI (ex.: `go run ./cmd/server -addr :8080`) e pareie a conta pelo QR Code.
2. Anote o `session id` retornado/criado.
3. Adicione em `data/config-internal.php` do EspoCRM:

```php
'plugawapiBaseUrl' => 'http://localhost:8080',
'plugawapiSessionId' => 'SEU_SESSION_ID',
'plugawapiDefaultAssignedUserId' => 'ID_DO_USUARIO_RESPONSAVEL',
```

4. Registre o webhook no PlugaWAPI apontando para o EspoCRM:

```bash
curl -X POST http://localhost:8080/api/webhook -H 'Content-Type: application/json' \
  -d '{"url":"https://seu-dominio-espocrm/api/v1/WhatsApp/action/webhook"}'
```

Ou defina a env `PLUGAWAPI_WEBHOOK_URL` no PlugaWAPI.

Mensagens recebidas viram registros `WhatsAppMessage` no EspoCRM; envio via `WhatsApp::sendText()`.

## Configuração do webhook

Aponte o provedor de WhatsApp para:
```
https://seu-dominio/api/v1/WhatsApp/action/webhook
```

## Permissões (multiatendente)

- Crie uma Role para atendentes com acesso `own` a `WhatsAppMessage`.
- `comercial@palmaris.com.br` e `contato@palmaris.com.br` devem ser admins (ou Role com acesso `all`).
- Cada mensagem é atribuída ao responsável (assignedUser), garantindo isolamento.

## Desenvolvimento

Este repositório mantém a extensão. Para publicar nova versão, incremente `version` no `manifest.json` e gere o .zip.

## Painel de Chat Nativo (fase 2)

O plugin inclui a estrutura base do painel de chat nativo:

- `client/modules/whatsapp/src/views/chat.js` — view (source)
- `client/modules/whatsapp/res/templates/chat.tpl` — template
- `client/modules/whatsapp/css/chat.css` — estilos
- `client/modules/whatsapp/views/chat.js` — view transpilada (AMD)

Para ativar no EspoCRM:
1. Copie `client/modules/whatsapp/` para `client/modules/whatsapp/` na instalação do EspoCRM.
2. Registre a view no clientDefs (ex.: `"chatView": "whatsapp:views/chat"`).
3. (Opcional) Recompile o client com `npm run transpile` se modificar o source.

O painel embute o PlugaWAPI em um iframe, fornecendo chat, contatos e histórico dentro do EspoCRM.
