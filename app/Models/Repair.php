<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use App\Enums\RepairStatus;

class Repair extends Model
{

    // protected $connection = 'mysql2';

    protected $guarded = [];

    protected $fillable = ['id_1c', 'unp',  'uuid', 'document_name', 'profile_id', 'partner_uuid', 'item_uuid', 'serial', 'receipt_date', 'shipment_date', 'check_date', 'return_item', 'repair_type', 'repair_sum', 'paid', 'name', 'state', 'state_id', 'state_name', 'deletion_mark', 'comment', 'works'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected $attributes = [
        'document_name' => '',
        'state_id' => '',
        'state_name' => '',
    ];

    public function paid(): Attribute
    {
        return Attribute::make(fn(null|string|int $value): string => match ($value) {
            1 => 'Оплачено',
            default => 'Не оплачено',
        });
    }

    public function repairType(): Attribute
    {
        return Attribute::make(fn(null|string|int $value): string => match ($value) {
            0 => 'Платный',
            1 => 'Бесплатный',
            default => '',
        });
    }

    public function status(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $status = RepairStatus::tryFrom($this->state_id);
                $baseStatus = $status ? $status->getLabel() : 'Статус не определен';

                if ($status === RepairStatus::DONE_SERVICE_ORDER && !$this->return_item) {
                    $date = date('d.m.Y', strtotime($this->shipment_date . '+ 1 days'));

                    return "{$baseStatus} (ожидаемая дата доставки в пункт выдачи {$date})";
                }
                 
                if ($status === RepairStatus::ISSUED_SERVICE_ORDER) {
                    return $baseStatus . ' ' . $this->check_date;
                }
                
                return match ($this->return_item) {
                    1 => $baseStatus . ' (возврат денежных средств)',
                    2 => $baseStatus . ' (замена на новое изделие)',
                    default => $baseStatus
                };
            }
        );
    }
}
