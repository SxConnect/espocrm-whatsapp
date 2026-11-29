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
        $mode = $request->getQueryParam('hub_mode') ?? $request->getQueryParam('hub.mode');
        $token = $request->getQueryParam('hub_verify_token') ?? $request->getQueryParam('hub.verify_token');
        $challenge = $request->getQueryParam('hub_challenge') ?? $request->getQueryParam('hub.challenge');

        $verifyToken = $this->config->get('whatsappVerifyToken');

        if ($mode === 'subscribe' && $token === $verifyToken && $challenge) {
            $response->writeBody($challenge);
            return;
        }

        $response->setStatus(403);
        $response->writeBody('Forbidden');
    }

    public function postActionWebhook(Request $request, Response $response): void
    {
        $payload = $request->getParsedBody() ?? [];

        $defaultUserId = $this->config->get('whatsappDefaultAssignedUserId');

        foreach ($payload['entry'] ?? [] as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                $value = $change['value'] ?? [];
                foreach ($value['messages'] ?? [] as $msg) {
                    $from = $msg['from'] ?? '';
                    $text = $msg['text']['body'] ?? ($msg['button']['text'] ?? '');
                    $waId = $msg['id'] ?? '';
                    if ($from === '') {
                        continue;
                    }
                    $this->whatsAppService->createIncomingMessage($from, $text, $waId, $defaultUserId ?: null);
                }
            }
        }

        $response->writeBody(json_encode(['received' => true]));
    }
}