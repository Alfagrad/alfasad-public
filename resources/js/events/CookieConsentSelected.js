export default class CookieConsentSelected extends CustomEvent {
    static name = 'cookie-consent-accepted'
    constructor() {
        super(CookieConsentSelected.name, { detail: {} })
    }
}