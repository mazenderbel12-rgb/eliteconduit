<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(public Message $message)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.'.$this->message->Id_Destinataire),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'Id_Message' => $this->message->Id_Message,
            'Id_Expediteur' => $this->message->Id_Expediteur,
            'Id_Destinataire' => $this->message->Id_Destinataire,
            'Contenu' => $this->message->Contenu,
            'DateEnvoi' => optional($this->message->DateEnvoi)->toISOString() ?? (string) $this->message->DateEnvoi,
        ];
    }
}
