<?php

declare(strict_types=1);

namespace Modules\Courier\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Courier\Models\Courier;
use Modules\Courier\Models\CourierLocation;

class CourierLocationUpdated implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public Courier $courier,
        public CourierLocation $location
    ) {
    }

    public function broadcastOn(): Channel
    {
        return new Channel('courier.locations');
    }

    public function broadcastAs(): string
    {
        return 'courier.location.updated';
    }
}
