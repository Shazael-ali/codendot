import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"
import { StringRule } from "@/lib/form/rules/string"
import { translate } from "@/lib/init"

export class ContentLocal extends Model {
    get id(): Field {
        return this.field("id", translate("ID"), this.initData?.id ?? "")
    }
    get contentId(): Field {
        return this.field("content_id", translate("Content Id"), this.initData?.content_id ?? null)
    }

    get language(): Field {
        return this.field("language", translate("Language"), this.initData?.language ?? 'en')
    }

    get title(): Field {
        return this.field("title", translate("Title"), this.initData?.title ?? '')
    }
    get excerpt(): Field {
        return this.field("excerpt", translate("Excerpt"), this.initData?.excerpt ?? '')
    }
    get text(): Field {
        return this.field("text", translate("Text"), this.initData?.text ?? '')
    }
    get attrs(): Field {
        return this.field("attrs", translate("Attrs"), this.initData?.attrs ?? [])
    }

    get rules(): any[] {
        return [
            [[this.title], StringRule],
            [[this.excerpt], StringRule],
            [[this.text], StringRule],
            [[this.title], RequiredRule],
        ]
    }
}