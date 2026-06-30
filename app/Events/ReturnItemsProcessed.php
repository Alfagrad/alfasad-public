<?php

namespace App\Events;

use App\Models\Profile;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReturnItemsProcessed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $result = [];
    public Profile $profile;

    /**
     * Create a new event instance.
     */
    public function __construct(array $result, Profile $profile)
    {
        $this->result = $result;
        $this->profile = $profile;
    }
    
    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}