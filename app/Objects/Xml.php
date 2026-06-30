<?php

namespace App\Objects;

use DOMDocument;
use SimpleXMLElement;

class Xml
{

    private SimpleXMLElement $xml;
    private string $encoding = 'utf-8';
    private string $version = '1.0';


    public function __construct()
    {
        $this->xml = new SimpleXMLElement(sprintf('<?xml version="%s" encoding="%s"?><data version="%s"></data>', $this->version, $this->encoding, $this->version));
    }

    protected function arrayToXml(array $data, SimpleXMLElement $xml, null|string $child = null): void
    {
        foreach ($data as $key => $value) {
            // Если ключ является числовым, мы используем имя элемента 'item'
            // if (is_numeric($key)) {
            //     $key = 'item';
            // }

            if ($child && array_is_list($data)) {
                $key = str($child)->singular();
            }

            if (is_array($value)) {
                $subnode = $xml->addChild($key);
                $this->arrayToXml($value, $subnode, $key);
            } else {
                $xml->addChild($key, htmlspecialchars((string)$value));
            }
        }
    }

    public function fromArray(array $data): string
    {
        $this->arrayToXml($data, $this->xml);
        $dom = new DOMDocument($this->version);
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($this->xml->asXML());

        return $dom->saveXML();
    }

    public function __call(string $method, array|string $val): self
    {
        $val = $val[0];
        if (is_array($val)) {
            $this->arrayToXml($val, $this->xml);
        } else {
            $this->xml->addChild($method, $val);
        }
        return $this;
    }
}
