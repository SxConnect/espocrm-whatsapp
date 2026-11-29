<?php
namespace Espo\Modules\Whatsapp\Controllers;

use Espo\Core\Api\Request;
use Espo\Core\Api\Response;
use Espo\Core\Controllers\RecordBase;
use Espo\Core\ORM\EntityManager;
use Espo\Core\Utils\Config;
use Espo\Modules\Whatsapp\Services\WhatsApp;

class WhatsApp extends RecordBase
{
    public function __construct(
        private EntityManager $entityManager,
        private Config $config,
        private WhatsApp $whatsAppService
    ) {
        parent::__construct($entityManager);
    }

    public function getActionWebhook(Request $request, Response $response): void
    {
        $response->writeBody(json_encode(['status' => 'ok']));
    }

    public function postActionWebhook(Request $request, Response $response): void
    {
        $payload = $request->getParsedBody() ?? [];

        $event = $payload['event'] ?? '';
        if ($event !== 'message') {
            $response->writeBody(json_encode(['received' => true]));
            return;
        }

        $from = $payload['from'] ?? '';
        $chat = $payload['chat'] ?? '';
        $text = $payload['text'] ?? '';
        $isFromMe = !empty($payload['isFromMe']);
        $session = $payload['session'] ?? '';

        if ($from === '' && $chat === '') {
            $response->writeBody(json_encode(['received' => true]));
            return;
        }

        $phone = $from !== '' ? $from : $chat;
        $direction = $isFromMe ? 'outgoing' : 'incoming';
        $defaultUserId = $this->config->get('plugawapiDefaultAssignedUserId');

        $this->whatsAppService->createMessage($phone, $text, $chat, $direction, $defaultUserId ?: null);

        $response->writeBody(json_encode(['received' => true]));
    }
}