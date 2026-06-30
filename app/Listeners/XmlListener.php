<?php

namespace App\Listeners;

use App\Objects\Xml;

class XmlListener extends Listener
{

    protected Xml $xml;

    public function __construct()
    {
        $this->xml = new Xml;
    }
}
