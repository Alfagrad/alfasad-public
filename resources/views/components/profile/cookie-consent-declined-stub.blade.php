@props(['path' => ''])

<div class="center cookie-consent-declined-stub h-auto w-full border border-solid border-stone-light p-lg-square"
     data-cookie_consent_path='{{ $path }}'>
    <div class="ic w-8/12 flex-y-2 md:w-1/2">
        <div>Для функционирования данного модуля требуется Ваше согласие на обработку целевых cookie-файлов</div>
        <x-profile.cookie-consent class='flex-y-2' />
    </div>
</div>
