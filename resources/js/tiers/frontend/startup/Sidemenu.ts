/**
 * Sidemenu.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, January 16, 2023, 04:47 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Sidemenu.vue"
import bootstrap from "../bootstrap/Sidemenu"

const app = createApp("sidemenu", AppComponent)
bootstrap(app)
app.mount()
