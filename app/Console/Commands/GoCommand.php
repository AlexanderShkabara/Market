<?php

namespace App\Console\Commands;

use App\Enums\Param\ParamFilterTypeEnum;
use App\Enums\Role\RoleEnum;
use App\Http\Requests\Client\Category\ProductIndexRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;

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
        $product = Product::find(1);
        $clone = $product->replicate();
        $clone->article = fake()->randomNumber(7);
        $clone->parent_id = $product->id;

        $clone->push();

        foreach ($product->paramProducts as $paramProduct) {
            $cloneParamProduct = $paramProduct->replicate();
            $cloneParamProduct->product_id = $clone->id;
            $cloneParamProduct->push();
        }

        foreach ($product->images as $image) {
            $cloneImage = $image->replicate();
            $cloneImage->product_id = $clone->id;
            $cloneImage->push();
        }
        dd($clone->toArray());
    }
}
