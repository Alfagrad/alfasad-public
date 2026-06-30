<?php

namespace App\Livewire\Forms;

use App\Enums\Feedbacks;
use App\Models\Feedback;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Livewire\Attributes\Validate;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;
use Livewire\WithFileUploads;

class FeedbackForm extends Form
{

    use WithFileUploads;

    #[Validate('required|string')]
    public string $comment = '';

    #[Validate('nullable|image|mimes:jpg,jpeg,png|max:2000')]
    public ?TemporaryUploadedFile $attach = null;

    #[Validate(['required', new Enum(Feedbacks::class)])]
    public ?Feedbacks $type = null;

    #[Validate('boolean')]
    public bool $is_confidential = false;

    #[Validate('nullable|string|min:1|exists:items,uuid')]
    public ?string $item_uuid = null;

    public function store(): bool
    {
        $validated = $this->validate();

        if ($this->attach) {
            $validated['attach'] = profile()->id . '_' . time() . '.' . $this->attach->extension();
            $this->attach->storeAs('attach', $validated['attach']);
        }

        $feedback = array_merge($validated, [
            'profile_id' => profile()->id,
            'client_name' => profile()->name,
            'company_name' => profile()->company_name,
            'email' => profile()->email,
        ]);

        $feedback = Feedback::create($feedback);

        return $feedback->exists;
    }
}
