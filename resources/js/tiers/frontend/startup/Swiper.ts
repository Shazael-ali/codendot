/**
 * Swiper.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, May 23, 2023 at 02:52 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Swiper.vue"
import bootstrap from "../bootstrap/Swiper"

const app = createApp("swiper", AppComponent)
bootstrap(app)
app.mount()
