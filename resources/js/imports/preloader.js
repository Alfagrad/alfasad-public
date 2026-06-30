import opacityToggle from "./opacityToggle"

export default function preloader({ position = 'absolute right-0 top-0', classes = '', margins = 'm-2' } = {}) {
    const filter = string => string.split(' ').filter(Boolean)
    const preloader = document.createElement('div')
    preloader.classList.add(
        'spinner',
        'aspect-square',
        'transition-opacity',
        'm-auto',
        'duration-300',
        'opacity-0',
        ...filter(margins),
        ...filter(position),
        ...filter(classes))

    requestAnimationFrame(() => {
        opacityToggle(preloader)
    })

    return preloader
}
