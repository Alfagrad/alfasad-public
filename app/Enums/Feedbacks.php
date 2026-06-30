<?php

namespace App\Enums;

enum Feedbacks: string
{
    case Feedback = 'Feedback';
    case Director = 'Director';
    case Dumping = 'Dumping';
    case WantCheaper = 'WantCheaper';

    public static function default(): self
    {
        return self::Feedback;
    }

    public function email(): string
    {
        return match ($this) {
            Feedbacks::Dumping,
            Feedbacks::Feedback,
            Feedbacks::WantCheaper => profile()->partner->manager ?? setting('email_to_other'),
            Feedbacks::Director => setting('email_to_head'),
        };
    }

    public function subject(): string
    {
        return match ($this) {
            Feedbacks::Director => 'Жалоба директору',
            Feedbacks::Dumping => 'Жалоба на демпинг',
            Feedbacks::Feedback => 'Обратная связь',
            Feedbacks::WantCheaper => 'Хочу дешевле',
        };
    }

    public function title(): string
    {
        return match ($this) {
            Feedbacks::Director => 'Пожаловаться директору',
            Feedbacks::Dumping => 'Пожаловаться на демпинг',
            Feedbacks::Feedback => 'Написать менеджеру',
            Feedbacks::WantCheaper => Feedbacks::WantCheaper->subject(),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            Feedbacks::Director => 'wr_director_ico',
            Feedbacks::Dumping => 'wr_demping_ico',
            Feedbacks::Feedback => 'wr_letter_ico',
        };
    }

    public function css(): string
    {
        return match ($this) {
            Feedbacks::Director => 'header_write-to-director',
            Feedbacks::Dumping => 'header_write-demping',
            Feedbacks::Feedback => 'header_write-to-us',
        };
    }

    public static function headerButtons(): array
    {
        if (profile()->type->guest()) {
            return self::openHeaderButtons();
        }
        return array_slice(self::cases(), 0, 3);
    }

    public static function openHeaderButtons(): array
    {
        return array_slice(self::cases(), 0, 0);
    }
}
