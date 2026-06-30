export default class Location {

    static first() {
        const segments = Location.segments()
        return segments[0]
    }

    static last() {
        const segments = Location.segments()
        return segments[segments.length - 1]
    }

    static segments() {
        return window.location.pathname.split('/').filter(segment => segment)
    }

}