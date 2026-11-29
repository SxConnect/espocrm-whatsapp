<?php
namespace Espo\Modules\Whatsapp\Services;

use Espo\Core\ORM\EntityManager;
use Espo\Core\Utils\Config;
use Espo\Modules\Whatsapp\Entities\WhatsAppMessage;

class WhatsApp
{
    public function __construct(
        private EntityManager $entityManager,
        private Config $config
    ) {}

    public function createIncomingMessage(string $phone, string $text, string $waMessageId, ?string $assignedUserId): WhatsAppMessage
    {
        $msg = $this->entityManager->getNewEntity('WhatsAppMessage');
        $msg->set('phoneNumber', $phone);
        $msg->set('messageText', $text);
        $msg->set('direction', 'incoming');
        $msg->set('waMessageId', $waMessageId);
        $msg->set('status', 'received');
        if ($assignedUserId) {
            $msg->set('assignedUserId', $assignedUserId);
        }
        $this->entityManager->saveEntity($msg);
        return $msg;
    }

    public function sendText(string $to, string $text): bool
    {
        $phoneNumberId = $this->config->get('whatsappPhoneNumberId');
        $accessToken = $this->config->get('whatsappAccessToken');

        if (!$phoneNumberId || !$accessToken) {
            return false;
        }

        $url = 'https://graph.facebook.com/v20.0/' . $phoneNumberId . '/messages';
        $body = json_encode([
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => ['body' => $text],
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken,
        ]);
        $result = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code >= 200 && $code < 300) {
            $msg = $this->entityManager->getNewEntity('WhatsAppMessage');
            $msg->set('phoneNumber', $to);
            $msg->set('messageText', $text);
            $msg->set('direction', 'outgoing');
            $msg->set('status', 'sent');
            $this->entityManager->saveEntity($msg);
            return true;
        }
        return false;
    }
}