/**
 * MarqueeSection.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, May 23, 2023 at 02:52 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/MarqueeSection.vue"
import bootstrap from "../bootstrap/MarqueeSection"

const app = createApp("marqueesection", AppComponent)
bootstrap(app)
app.mount()
