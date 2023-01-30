import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"
import { StringRule } from "@/lib/form/rules/string"
import { translate } from "@/lib/init"
import { User } from "./user"

export class Admin extends Model {
	get id(): Field {
		return this.field("id", translate("ID"), this.initData?.id ?? "")
	}

	get name(): Field {
		return this.field("name", translate("Name"), this.initData?.name ?? "")
	}

    get user(): User {
		return this.hasOne("user", (initData: DataList) => new User(initData))
	}

	get rules(): any[] {
		return [
			[[this.name], StringRule],
			[[this.name], RequiredRule],
		]
	}

}
