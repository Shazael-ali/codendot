import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"
import { StringRule } from "@/lib/form/rules/string"
import { translate } from "@/lib/init"
import { CategoryLocal } from "./category-local"

export class Category extends Model {
    get id(): Field {
        return this.field("id", translate("ID"), this.initData?.id ?? "")
    }

    get parent_id(): Field {
        return this.field("parent_id", translate("Parent Id"), this.initData?.parent_id ?? null)
    }

    get position(): Field {
        return this.field("position", translate("Position"), this.initData?.position ?? 0)
    }

    get status(): Field {
        return this.field("status", translate("Status"), this.initData?.status ?? 'enabled')
    }

    get attrs(): Field {
        return this.field("attrs", translate("Attrs"), this.initData?.attrs ?? [])
    }

    get template(): Field {
        return this.field("template", translate("Template"), this.initData?.template ?? '')
    }

    get path(): Field {
        return this.field("path", translate("Path"), this.initData?.path ?? '')
    }

    get en(): CategoryLocal {
        return this.hasOne("en", (initData: DataList) => new CategoryLocal({ ...initData, language: 'en' }));
    }

    get ar(): CategoryLocal {
        return this.hasOne("ar", (initData: DataList) => new CategoryLocal({ ...initData, language: 'ar' }));
    }

    get rules(): any[] {
        return [
            // [[this.template], StringRule],
            // [[this.template], RequiredRule],
        ]
    }
}
