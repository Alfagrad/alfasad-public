<?php

namespace App\Jobs;

use App\Actions\RequestToUT;
use App\Models\Profile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\SaleProduct;

class ReturnItemsDataToServer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $result;
    public Profile $profile;

    public function __construct(array $result, Profile $profile)
    {
        $this->result = $result;
        $this->profile = $profile;
    }

    public function handle(): void
    {
        Log::debug('🔥 Отправка обработанных заявок на возврат клиентов менеджера: ' . $this->profile->email);
        $xml = "<?xml version='1.0' encoding='utf-8'?>\n<data version='1.0'>\n";
        $xml .= "<type>return</type>\n";
        $xml .= "<returns>\n";
        foreach ($this->result as $key => $value) {
            foreach($value as $returnItem) {
                $customerSaleProduct = SaleProduct::where('id', $returnItem['sale_product_id'])->first();
                
                $productUuid = $customerSaleProduct->uuid_product;
                $contractorUnp = $customerSaleProduct->sale->unp_contractor;
    
                /* all current product sales for customer */
                $customerSalesOfCurrentProduct = SaleProduct::allCustomerProductSale($productUuid, $contractorUnp)->get();

                if($returnItem['return_sale_product_amount'] > $customerSalesOfCurrentProduct[0]->amount) {
                    $processedAmount = $returnItem['return_sale_product_amount'];
                    while($processedAmount > 0) {
                        for($i = 0; $i < count($customerSalesOfCurrentProduct); $i++) {
                            $currentSaleReturnAmount = $processedAmount >= $customerSalesOfCurrentProduct[$i]->amount ? $customerSalesOfCurrentProduct[$i]->amount : $processedAmount;
    
                            if($currentSaleReturnAmount == 0) {
                                $processedAmount -= $currentSaleReturnAmount;
                                continue;
                            }
    
                            $xml .= "<return>\n";
                            $xml .= "<return_request_number>$key</return_request_number>\n";
                            $xml .= "<uuid_document>{$customerSalesOfCurrentProduct[$i]->sale->uuid_document}</uuid_document>\n";
                            $xml .= "<type_document>{$customerSalesOfCurrentProduct[$i]->sale->type_document}</type_document>\n";
                            $xml .= "<number>{$customerSalesOfCurrentProduct[$i]->sale->number}</number>\n";
                            $xml .= "<date>{$customerSalesOfCurrentProduct[$i]->sale->date}</date>\n";
                            $xml .= "<uuid_organization>{$customerSalesOfCurrentProduct[$i]->sale->uuid_organization}</uuid_organization>\n";
                            $xml .= "<uuid_contractor>{$customerSalesOfCurrentProduct[$i]->sale->uuid_contractor}</uuid_contractor>\n";
                            $xml .= "<unp_contractor>{$customerSalesOfCurrentProduct[$i]->sale->unp_contractor}</unp_contractor>\n";
                            $xml .= "<uuid_partner>{$customerSalesOfCurrentProduct[$i]->sale->uuid_partner}</uuid_partner>\n";
                            $xml .= "<uuid_contract>{$customerSalesOfCurrentProduct[$i]->sale->uuid_contract}</uuid_contract>\n";
                            $xml .= "<uuid_agreement>{$customerSalesOfCurrentProduct[$i]->sale->uuid_agreement}</uuid_agreement>\n";
                            $xml .= "<uuid_storage>{$customerSalesOfCurrentProduct[$i]->sale->uuid_storage}</uuid_storage>\n";
                            $xml .= "<uuid_product>{$customerSalesOfCurrentProduct[$i]->uuid_product}</uuid_product>\n";
                            $xml .= "<uuid_party>{$customerSalesOfCurrentProduct[$i]->uuid_party}</uuid_party>\n";
                            $xml .= "<price>{$customerSalesOfCurrentProduct[$i]->price}</price>\n";
                            $xml .= "<id>{$key}</id>\n";
                            $xml .= "<type>{$returnItem['type']}</type>\n";
                            $xml .= "<return_sale_product_amount>{$currentSaleReturnAmount}</return_sale_product_amount>\n";
                            $xml .= "<status>{$returnItem['status']}</status>\n";
                            $xml .= "<comment>{$returnItem['comment']}</comment>\n";
                            $xml .= "</return>\n";
                            $processedAmount -= $currentSaleReturnAmount;
                        }
                    }
                } else {
                    $xml .= "<return>\n";
                    $xml .= "<return_request_number>$key</return_request_number>\n";
                    $xml .= "<uuid_document>{$customerSaleProduct->sale->uuid_document}</uuid_document>\n";
                    $xml .= "<type_document>{$customerSaleProduct->sale->type_document}</type_document>\n";
                    $xml .= "<number>{$customerSaleProduct->sale->number}</number>\n";
                    $xml .= "<date>{$customerSaleProduct->sale->date}</date>\n";
                    $xml .= "<uuid_organization>{$customerSaleProduct->sale->uuid_organization}</uuid_organization>\n";
                    $xml .= "<uuid_contractor>{$customerSaleProduct->sale->uuid_contractor}</uuid_contractor>\n";
                    $xml .= "<unp_contractor>{$customerSaleProduct->sale->unp_contractor}</unp_contractor>\n";
                    $xml .= "<uuid_partner>{$customerSaleProduct->sale->uuid_partner}</uuid_partner>\n";
                    $xml .= "<uuid_contract>{$customerSaleProduct->sale->uuid_contract}</uuid_contract>\n";
                    $xml .= "<uuid_agreement>{$customerSaleProduct->sale->uuid_agreement}</uuid_agreement>\n";
                    $xml .= "<uuid_storage>{$customerSaleProduct->sale->uuid_storage}</uuid_storage>\n";
                    $xml .= "<uuid_product>{$customerSaleProduct->uuid_product}</uuid_product>\n";
                    $xml .= "<uuid_party>{$customerSaleProduct->uuid_party}</uuid_party>\n";
                    $xml .= "<price>{$customerSaleProduct->price}</price>\n";
                    $xml .= "<id>{$key}</id>\n";
                    $xml .= "<type>{$returnItem['type']}</type>\n";
                    $xml .= "<return_sale_product_amount>{$returnItem['return_sale_product_amount']}</return_sale_product_amount>\n";
                    $xml .= "<status>{$returnItem['status']}</status>\n";
                    $xml .= "<comment>{$returnItem['comment']}</comment>\n";
                    $xml .= "</return>\n";
                }
            }
        }
        $xml .= "</returns>\n";
        $xml .= "</data>";

        Log::info("📂 Отправка данных на сервер: \n" . $xml);

        $status_code = (new RequestToUT())->__invoke($xml);

        if ($status_code === 200) {
            Log::info("✅ Заявки на врозврат успешно отправлены на сервер от менеджера: " . $this->profile->email);
        } else {
            Log::error("❌ Ошибка при отправке заявок на возврат на сервер от менеджера: " . $this->profile->email);
        }
    }
}
