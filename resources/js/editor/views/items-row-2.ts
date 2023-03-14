import { View } from "@/editor/core/view"

export default class extends View {
    render(): string {
        const { title, image, text, direction } = this.block.data

        return `
        <h1>${title}</h1>
        `
    }
}
