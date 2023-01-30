import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { Rule } from "@/lib/form/rule"
import { RequiredRule } from "@/lib/form/rules/required"
import { StringRule } from "@/lib/form/rules/string"

export class Login extends Model {
	get username(): Field {
		return this.field("username", "Username", this.initData?.username ?? "")
	}

	get password(): Field {
		return this.field("password", "Password", this.initData?.password ?? "")
	}

	get rules(): any[] {
		return [
            [[this.username, this.password], StringRule],
            [[this.username, this.password], RequiredRule],
        ]
	}
}
