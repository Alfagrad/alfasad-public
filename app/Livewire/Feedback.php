<?php

namespace App\Livewire;

use App\Enums\Feedbacks;
use App\Livewire\Forms\FeedbackForm;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class Feedback extends Component
{

    use WithFileUploads;

    public FeedbackForm $form;

    public Feedbacks $feedback;

    public bool $show = false;

    public string $subtitle = '';

    public function mount(): void
    {
        $this->feedback = Feedbacks::default();
    }

    #[On('feedback-show')]
    public function show(string $type, ?string $itemUuid = null, string $subtitle = ''): void
    {
        $this->feedback = $this->feedback::from($type);
        $this->subtitle = $subtitle;
        $this->form->type = $this->feedback;
        $this->form->item_uuid = $itemUuid;
        $this->show = true;
    }

    public function store(): void
    {
        if ($this->form->store()) {
            $this->show = false;
            $this->form->reset();
            $this->dispatch('messages-success', 'Отзыв успешно отправлен.');
            return;
        }
        $this->dispatch('messages-error', 'Произошла ошибка. Пожалуйста попробуйте позже или свяжитесь с менеджером');
    }

    public function render()
    {
        return view('livewire.feedback');
    }
}
