import { Field } from "@/lib/form/field"
import { Model } from "@/lib/form/model"
import { SlugRule } from "@/lib/form/rules/slug"

export class Seo extends Model {

    get id(): Field {
        return this.field("id", "Id", this.initData?.id ?? '')
    }

    get target(): Field {
        return this.field("target", 'Target', this.initData?.target ?? '')
    }

    get slug(): Field {
        return this.field("slug", 'Slug', this.initData?.slug ?? null)
    }

    get title(): Field {
        return this.field("title", 'Tiltle', this.initData?.title ?? '')
    }

    get description(): Field {
        return this.field("description", 'Description', this.initData?.description ?? '')
    }

    get keywords(): Field {
        return this.field("keywords", 'Keywords', this.initData?.keywords ?? '')
    }

    get rules(): any[] {
        return [
            [[this.slug], SlugRule],
        ]
    }
}
