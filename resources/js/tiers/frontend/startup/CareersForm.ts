/**
 * CareersForm.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, October 13, 2023 at 09:34 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CareersForm.vue"
import bootstrap from "../bootstrap/CareersForm"

const app = createApp("careersform", AppComponent)
bootstrap(app)
app.mount()
