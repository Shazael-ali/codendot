import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"
import { StringRule } from "@/lib/form/rules/string"
import { translate } from "@/lib/init"

export class CategoryLocal extends Model {
    get id(): Field {
        return this.field("id", translate("ID"), this.initData?.id ?? "")
    }
    get categoryId(): Field {
        return this.field("category_id", translate("Category Id"), this.initData?.category_id ?? null)
    }

    get language(): Field {
        return this.field("language", translate("Language"), this.initData?.language ?? 'en')
    }

    get name(): Field {
        return this.field("name", translate("Name"), this.initData?.name ?? '')
    }
    get attrs(): Field {
        return this.field("attrs", translate("Attrs"), this.initData?.attrs ?? [])
    }

    get rules(): any[] {
        return [
            [[this.name], StringRule],
            [[this.name], RequiredRule],
        ]
    }
}