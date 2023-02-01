/**
 * ImagesSwiper.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, January 31, 2023, 08:20 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ImagesSwiper.vue"
import bootstrap from "../bootstrap/ImagesSwiper"

const app = createApp("imagesswiper", AppComponent)
bootstrap(app)
app.mount()
