import { Rule } from "../rule"

export class SlugRule extends Rule {
    get defaultMessage(): string {
        return "{attribute} is invalid slug"
    }
    validate(): Promise<boolean> {
        return new Promise((resolve) => {
            resolve(
                !this.field.value ||
                this.regExp.test(String(this.field.value).toLowerCase()),
            )
        })
    }

    get regExp(): RegExp {
        return /^[A-Za-z0-9\-]*$/
    }
}
