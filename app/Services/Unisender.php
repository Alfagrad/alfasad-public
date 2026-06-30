<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\ProfileSubscribe;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;

class Unisender
{

    private Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function subscribe(Profile $profile): bool
    {
        $email_list_ids = $this->getListIds($profile->subscribe);

        $form_params = [
            'api_key' => config('unisender.key'),
            // 'list_ids' => implode(',', $email_list_ids),
            'overwrite' => config('unisender.overwrite'),
            'double_optin' => config('unisender.double_optin'),
            'fields' => array(
                'email' => $profile->email,
                'Name' => $profile->name,
                'email_status' => 'active'
            )
        ];

        if (count($email_list_ids) > 0) {
            $form_params['list_ids'] = implode(',', $email_list_ids);
        }

        $response = $this->request($form_params, 'subscribe');

        logger($form_params);

        return $response->getStatusCode() == 200;
    }

    // public function unsubscribe(Profile $profile): bool
    // {
    //     $form_params = $this->getFormParams2($profile, '');

    //     $response = $this->request($form_params, 'unsubscribe');

    //     logger($form_params);

    //     return $response->getStatusCode() == 200;
    // }

    public function exclude(Profile $profile): bool
    {
        $email_list_ids = $profile->subscribe ? $this->getListIds($profile->subscribe) : [];
        $email_list_ids = array_diff(array_values(config('unisender.lists')), $email_list_ids);

        $form_params = [
            'api_key' => config('unisender.key'),
            'contact' => $profile->email,
            'contact_type' => 'email'
        ];

        if (count($email_list_ids) > 0) {
            $form_params['list_ids'] = implode(',', $email_list_ids);
        }

        $response = $this->request($form_params, 'exclude');

        logger($form_params);

        return $response->getStatusCode() == 200;
    }

    private function getListIds(ProfileSubscribe $subscribes): array
    {
        $email_list_ids = [];
        if ($subscribes->news == 1) {
            $email_list_ids[] = config('unisender.lists.news');
        }
        if ($subscribes->new_items == 1) {
            $email_list_ids[] = config('unisender.lists.new_items');
        }
        if ($subscribes->xls_weekly == 1) {
            $email_list_ids[] = config('unisender.lists.xls_weekly');
        }
        return $email_list_ids;
    }

    private function request(array $form_params, string $url): Response
    {
        return $this->client->post(config('unisender.url') . $url, [
            'headers' => config('unisender.headers'),
            'form_params' => $form_params,
        ]);
    }
}
