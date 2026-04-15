<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('storato:mqtt')]
#[Description('Command description')]
class SubscribeTopicMQTT extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        dd("ciao a tutti");
    }
}
