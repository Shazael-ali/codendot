/**
 * CareersForm.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 22 July 2025 at 12:01 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CareersForm.vue"
import bootstrap from "../bootstrap/CareersForm"

const app = createApp("careersform", AppComponent)
bootstrap(app)
app.mount()
