import transitionTime from "./transitionTime"

export default function opacityToggle(block, needDelete = false) {
    return new Promise(resolve => {
        if (!block) {
            resolve()
        }
        if (block.classList.contains('opacity-0')) {
            block.classList.remove('opacity-0')
            block.classList.add('opacity-100')
            setTimeout(() => {
                resolve(block)
            }, transitionTime(block))
        } else {
            block.classList.remove('opacity-100')
            block.classList.add('opacity-0')
            if (needDelete) {
                setTimeout(() => {
                    block.remove()
                    resolve()
                }, transitionTime(block))
            }
        }
    })
}