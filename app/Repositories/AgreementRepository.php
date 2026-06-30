<?php

namespace App\Repositories;

use App\Enums\Agreements;
use App\Models\Agreement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AgreementRepository
{

    public static function priceTypesFromItemPriceGroups(array|Collection $itemPriceGroupUuids): Collection
    {
        /** Если не выбрано соглашение, то нет и уточнений */
        // $agreement = profile()->agreement;
        $agreement = self::current();
        if (!$agreement || !$agreement->exists) {
            return collect([]);
        }

        $agreementPriceTypes =  DB::table('agreement_price_group')
            ->select('price_type_uuid', 'price_group_uuid')
            ->where('agreement_uuid', $agreement->uuid)
            ->whereIn('price_group_uuid', $itemPriceGroupUuids)
            ->get();

        return $agreementPriceTypes;
    }

    public static function current(): Agreement
    {
        $profile = profile();

        $isPrice = Str::of(request()->route()?->uri ?? '')->startsWith('price');

        $agreement = match (true) {
            $isPrice && $profile->price_settings->is_active => $profile->price_settings->agreement,
            $isPrice && !$profile->price_settings->is_active => new Agreement(),
            $profile->agreement->exists => $profile->agreement,
            default => new Agreement(),
        };

        return $agreement;
    }

    public function all(): Collection
    {
        $agreements = Agreement::query()
            ->available()
            ->whereNull('partner_uuid')
            ->get()
            ->sortBy('name', SORT_NATURAL);
        return $agreements;
    }

    public function personal(\Illuminate\Support\Collection $partner_uuids): Collection
    {
        $personal_agreements = Agreement::whereIn('partner_uuid', $partner_uuids)
            ->beforeDate()
            ->get();

        return $this->applyAgreements($personal_agreements);
    }

    public function common(): Collection
    {
        $common_agreements = Agreement::wherePartnerUuid(null)
            ->beforeDate()
            ->get();

        return $this->applyAgreements($common_agreements);
    }

    public function find(?string $uuidOrId): ?Agreement
    {
        return Agreement::whereUuid($uuidOrId)->first();
    }

    public static function clientServiceCanSeePartialPrice(): bool
    {
        return DB::table('partner_segment_partner')
            ->where('partner_uuid', profile()->partner_uuid)
            ->where('segment_partner_uuid', '74d88075-adb9-11f0-beba-000c29350c64')
            ->exists();
    }

    public static function get(array $uuid): Collection
    {
        $agreements = Agreement::whereIn('uuid', $uuid)->available()->get();

        if(self::clientServiceCanSeePartialPrice()) {
            $clientServiceAgreement = Agreement::where('uuid',  Agreements::ClientService->value)
                ->available()
                ->first();

            if ($clientServiceAgreement) {
                $agreements->push($clientServiceAgreement);
            }
        }

        return $agreements;
    }

    public function findAvailable(int $id, array $partnersUuids = []): Agreement
    {
        $type = Agreement::whereId($id)->where(
            fn(Builder $query) => $query->wherePartner('')->orWhereIn('partner_uuid', $partnersUuids)
        );
        return $type;
    }

    private function applyAgreements(Collection $agreements): Collection
    {
        return $agreements;
    }
}
