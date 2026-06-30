<?php

namespace App\Listeners;

use App\Actions\RequestToUT;
use App\Events\UserCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UserCreatedToUt extends XmlListener
{

    /**
     * Handle the event.
     */
    public function handle(UserCreated $event): void
    {
        $profile = $event->profile->toArray();


        array_key_rename($profile, 'email', 'user_email');
        array_key_rename($profile, 'company_name', 'company');
        array_key_rename($profile, 'phone_mob', 'mobile');

        $profile = arr()->only($profile, ['user_email', 'name', 'company', 'unp', 'phone', 'mobile', 'position', 'role']);

        // $profile = ['user_email' => 'test123123123@test.test', 'name' => 'test', 'company' => 'test', 'unp' => 123321123, 'phone' => 123321123, 'mobile' => '', 'position' => 'test', 'role' => 'Клиент'];


        $xml = $this->xml->type('user')->fromArray($profile);

        $status_code = (new RequestToUT())($xml);

        if ($status_code == 200) {
            $event->profile->where('id', $event->profile->id)->update(['status' => 1]);
            // $event->profile->update(['status' => 1]);
        }
    }
}
