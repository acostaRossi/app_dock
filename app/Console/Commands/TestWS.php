<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\MqttMessageReceived;
class TestWS extends Command
{
    protected $signature = 'esp32:send {message=Ciao ESP32}';
    protected $description = 'Send a WebSocket message to esp32 channel';

    public function handle(): int
    {
        $message = $this->argument('message');

        $this->info("Sending message: " . $message);

        broadcast(new MqttMessageReceived(
            topic: 'esp32/test',
            message: $message
        ));

        $this->info("Message broadcasted!");

        return self::SUCCESS;
    }
}
