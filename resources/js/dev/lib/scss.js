require("dotenv").config()
const fs = require("fs")
const sass = require("sass")
const sassGlobbing = require("sass-globber")
// var Fiber = require("fibers")
const chokidar = require("chokidar")
const chalk = require("chalk")
const {
	resolve
} = require("path")

const tiers = process.env.TIERS.split(",")

function prepare(tier) {
	sassGlobbing.compiled({
			sassRoot: resolve(__dirname, `../../../css/${tier}`),
			source: "glob.scss",
			output: "main.scss",
			hint: false,
			watch: true,
		},
		() => {
			compileTier(tier)
		},
	)
}

function compileTier(tier) {
	console.log(`compiling ${chalk.bold.green(tier)}...`)
	const outFile = resolve(__dirname, `../../../../public/css/${tier}/main.css`)
	sass.render({
			file: resolve(__dirname, `../../../css/${tier}/main.scss`),
			outFile,
			outputStyle: "compressed",
			sourceMap: true,
			// fiber: Fiber,
		},
		function (err, result) {
			if (err) {
				console.log(chalk.bgRed.white(err))
			} else {
				fs.writeFile(outFile, result.css, function (error) {
					if (!error) {
						console.log(`Success Write to ${chalk.italic.yellow(outFile)}`)
					} else {
						console.log(chalk.bgRed.white(error))
					}
				})
				if (result.map) {
					fs.writeFile(`${outFile}.map`, result.map, function (error) {
						if (!error) {
							console.log(
								`Success Write Map to ${chalk.italic.yellowBright(
									outFile,
								)}.map`,
							)
						} else {
							console.log(chalk.bgRed.white(error))
						}
					})
				}
			}
		},
	)
}

function watch() {
	const watcher = chokidar.watch(
		resolve(__dirname, `../../../css/**/*.scss`), {
			persistent: true,
		},
	)
	watcher
		.on("add", (path) => {
			console.log(`File ${chalk.bold.greenBright(path)} has been loaded`)
		})
		.on("change", (path) => {
			console.log(`File ${chalk.bold.blueBright(path)} has been changed`)
			compile()
		})
		.on("unlink", (path) => {
			console.log(`File ${chalk.bold.redBright(path)} has been removed`)
			compile()
		})
		.on("addDir", (path) => {
			console.log(`Directory ${chalk.bold.green(path)} has been loaded`)
		})
		.on("unlinkDir", (path) => {
			console.log(`Directory ${chalk.bold.red(path)} has been removed`)
		})
		.on("error", (error) => {
			console.log(`Watcher error: ${chalk.bold.red(error)}`)
		})
		.on("ready", () => {
			console.log(chalk.bold.yellow("Initial scan complete. Ready for changes"))
		})
}

function compile() {
	tiers.forEach((tier) => {
		compileTier(tier)
	})
}

function start() {
	tiers.forEach((tier) => {
		prepare(tier)
	})
	watch()
}

start()