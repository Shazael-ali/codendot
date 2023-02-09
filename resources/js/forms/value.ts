import { Model, DataList } from "@/lib/form/model"
import { system } from "@/lib/init"
import { createPrivateField } from "@/lib/private"

const [fields, setFields] = createPrivateField<Value, any>({})

export class Value extends Model {
	static generate(
		settingName:string,
		column: string | number,
		initData: DataList = {},
        section: string = "setting"
    ) {
       
		const fieldsList =
			system()?.[section][settingName]?.value?.find(
				(row) => `${row.column}` === `${column}`,
			)?.fields ?? []
		const model = new Value(initData, (self: Value) => {
			setFields(self, fieldsList)
		})
		return model
	}

	get value() {
		return fields(this)
	}

	public beforeCreate() {
		const fieldsList = fields(this)
		fieldsList.forEach((data: any) => {
			this.createField(
				data.name,
				data.label,
				this.initData?.[data.name] ?? data.defaultValue ?? "",
			)
			const field = this[data.name]
			this.setField(field)
		})
	}

	get rules(): any[] {
		return []
	}
}
