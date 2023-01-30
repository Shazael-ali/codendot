/**
 * Customers.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, January 10, 2023, 08:33 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Customers.vue"
import bootstrap from "../bootstrap/Customers"

const app = createApp("customers", AppComponent)
bootstrap(app)
app.mount()
