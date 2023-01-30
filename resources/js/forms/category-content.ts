import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"
import { StringRule } from "@/lib/form/rules/string"
import { translate } from "@/lib/init"
import { ContentLocal } from "./content-local"
import { Category } from "./category"


export class CategoryContent extends Model {

    get id(): Field {
        return this.field("id", translate("ID"), this.initData?.id ?? "")
    }
    get categoryId(): Field {
        return this.field("category_id", translate("Category Id"), this.initData?.category_id)
    }
    get contentId(): Field {
        return this.field("content_id", translate("Content Id"), this.initData?.content_id)
    }

    get rules(): any[] {
        return [
            // [[this.template], StringRule],
            [[this.categoryId], RequiredRule],
        ]
    }
}