/**
 * testimonialsSwiper.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, January 31, 2023, 11:08 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/testimonialsSwiper.vue"
import bootstrap from "../bootstrap/testimonialsSwiper"

const app = createApp("testimonialsswiper", AppComponent)
bootstrap(app)
app.mount()
