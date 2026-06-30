<?php

namespace App\Models\Adaptors\V3;

class ServiceOrderAdaptor
{

    public static function act(array $data): array
    {
        $result = [];

        'order_id',
	'act_date',
	'client_name',
	'company_name',
	'client_requisites',
	'company_requisites',
	'signature_client_name',
	'signature_director_name',

        return $result;
    }

    public static function conclusion(array $data): array
    {
        $result = [];

    'order_id',
	'requisites',
	'document_date',	
    'item_name',
	'item_sn',
	'item_sale_date',	
    'item_receiving_date',	
    'client_name',
	'client_phone',
	'guarantee_availability',
	'seller_record',
	'external_damage',
	'client_damage_detected',
	'diagnostic',
	'damage_reason',
	'recovery_recommendation',
	'signature_name',

        return $result;
    }
}

'uuid',
'order_id',
	'requisites',
	'document_date',	
    'item_name',
	'item_sn',
	'item_sale_date',	
    'item_receiving_date',	    
    'client_name',
	'client_phone',
    'client_requisites',
    'company_name',
	'company_requisites',
    'signature_client_name',
	'signature_director_name',
	'guarantee_availability',
	'seller_record',
	'external_damage',
	'client_damage_detected',
	'diagnostic',
	'damage_reason',
	'recovery_recommendation',
	'signature_name',
    'act_date',
    