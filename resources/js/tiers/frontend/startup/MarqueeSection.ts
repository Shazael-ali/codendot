/**
 * MarqueeSection.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, January 25, 2023, 11:33 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/MarqueeSection.vue"
import bootstrap from "../bootstrap/MarqueeSection"

const app = createApp("marqueesection", AppComponent)
bootstrap(app)
app.mount()
