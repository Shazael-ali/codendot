/**
 * Blogs.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, September 19, 2023 at 09:56 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Blogs.vue"
import bootstrap from "../bootstrap/Blogs"

const app = createApp("blogs", AppComponent)
bootstrap(app)
app.mount()
