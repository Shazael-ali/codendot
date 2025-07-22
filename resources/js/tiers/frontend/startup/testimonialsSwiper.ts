/**
 * testimonialsSwiper.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 22 July 2025 at 12:01 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/testimonialsSwiper.vue"
import bootstrap from "../bootstrap/testimonialsSwiper"

const app = createApp("testimonialsswiper", AppComponent)
bootstrap(app)
app.mount()
