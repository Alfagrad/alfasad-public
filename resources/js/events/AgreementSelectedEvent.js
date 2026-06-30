export default class AgreementSelectedEvent extends CustomEvent {
    static name = 'agreement-selected'
    constructor(agreement) {
        super(AgreementSelectedEvent.name, { detail: { key: agreement } })
    }
}