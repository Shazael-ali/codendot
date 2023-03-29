/**
 * Chat.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, March 27, 2023, 01:10 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Chat.vue"
import bootstrap from "../bootstrap/Chat"

const app = createApp("chat", AppComponent)
bootstrap(app)
app.mount()
