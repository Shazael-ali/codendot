import { Field } from "@/lib/form/field"
import { Model } from "@/lib/form/model"
import { RequiredRule } from "@/lib/form/rules/required"

export class CareersForm extends Model {

    get firstName(): Field {
        return this.field("firstName", "First Name", this.initData?.firstName ?? '')
    }

    get lastName(): Field {
        return this.field("lastName", 'Last Name', this.initData?.lastName ?? '')
    }

    get phoneNumber(): Field {
        return this.field("phoneNumber", 'Phone number', this.initData?.phoneNumber ?? '')
    }

    get email(): Field {
        return this.field("email", 'Email', this.initData?.email ?? '')
    }

    get coverMessage(): Field {
        return this.field("coverMessage", 'Cover Message', this.initData?.coverMessage ?? '')
    }
    get linkedin(): Field {
        return this.field("linkedin", 'Your Linkedin Profile', this.initData?.linkedin ?? '')
    }

    get cv(): Field {
        return this.field("cv", 'cv', this.initData?.cv ?? '')
    }

    get rules(): any[] {
        return [
            [[this.firstName,this.lastName,this.phoneNumber,this.coverMessage,this.linkedin,this.cv,this.email], RequiredRule],
        ]
    }
}
