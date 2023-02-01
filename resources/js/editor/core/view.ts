import { createIds } from "@/lib/helper/string"

export abstract class View {
	#id: string

	constructor(protected block: any) {
		this.#id = createIds("block")
	}

	get id(): string {
		return `${this.#id}-${this.block.id}`
	}
	abstract render(): string

	get classes(): string[] {
		return []
	}
}
