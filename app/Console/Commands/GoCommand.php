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

        $notifyStatus = str_replace('payment.', '', 'payment.succeeded');
        $status =  isset(StatusEnum::combine()[$notifyStatus]) ? isset(StatusEnum::values()[$notifyStatus]) : StatusEnum::CREATED->value;
        dd($status);
    }
}
