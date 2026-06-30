<?php

namespace App\Objects\Prices\Traits;

use App\Objects\Prices\Settings;

trait SettingsTrait
{
    private Settings $settings;

    public function settingsConstruct(): void
    {
        $this->settings = new Settings;
    }

    public function settings(Settings $settings): self
    {
        $this->settings = $settings;
        return $this;
    }
}
