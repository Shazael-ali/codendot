import { Field } from "@/lib/form/field"
import { Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"

export class ListRepeaterModel extends Model {

    get title(): Field {
        return this.field('title', 'Title', this.initData?.title ?? "")
    }

    get text(): Field {
        return this.field('text', 'Text', this.initData?.text ?? "")
    }

    get icon(): Field {
        return this.field('icon', 'Icon', this.initData?.icon ?? null)
    }

    get direction(): Field {
        return this.field('direction', 'Text Location', this.initData?.direction ?? 'right')
    }

    get widthOptions(): Field {
        return this.field('widthOptions', `Icon Column width ( text width= 12 - x )`, this.initData?.widthOptions ?? 6)
    }

    get rules(): any[] {
        return [
            [[this.title], RequiredRule]
        ]
    }
}