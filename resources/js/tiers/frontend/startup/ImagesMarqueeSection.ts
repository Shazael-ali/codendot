/**
 * ImagesMarqueeSection.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, March 20, 2023, 02:40 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ImagesMarqueeSection.vue"
import bootstrap from "../bootstrap/ImagesMarqueeSection"

const app = createApp("imagesmarqueesection", AppComponent)
bootstrap(app)
app.mount()
