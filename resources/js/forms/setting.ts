import { Field } from "@/lib/form/field"
import { DataList, Model } from "@/lib/form/model"
import { Value } from "./value"

export class Setting extends Model {
	get id(): Field {
		return this.field("id", "ID", this.initData?.id ?? null)
	}

	get name(): Field {
		return this.field("name", "Name", this.initData?.name ?? '')
	}

	get value1(): Value {
		return this.hasOne("value1", (initData: DataList) => {
			return Value.generate(
				this.initData?.name ?? "",
				"1",
				this.initData.value,
			)
		})
	}

	get value2(): Value {
		return this.hasOne("value2", (initData: DataList) => {
			return Value.generate(
				this.initData?.name ?? "",
				"2",
				this.initData.value,
			)
		})
	}

	get value3(): Value {
		return this.hasOne("value3", (initData: DataList) => {
			return Value.generate(
				this.initData?.name ?? "",
				"3",
				this.initData.value,
			)
		})
	}

	get rules(): any[] {
		return []
	}

	controlData(list: { [name: string]: any }): { [name: string]: any } {
		list.value = { ...list.value1, ...list.value2, ...list.value3 }
		delete list.value1
		delete list.value2
		delete list.value3
		return list
	}
}
