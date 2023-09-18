/**
 * Sidemenu.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, September 14, 2023 at 02:09 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Sidemenu.vue"
import bootstrap from "../bootstrap/Sidemenu"

const app = createApp("sidemenu", AppComponent)
bootstrap(app)
app.mount()
