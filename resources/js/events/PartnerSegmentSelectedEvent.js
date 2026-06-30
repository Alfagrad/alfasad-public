export default class PartnerSegmentSelectedEvent extends CustomEvent {
    static name = 'partner-segment-selected'
    constructor(segment, name) {
        super(PartnerSegmentSelectedEvent.name, { detail: { key: segment, name: name } })
    }
}