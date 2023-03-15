import { View } from "@/editor/core/view"
import { nl2br } from "@/lib/helper/string"

export default class extends View {
	render(): string {
		const { title, image, text, direction } = this.block.data
		if (direction == 'right') {
			return `<div class="row right">
	<div class="col-12 col-md-7 text">
		<div class="title">
			<h2>${title}</h2>
		</div>
		<div class="cont">
			<p>${nl2br(text)}</p>
		</div>
	</div>
	<div class="col-12 col-md-5 image">
		<div class="img">
			<img src="${image.url}" alt="">
		</div>
	</div>
</div>
        `
		} else {
			return `<div class="row left">
	<div class="col-12 col-md-5 image">
		<div class="img">
			<img src="${image.url}" alt="">
		</div>
	</div>

	<div class="col-12 col-md-7 text">
		<div class="title">
			<h2>${title}</h2>
		</div>
		<div class="cont">
			<p>${nl2br(text)}</p>
		</div>
	</div>
</div>
`
		}

	}
}
