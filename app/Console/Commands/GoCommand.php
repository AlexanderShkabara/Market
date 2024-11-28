<?php

namespace App\Console\Commands;

use App\Enums\Param\ParamFilterTypeEnum;
use App\Enums\Role\RoleEnum;
use App\Http\Requests\Client\Category\ProductIndexRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\YooKassa;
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
//        $price = auth()->user()->carts_total_sum;

        $client = new YooKassa();
        $courses = implode('-', [1, 2]);
        $result = $client->createPayment('100.00', $courses);
        dd(111111);
    }
}
