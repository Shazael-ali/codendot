/**
 * Settings.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, February 9, 2023, 10:10 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Settings.vue"
import bootstrap from "../bootstrap/Settings"

const app = createApp("settings", AppComponent)
bootstrap(app)
app.mount()
