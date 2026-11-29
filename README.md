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
