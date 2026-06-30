<?php

namespace App\Livewire\Traits;

trait TextMessages
{

    /*
    |--------------------------------------------------------------------------
    | Dont forget add x-text_messages component
    |--------------------------------------------------------------------------
    */

    public array $textErrors = [];
    public array $textSuccess = [];

    public function addTextErrors(array|string $messages): void
    {
        $this->addTextMessages('textErrors', $messages);
    }

    public function addTextSuccess(array|string $messages): void
    {
        $this->addTextMessages('textSuccess', $messages);
    }

    public function addTextIf(bool $result, array|string $success, array|string $errors): bool
    {
        if ($result) {
            $this->addTextSuccess($success);
        } else {
            $this->addTextErrors($errors);
        }
        return $result;
    }

    private function addTextMessages(string $key, array|string $messages): void
    {
        $this->$key = array_merge($this->$key, (array)$messages);
        $this->dispatch('text-messages-updated');
    }

    public function resetMessages(): void
    {
        $this->reset(['error', 'success']);
    }
}
