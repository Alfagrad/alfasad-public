<?php

namespace App\Observers;

use App\Enums\PriceSegmentPartner;
use App\Models\Agreement;
use App\Models\Profile;
use Exception;

class ProfileObserver
{

    public function creating(Profile $profile): void
    {
        $profile = $this->sanitize($profile);
    }

    public function updating(Profile $profile): void
    {
        $profile = $this->sanitize($profile);

        // if ($profile->agreement_uuid) {
        //     $agreement = Agreement::findOrFail($profile->agreement_uuid);
        //     if (
        //         !is_null($agreement->segment_partner_uuid)
        //         && !in_array($agreement->segment_partner_uuid, array_merge(profile()->segments, [PriceSegmentPartner::C->value]))
        //     ) {
        //         throw new Exception("Неверное соглашение");
        //     }
        // }
    }

    private function sanitize(Profile $profile): Profile
    {
        $profile->partner_uuid = empty($profile->partner_uuid) ? null : $profile->partner_uuid;
        return $profile;
    }
}
