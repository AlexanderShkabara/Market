<?php

namespace App\Console\Commands;

use App\Components\Yookassa;
use App\Enums\Order\StatusEnum;
use Illuminate\Console\Command;
use YooKassa\Client;

class GoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'go';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dd(StatusEnum::combine());
    }
}
