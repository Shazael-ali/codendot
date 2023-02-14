import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { createPrivateField } from "@/lib/private"
import { system } from "@/lib/init"
import { Value } from "./value"

const [fields, setFields] = createPrivateField<Setting, any>({})

export class Setting extends Model {

	public type: string

	get id(): Field {
		return this.field("id", "ID", this.initData?.id ?? null)
	}

	get name(): Field {
		return this.field("name", "Name", this.initData?.name ?? '')
	}

	get value(): Value {
		return this.hasOne("value", (initData: DataList) => {
			return Value.generate(
				this.initData?.name ?? "",
				this.initData.value,
			)
		})
	}

	get rules(): any[] {
		return []
	}
}
