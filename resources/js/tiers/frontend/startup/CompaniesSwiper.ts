/**
 * CompaniesSwiper.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, 22 July 2025 at 12:01 EEST
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CompaniesSwiper.vue"
import bootstrap from "../bootstrap/CompaniesSwiper"

const app = createApp("companiesswiper", AppComponent)
bootstrap(app)
app.mount()
