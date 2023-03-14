import { Field } from "@/lib/form/field"
import { Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"

export class ItemsRowTwo extends Model {

    get title(): Field {
        return this.field('title', 'Title', this.initData?.title ?? "")
    }

    get text(): Field {
        return this.field('text', 'Text', this.initData?.text ?? "")
    }

    get image(): Field {
        return this.field('image', 'Image', this.initData?.image ?? null)
    }

    get direction(): Field {
        return this.field('direction', 'Image Location', this.initData?.direction ?? 'right')
    }

    get rules(): any[] {
        return [
            [[this.title], RequiredRule]
        ]
    }
}