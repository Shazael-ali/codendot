const penthouse = require("penthouse")
const puppeteer = require("puppeteer")
const fs = require("fs")

const browserPromise = puppeteer.launch({
    ignoreHTTPSErrors: true,
    args: ["--disable-setuid-sandbox", "--no-sandbox"],
    // not required to specify here, but saves Penthouse some work if you will
    // re-use the same viewport for most penthouse calls.
    defaultViewport: {
        width: 1300,
        height: 900,
    },
})
penthouse({
    url: "https://beta.codendot.com/",
    css: "public/css/frontend/main.css",
    puppeteer: {
        getBrowser: () => browserPromise,
    },
}).then((criticalCss) => {
    // use it
    let css = criticalCss.replace('../../images', './images');
    console.log("got critical css with nr chars:", css.length)
    console.log(css);
    // fs.writeFileSync("../../web/css/main-critical.css", criticalCss)
})