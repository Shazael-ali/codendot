/**
 * _Settings.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, February 3, 2023, 10:22 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/_Settings.vue"
import bootstrap from "../bootstrap/_Settings"

const app = createApp("_settings", AppComponent)
bootstrap(app)
app.mount()
