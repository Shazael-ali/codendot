/**
 * CompaniesSwiper.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, May 29, 2024 at 11:42 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CompaniesSwiper.vue"
import bootstrap from "../bootstrap/CompaniesSwiper"

const app = createApp("companiesswiper", AppComponent)
bootstrap(app)
app.mount()
