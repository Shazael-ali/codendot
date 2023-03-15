import { View } from "@/editor/core/view"

export default class extends View {
    render(): string {
        const { title, image, text, direction } = this.block.data
        if (direction == 'right') {
            return `<div class="row">
	<div class="col-12 col-md-6 text">
		<div class="title">
			<h2>${title}</h2>
		</div>
		<div class="cont">
			<p>${text}</p>
		</div>
	</div>
	<div class="col-12 col-md-6 image">
		<div class="img">
			<img src="${image.url}" alt="">
		</div>
	</div>
</div>
        `
        } else {
            return `<div class="row">
	<div class="col-12 col-md-6 image">
		<div class="img">
			<img src="${image.url}" alt="">
		</div>
	</div>

	<div class="col-12 col-md-6 text">
		<div class="title">
			<h2>${title}</h2>
		</div>
		<div class="cont">
			<p>${text}</p>
		</div>
	</div>
</div>
`
        }

    }
}
