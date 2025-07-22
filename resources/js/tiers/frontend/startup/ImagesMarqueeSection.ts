/**
 * ImagesMarqueeSection.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 22 July 2025 at 12:01 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ImagesMarqueeSection.vue"
import bootstrap from "../bootstrap/ImagesMarqueeSection"

const app = createApp("imagesmarqueesection", AppComponent)
bootstrap(app)
app.mount()
