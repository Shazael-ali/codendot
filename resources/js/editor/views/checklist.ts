import { View } from "@/editor/core/view"

export default class extends View {
	render(): string {
		const { items, style } = this.block.data

        const tg = style === 'ordered' ? 'ol' : 'ul'

		return `
            <${tg}>
                ${items.map(({ text, checked }: any) => `<li class="${checked?'checked':''}"><span class="mdi mdi-checkbox-${checked?'marked':'blank'}-outline"></span>&nbsp;${text}</li>`).join('')}
            </${tg}>
        `
	}
}
