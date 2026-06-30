<?php

namespace App\Listeners;

use App\Actions\RequestToUT;
use App\Enums\Agreements;
use App\Events\OrderCreated;
use App\Helpers\XMLHelper;
use App\Support\DTOs\ServicePhotoDTO;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class OrderCreatedToUT extends Listener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderCreated $event): void
    {
        $order = $event->order;
        $isClient = $order->profile->role->isClient();
        
        $serviceAgreements = [
            Agreements::Service->value,
        ];

        $type = in_array($order->agreement_uuid, $serviceAgreements)
            ? 'service'
            : 'request';

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="utf-8"?><data></data>');

        $xml->addAttribute('version', '1.0');
        $xml->addChild('type', $type);
        $xml->addChild('id', $order->id);
        $xml->addChild('address', $order->address);
        $xml->addChild('email', $order->profile->email);
        $xml->addChild('agreement', $order->agreement_uuid);
        $xml->addChild('sum', $order->price);
        $xml->addChild('comment', htmlspecialchars($order->comment));
        $xml->addChild('client_name', $order->client_name);
        $xml->addChild('client_phone', $order->client_phone);
        $xml->addChild('item_uuid', $order->item_uuid);
        $xml->addChild('item_sn', $order->item_sn);
        $xml->addChild('item_sale_date', $order->item_sale_date);
        $xml->addChild('item_defect', $order->item_defect);
        $xml->addChild('item_diagnostic', $order->item_diagnostic);
        $xml->addChild('products');

        foreach ($order->items as $itemOrder) {
            $product = $xml->products->addChild('product');
            $product->addChild('uuid', $itemOrder->uuid);
            $product->addChild('amount', $itemOrder->pivot->item_count);
            $product->addChild('sum', $itemOrder->pivot->item_sum_price);
        }

        if (!$isClient) {
            $xml->addChild('photos');
            $photos = $order->servicePhotos->photos();
            foreach ($photos as $dto) {
                /** @var ServicePhotoDTO $dto */
                $photo = $xml->photos->addChild('photo');
                $photo->addChild('content', $dto->content);
                $photo->addChild('name', $dto->name);
                $photo->addChild('extension', $dto->extension);
            }
        }

        $XMLHelper = new XMLHelper();
        $xml = $XMLHelper->beauty_xml($xml);

        $status_code = (new RequestToUT())->__invoke($xml);

        if ($status_code == 200) {
            $order->update(['is_send' => 1]);
        }
    }
}
