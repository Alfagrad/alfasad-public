export default class ItemsSortedEvent extends CustomEvent {
    static name = 'items-sorted'
    constructor(sort) {
        super(ItemsSortedEvent.name, { detail: { sort: sort } })
    }
}