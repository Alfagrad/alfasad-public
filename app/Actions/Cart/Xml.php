<?php

namespace App\Actions\Cart;

use App\Helpers\XMLHelper;
use App\Models\Order;

class Xml
{

    public function __invoke(Order $order): string
    {
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="utf-8"?><data></data>');

        $xml->addAttribute('version', '1.0');
        $xml->addChild('type', 'request');
        $xml->addChild('id', $order->id);
        $xml->addChild('address', $order->address);
        //            if ($delivery_partner_uuid) {
        //                $xml->addChild('partner', $delivery_partner_uuid);
        //            } else {
        //                $xml->addChild('partner');
        //            }
        $xml->addChild('email', $order->profile->email);
        $xml->addChild('agreement', $order->agreement_uuid);
        $xml->addChild('sum', $order->price);
        $xml->addChild('comment', $order->comment);
        $xml->addChild('products');

        foreach ($order->items as $itemOrder) {
            $product = $xml->products->addChild('product');
            $product->addChild('uuid', $itemOrder->uuid);
            $product->addChild('amount', $itemOrder->pivot->item_count);
            $product->addChild('sum', $itemOrder->pivot->item_sum_price);
        }

        $XMLHelper = new XMLHelper();
        $xml = $XMLHelper->beauty_xml($xml);

        return $xml;
    }
}
