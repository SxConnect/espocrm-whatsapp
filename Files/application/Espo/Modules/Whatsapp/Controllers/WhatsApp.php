<?php
namespace Espo\Modules\Whatsapp\Controllers;

use Espo\Core\Api\Request;
use Espo\Core\Api\Response;
use Espo\Core\Controllers\RecordBase;

class WhatsApp extends RecordBase
{
    public function postActionWebhook(Request $request, Response $response): void
    {
        $data = $request->getParsedBody() ?? [];
        $response->writeBody(json_encode(['received' => true]));
    }
}