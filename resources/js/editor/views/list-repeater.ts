import { View } from "@/editor/core/view"
import { nl2br } from "@/lib/helper/string"

export default class extends View {
	render(): string {
		const { title, icon, text, direction, widthOptions } = this.block.data
		const textWidth = widthOptions;
		const imageWidth = 12 - widthOptions;


		if (direction == 'right') {
			return `<div class="row right">
	<div class="col-12 col-md-${textWidth} li"  data-aos="fade-right">
		<div class="icon">
			<img src="${icon.url}" alt="">
		</div>
		<div class="title">
			<h2>${nl2br(title)}</h2>
		</div>
		
	</div>
	<div class="col-12 col-md-${imageWidth} text"  data-aos="fade">
	
		<div class="cont">
			<p>${nl2br(text)}</p>
		</div>
	</div>
</div>
        `
		} else {
			return `<div class="row left">
	<div class="col-12 col-md-${imageWidth} text"  data-aos="fade-left" data-aos="fade">
			<div class="cont">
			<p>${nl2br(text)}</p>
		</div>
	</div>

	<div class="col-12 col-md-${textWidth} li"  data-aos="fade-left">
	<div class="icon">
			<img src="${icon.url}" alt="">
		</div>
		<div class="title">
			<h2>${nl2br(title)}</h2>
		</div>
	</div>
</div>
`
		}

	}
}
