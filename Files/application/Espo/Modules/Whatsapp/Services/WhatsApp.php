<?php
namespace Espo\Modules\Whatsapp\Services;

use Espo\Core\ORM\EntityManager;
use Espo\Modules\Whatsapp\Entities\WhatsAppMessage;

class WhatsApp
{
    public function __construct(private EntityManager $entityManager) {}

    public function createIncomingMessage(string $phone, string $text, string $assignedUserId): WhatsAppMessage
    {
        $msg = $this->entityManager->getNewEntity('WhatsAppMessage');
        $msg->set('phoneNumber', $phone);
        $msg->set('messageText', $text);
        $msg->set('direction', 'incoming');
        $msg->set('assignedUserId', $assignedUserId);
        $this->entityManager->saveEntity($msg);
        return $msg;
    }
}