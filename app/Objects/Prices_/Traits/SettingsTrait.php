<?php

namespace App\Objects\Price\Traits;

use App\Objects\Price\SettingsPrice;

trait SettingsTrait
{
    private Settings $settings;

    public function settingsConstruct(): void
    {
        $this->settings = new SettingsPrice;
    }

    public function settings(Settings $settings): self
    {
        $this->settings = $settings;
        return $this;
    }
}
