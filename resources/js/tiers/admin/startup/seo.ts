/**
 * seo.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, March 13, 2023, 08:45 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/seo.vue"
import bootstrap from "../bootstrap/seo"

const app = createApp("seo", AppComponent)
bootstrap(app)
app.mount()
