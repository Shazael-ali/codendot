/**
 * Profile.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, September 4, 2023 at 02:40 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Profile.vue"
import bootstrap from "../bootstrap/Profile"

const app = createApp("profile", AppComponent)
bootstrap(app)
app.mount()
