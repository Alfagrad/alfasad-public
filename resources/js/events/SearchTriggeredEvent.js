export default class SearchTriggeredEvent extends CustomEvent {
    static name = 'search-triggered'
    constructor(url) {
        super(SearchTriggeredEvent.name, { detail: { url: url ?? window.location } })
    }
}