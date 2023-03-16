/**
 * UseBlocks.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, March 16, 2023, 10:07 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/UseBlocks.vue"
import bootstrap from "../bootstrap/UseBlocks"

const app = createApp("useblocks", AppComponent)
bootstrap(app)
app.mount()
