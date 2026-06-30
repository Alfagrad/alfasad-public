<?php

namespace App\Helpers;

use App\Logging\UtFileLogger;
use Illuminate\Http\Request;
use SimpleXMLElement;


class XMLHelper
{
    // ПРиводит XML в нормальный вид с переносами
    public function beauty_xml($xml)
    {
        $dom = new \DOMDocument("1.0");
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xml->asXML());
        return $dom->saveXML();
    }

    public function get_xml(Request $request, bool $isArray = false)
    {
        ini_set('memory_limit', '1024M');
        $log = ['uri' => $request->getRequestUri()];
        $xget = null; // <-- обязательно

        if (!$request->has('xml')) {
            $xml_msg = @file_get_contents('php://input');
            try {
                $xget = new SimpleXMLElement($xml_msg);
            } catch (\Exception $th) {
                logger($xml_msg);
            }

            $this->toFile($request->getRequestUri(), $xml_msg);
        } else {
            $xget = new SimpleXMLElement($request->get('xml'));
            $this->toFile($request->getRequestUri(), $request->get('xml'));
        }

        if (!$xget) {
            abort(400, "XML не удалось распарсить");
        }

        if ($isArray) {
            $xget = objectToArray($xget);
        }

        return $xget;
    }


    public function toFile(string $uri, string $content): void
    {
        $uri = str($uri)->trim('/')->replace('/', '_');
        app(UtFileLogger::class)->folder($uri)->__invoke($content);
    }
}
