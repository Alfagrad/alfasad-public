@if (cookieConsentManager()->show())
    <div id="cookie_consent_modal"
         class="fixed bottom-4 right-4 w-8/12 transition-[opacity,bottom] duration-1000">
        <div class="m-auto w-fit border-l-8 border-main bg-stone-lightest shadow-lg p-lg">
            <x-profile.cookie-consent class="ic flex-y-2" />
        </div>
    </div>
@endif
