import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"
import { StringRule } from "@/lib/form/rules/string"
import { translate } from "@/lib/init"
import { ContentLocal } from "./content-local"
import {CategoryContent} from './category-content'
import { Category } from "./category"


export class Content extends Model {

    get id(): Field {
        return this.field("id", translate("ID"), this.initData?.id ?? "")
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

    get tags(): Field {
        return this.field("tags", translate("Tags"), this.initData?.tags ?? '')
    }

    get template(): Field {
        return this.field("template", translate("Template"), this.initData?.template ?? '')
    }

    get en(): ContentLocal {
        return this.hasOne("en", (initData: DataList) => new ContentLocal({ ...initData, language: 'en' }));
    }

    get ar(): ContentLocal {
        return this.hasOne("ar", (initData: DataList) => new ContentLocal({ ...initData, language: 'ar' }));
    }
    get categories(): Field {
        return this.field("categories", translate("Categories"), this.initData?.categories ?? [])
    }


    get rules(): any[] {
        return [
            // [[this.template], StringRule],
            // [[this.template], RequiredRule],
        ]
    }
}