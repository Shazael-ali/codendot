/**
 * ServiceRepeater.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, March 14, 2023, 04:43 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ServiceRepeater.vue"
import bootstrap from "../bootstrap/ServiceRepeater"

const app = createApp("servicerepeater", AppComponent)
bootstrap(app)
app.mount()
