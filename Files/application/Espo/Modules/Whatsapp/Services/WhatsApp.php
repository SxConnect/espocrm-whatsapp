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

    public function createMessage(string $phone, string $text, string $chatJid, string $direction, ?string $assignedUserId): WhatsAppMessage
    {
        $displayName = $phone;

        // Try to find a contact by phone number (strip JID suffix)
        $cleanPhone = preg_replace('/@.*$/', '', $phone);
        if ($cleanPhone !== '' && ctype_digit(str_replace('+', '', $cleanPhone))) {
            $contact = $this->entityManager->getRDBRepositoryByClass(\Espo\Entities\Contact::class)
                ->where(['phoneNumber' => $cleanPhone])
                ->findOne();
            if ($contact) {
                $displayName = $contact->get('name') ?: $cleanPhone;
            }
        }

        $msg = $this->entityManager->getNewEntity('WhatsAppMessage');
        $msg->set('name', $displayName);
        $msg->set('phoneNumber', $phone);
        $msg->set('messageText', $text);
        $msg->set('direction', $direction);
        $msg->set('waMessageId', $chatJid);
        $msg->set('status', $direction === 'incoming' ? 'received' : 'sent');
        if ($assignedUserId) {
            $msg->set('assignedUserId', $assignedUserId);
        }
        $this->entityManager->saveEntity($msg);
        return $msg;
    }

    public function sendText(string $to, string $text): bool
    {
        $baseUrl = rtrim((string) $this->config->get('plugawapiBaseUrl'), '/');
        $sessionId = $this->config->get('plugawapiSessionId');

        if (!$baseUrl || !$sessionId) {
            return false;
        }

        $url = $baseUrl . '/api/sessions/' . $sessionId . '/messages';
        $body = json_encode(['to' => $to, 'message' => $text]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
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