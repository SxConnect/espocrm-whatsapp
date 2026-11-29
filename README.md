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

## Configuração do WhatsApp Business API (Cloud API)

Adicione as chaves abaixo em `data/config-internal.php` do EspoCRM:

```php
'whatsappPhoneNumberId' => 'SEU_PHONE_NUMBER_ID',
'whatsappAccessToken' => 'SEU_ACCESS_TOKEN',
'whatsappVerifyToken' => 'TOKEN_DE_VERIFICACAO_WEBHOOK',
'whatsappDefaultAssignedUserId' => 'ID_DO_USUARIO_RESPONSAVEL',
```

No Meta Developer Portal, configure o webhook para:
```
https://seu-dominio/api/v1/WhatsApp/action/webhook
```
com o Verify Token acima. O endpoint responde ao desafio (GET) e recebe mensagens (POST).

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
