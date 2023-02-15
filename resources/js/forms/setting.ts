import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { createPrivateField } from "@/lib/private"
import { system } from "@/lib/init"
import { ucFirst } from "@/lib/helper/string"

const [fields, setFields] = createPrivateField<Setting, any>({})

export class Setting extends Model {

	get name(): Field {
		return this.field("name", "Name", this.initData?.name ?? '')
	}

	get value(): Field {
		return this.field("value", ucFirst(this.initData.name.split('.')[2]), this.initData?.value ?? '')
	}

	get rules(): any[] {
		return []
	}
}
