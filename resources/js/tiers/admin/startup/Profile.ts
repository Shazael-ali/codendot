/**
 * Profile.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, January 10, 2023, 08:33 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Profile.vue"
import bootstrap from "../bootstrap/Profile"

const app = createApp("profile", AppComponent)
bootstrap(app)
app.mount()
