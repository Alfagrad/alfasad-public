<?php

namespace App\Models\Adaptors;

class ProfileAdaptor extends Adaptor
{

    private array $profile;

    public function __construct(array $data)
    {
        parent::__construct($data);
    }

    protected function modify(array $profile): array
    {
        $profile = array_map(fn(array|string $val): string => is_array($val) ? implode('', $val) : $val, $profile);

        $this->profile = $profile;

        $profile['email'] = !empty($email = $this->get('email')) ? $email : $profile['user'];
        $profile['partner_uuid'] = $this->get('partner', null);
        $profile['company_name'] = $this->get('company');
        $profile['phone_mob'] = $this->get('mobile');
        $profile['unp'] = ($unp = $this->get('unp')) != '' ? $unp : null;
        $profile['is_blocked'] = 0;
        $profile['deleted'] = 0;
        $profile['is_checked'] = 1;

        return $profile;
    }

    private function get(string $key, ?string $default = ''): ?string
    {
        return data_get($this->profile, $key, $default);
    }
}
