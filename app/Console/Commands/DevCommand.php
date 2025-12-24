<?php

namespace App\Console\Commands;

use App\Enums\ParamTypeEnum;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Console\Command;

class DevCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command developer';

    /**
     * Execute the console command.
     */
    public function handle()
    {
//        $product = Product::find(4);
//        dd($product->has_params);
//        dd(ParamTypeEnum::valuesAsString());

        $productGroup = ProductGroup::find(6);
        dd($productGroup->has_products);
    }
}
