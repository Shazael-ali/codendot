declare module "*.vue" {
	import type { DefineComponent } from "vue"
	const component: DefineComponent<{}, {}, any>
	export default component
}

declare module "@vue/runtime-core" {
	interface ComponentCustomProperties {
		$info: { [name: string]: any }
		$user: any
		$token: any
		$translate: (message: string, ...params: any) => string
		$can: (permission: any) => boolean
		$env: () => string
		$id: () => string
		$isAuth: () => boolean
		$isGuest: () => boolean
		$language: () => string
		$name: () => string
		$tier: () => string
		$url: () => string
		$isEn: () => boolean
		$isAr: () => boolean
	}
}

export {}
