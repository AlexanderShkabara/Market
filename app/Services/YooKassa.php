<?php


namespace App\Services;



use YooKassa\Client;

class YooKassa
{
    public $client;

    /**
     * YooKassa constructor.
     * @param $client
     */
    public function __construct()
    {
        $this->client = new Client();
        $this->client->setAuth(env('YOOKASSA_SHOP_ID'), env('YOOKASSA_KEY'));
    }

    public function createPayment($value, $courses)
    {
        return $this->client->createPayment(
            array(
                'amount' => array(
                    'value' => $value,
                    'currency' => 'RUB',
                ),
                'confirmation' => array(
                    'type' => 'redirect',
                    'return_url' => url('/transactions/confirmation'),
                ),
                'capture' => true,
                'description' => $courses,
            ),
            uniqid('', true)
        );
    }

}
