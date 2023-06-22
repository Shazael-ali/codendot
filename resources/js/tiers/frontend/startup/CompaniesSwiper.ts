/**
 * CompaniesSwiper.vue Startup File
 *
 * @project Codendot
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, June 22, 2023 at 10:16 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CompaniesSwiper.vue"
import bootstrap from "../bootstrap/CompaniesSwiper"

const app = createApp("companiesswiper", AppComponent)
bootstrap(app)
app.mount()
