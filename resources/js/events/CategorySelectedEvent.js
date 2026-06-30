import Location from "./../plugins/Location"

export default class CategorySelectedEvent extends CustomEvent {
    static name = 'category-selected'
    constructor(category) {
        let [, segment] = Location.segments()
        segment = segment === undefined ? '' : segment
        super(CategorySelectedEvent.name, { detail: { key: category ?? segment } })
    }
}