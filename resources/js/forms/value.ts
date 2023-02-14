import { Model, DataList } from "@/lib/form/model"
import { system } from "@/lib/init"
import { createPrivateField } from "@/lib/private"

const [fields, setFields] = createPrivateField<Value, any>({})

export class Value extends Model {
	static generate(
		name: string,
		initData: DataList = {},
		section: string = "setting"
	) {
		const names = name.split(".")
		const groupName = names[0] + names[1]
		const theField =
			system()?.[section][groupName]?.fields.find(field => field.name == name) ?? {}
		const model = new Value(initData, (self: Value) => {
			setFields(self, theField)
		})
		return model
	}

	get value() {
		return fields(this)
	}

	public beforeCreate() {
		const theField = fields(this)
		this.createField(
			theField.name,
			theField.label,
			theField.type,
			this.initData?.[theField.name] ?? theField.defaultValue ?? "",
		)
		const field = this[theField.name]
		this.setField(field)

	}

	get rules(): any[] {
		return []
	}
}
