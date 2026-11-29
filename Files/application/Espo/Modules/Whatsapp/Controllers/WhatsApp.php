<?php
namespace Espo\Modules\Whatsapp\Controllers;

use Espo\Core\Api\Request;
use Espo\Core\Api\Response;
use Espo\Core\ORM\EntityManager;
use Espo\Core\Utils\Config;
use Espo\Entities\User;
use Espo\Modules\Whatsapp\Services\WhatsApp as WhatsAppService;

class WhatsApp
{
    public function __construct(
        private User $user,
        private EntityManager $entityManager,
        private Config $config
    ) {}

    public function getActionWebhook(Request $request, Response $response): void
    {
        $response->writeBody(json_encode(['status' => 'ok']));
    }

    public function postActionWebhook(Request $request, Response $response): void
    {
        $raw = $request->getParsedBody();
        $payload = is_array($raw) ? $raw : (array) $raw;

        $event = $payload['event'] ?? '';
        if ($event !== 'message') {
            $response->writeBody(json_encode(['received' => true]));
            return;
        }

        $from = $payload['from'] ?? '';
        $chat = $payload['chat'] ?? '';
        $text = $payload['text'] ?? '';
        $isFromMe = !empty($payload['isFromMe']);

        if ($from === '' && $chat === '') {
            $response->writeBody(json_encode(['received' => true]));
            return;
        }

        $phone = $from !== '' ? $from : $chat;
        $direction = $isFromMe ? 'outgoing' : 'incoming';
        $defaultUserId = $this->config->get('plugawapiDefaultAssignedUserId');

        $service = new WhatsAppService($this->entityManager, $this->config);
        $service->createMessage($phone, $text, $chat, $direction, $defaultUserId ?: null);

        $response->writeBody(json_encode(['received' => true]));
    }
}