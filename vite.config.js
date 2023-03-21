import {
	defineConfig,
	loadEnv
} from "vite"
import vue from "@vitejs/plugin-vue"
const {
	resolve
} = require("path")

const {
	autoVuePlugin
} = require("./resources/js/dev/vite/auto-vue-plugin")

export default defineConfig(async ({
	command,
	mode,
	ssrBuild
}) => {
	const isDev = mode === "development"
	const isProd = mode === "production"
	const isPrev = mode === "preview"
	const env = loadEnv(mode, process.cwd(), "")
	const tiers = env.TIERS.split(",")

	const regex = /resources\/js\/tiers\/(.*)\/startup\/(.*)\.(.*)/gm

	return {
		mode,
		root: process.cwd(),
		base: `./`,
		publicDir: false,
		cacheDir: `${resolve(__dirname, "./runtime/.vite")}`,
		appType: "custom",
		envPrefix: "CND_",
		clearScreen: isProd,
		resolve: {
			alias: {
				"@modules": `${resolve(__dirname, "./node_modules")}`,
				"@apps": `${resolve(__dirname, "./resources/js/tiers")}`,
				"@scss": `${resolve(__dirname, "./resources/css")}`,
				"@": `${resolve(__dirname, "./resources/js")}`,
			},
		},
		build: {
			chunkSizeWarningLimit: 1600,
			cssCodeSplit: false,
			rollupOptions: {
				output: {
					entryFileNames: (chunkInfo) => {
						const names = chunkInfo.name.split("_")
						if (names.length > 1) {
							const tier = names[0]
							if (tiers.includes(tier)) {
								names.splice(0, 1)
								const name = names.join("_")
								return `${tier}/${name}.js`
							}
						}
						return "[name].js"
					},
					assetFileNames: (assetInfo) => {
						return assetInfo.name.replace(
							regex,
							(phrase, tier, fileName, ext) => {
								if (assetInfo.name.includes(`/${env.DEFAULT_TIER}/`)) {
									return `[ext]/${fileName.toLowerCase()}.${ext}`
								}
								return `[ext]/${tier}/${fileName.toLowerCase()}.${ext}`
							},
						)
					},
					chunkFileNames: "chunk/[name].js",
					manualChunks: (id) => {
						if (id.includes("node_modules")) {
							// return "vendor"
							const name = id.split('/node_modules/.pnpm/')[1].split('/')[0]
							return name
						}
					},
					compact: isProd,
				},
			},
			target: "modules",
			manifest: true,
			minify: "esbuild",
			outDir: `${resolve(__dirname, `./public/${mode}`)}`,
			assetsDir: `${resolve(__dirname, `./public/${mode}/assets`)}`,
			sourcemap: isProd ? true : "inline",
		},
		css: {
			devSourcemap: true,
		},
		plugins: [
			autoVuePlugin({
				rootPath: __dirname,
				tiers: env.TIERS.split(","),
				env,
			}),
			vue(),

		],
		define: {
			__APP_VERSION__: "1.0.0",
		},

	}
})