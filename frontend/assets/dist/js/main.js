$(document).ready(function () {
  // page loader
  $("body").removeClass("loader-init").addClass("loaded")
  $(window).bind("beforeunload", function () {
    $("body").removeClass("loaded").addClass("reload")
  })
  // on page scroll
  $(window).scroll(function () {
    var weight = $(window).scrollTop()
    if (weight > 0) {
      $("body").addClass("header-min")
    } else {
      $("body").removeClass("header-min")
    }
  })
  $(window).trigger("scroll")
  // prevent showing the ghost preview by showing empty/transparent image
  document.addEventListener(
    "dragstart",
    function (event) {
      var img = new Image()
      img.src =
        "data:image/gif;base64,R0lGODlhAQABAIAAAAUEBAAAACwAAAAAAQABAAACAkQBADs="
      event.dataTransfer.setDragImage(img, 0, 0)
    },
    false,
  )

  $(".drawer-btn").on("click", function () {
    let container = document.querySelector(".header-wrapper")
    if (document.body.classList.contains("drawer-opened")) {
      closeDrawer(container)
    } else {
      openDrawer(container)
    }
    /*let width = container.outerWidth()
    if (width === 0) {
      let w70 = Math.floor((70 * $(window).width()) / 100)
      container.animate({ width: w70 + "px" }, 300, () => {
        $(this)
          .animate({ left: w70 + "px" })
          .addClass("active")
      })
    } else {
      $(this).animate({ left: "0" }, 0, () => {
        container.animate({ width: 0 }, 300)
        $(this).removeClass("active")
      })
    }*/
  })
  $(document).mouseup(function (e) {
    if ($("body").hasClass("mobile") /* || $(window).width() <= 767*/) {
      var container = $(".header-wrapper .navbar-nav")
      var container2 = $(".btn-navbar")

      if (
        !container.is(e.target) &&
        container.has(e.target).length === 0 &&
        !container2.is(e.target) &&
        container2.has(e.target).length === 0
      ) {
        container2.animate({ left: "0" }, 0, () => {
          container.animate({ width: 0 }, 300)
        })
      }
    }
  })

  /*$(".projects .categories-filter a").on("click", function (event) {
    event.preventDefault()
    const id = parseInt($(this).data("id"))
    if (id > 0) {
      $(this)
        .parents(".projects")
        .find(".project-wrapper")
        .not("[category-" + id + "]")
        .addClass("hidden")
      $(this)
        .parents(".projects")
        .find(".project-wrapper[category-" + id + "]")
        .removeClass("hidden")
    } else {
      $(this)
        .parents(".projects")
        .find(".project-wrapper")
        .removeClass("hidden")
    }
    $(this).parents(".categories-filter").find("a.active").removeClass("active")
    $(this).addClass("active")
    $(this)
      .parents(".projects")
      .find(".project-wrapper:visible")
      .each(function (i) {
        if (i > 2) {
          $(this).addClass("padding")
        } else {
          $(this).removeClass("padding")
        }
      })
  })
  $(".projects .categories-filter li:first a").trigger("click")*/

  filesInputs()
  flashes()
})

function isMobile() {
  if (
    navigator.userAgent.match(/Android/i) ||
    navigator.userAgent.match(/webOS/i) ||
    navigator.userAgent.match(/iPhone/i) ||
    navigator.userAgent.match(/iPad/i) ||
    navigator.userAgent.match(/iPod/i) ||
    navigator.userAgent.match(/BlackBerry/i) ||
    navigator.userAgent.match(/Windows Phone/i)
  ) {
    return true
  } else {
    return false
  }
}

/** @type {HTMLTextAreaElement} */
var _buffer

/**
 * Returns the number of lines in a textarea, including wrapped lines.
 *
 * __NOTE__:
 * [textarea] should have an integer line height to avoid rounding errors.
 */
function countLines(textarea) {
  if (_buffer == null) {
    _buffer = document.createElement("textarea")
    _buffer.style.border = "none"
    _buffer.style.height = "0"
    _buffer.style.overflow = "hidden"
    _buffer.style.padding = "0"
    _buffer.style.position = "absolute"
    _buffer.style.left = "0"
    _buffer.style.top = "0"
    _buffer.style.zIndex = "-1"
    document.body.appendChild(_buffer)
  }

  var cs = window.getComputedStyle(textarea)
  var pl = parseInt(cs.paddingLeft)
  var pr = parseInt(cs.paddingRight)
  var lh = parseInt(cs.lineHeight)

  // [cs.lineHeight] may return 'normal', which means line height = font size.
  if (isNaN(lh)) lh = parseInt(cs.fontSize)

  // Copy content width.
  _buffer.style.width = textarea.clientWidth - pl - pr + "px"

  // Copy text properties.
  _buffer.style.font = cs.font
  _buffer.style.letterSpacing = cs.letterSpacing
  _buffer.style.whiteSpace = cs.whiteSpace
  _buffer.style.wordBreak = cs.wordBreak
  _buffer.style.wordSpacing = cs.wordSpacing
  _buffer.style.wordWrap = cs.wordWrap

  // Copy value.
  _buffer.value = textarea.value

  var result = Math.floor(_buffer.scrollHeight / lh)
  if (result == 0) result = 1
  return result
}

function uuid() {
  var dt = new Date().getTime()
  var uuid = "xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx".replace(
    /[xy]/g,
    function (c) {
      var r = (dt + Math.random() * 16) % 16 | 0
      dt = Math.floor(dt / 16)
      return (c == "x" ? r : (r & 0x3) | 0x8).toString(16)
    },
  )
  return uuid
}

function contentsByCategory(
  categoryId,
  subCategory = 0,
  page = 1,
  pageSize = 10,
) {
  return new Promise((resolve, reject) => {
    $.ajax({
      url: "site/contents",
      type: "GET",
      dataType: "json",
      data: { categoryId, subCategory, page, pageSize },
      success: function (response) {
        resolve(response)
      },
      error: function (jqXHR, exception) {
        var msg = ""
        if (jqXHR.status === 0) {
          msg = "Not connect, Verify Network."
        } else if (jqXHR.status == 404) {
          msg = "Requested page not found. [404]"
        } else if (jqXHR.status == 500) {
          msg = "Internal Server Error [500]."
        } else if (exception === "parsererror") {
          msg = "Requested JSON parse failed."
        } else if (exception === "timeout") {
          msg = "Time out error."
        } else if (exception === "abort") {
          msg = "Ajax request aborted."
        } else {
          msg = "Uncaught Error : " + jqXHR.responseText
        }
        reject(msg)
      },
    })
  })
}
function generateItems(page, perPage, total, display = 5) {
  const pages = Math.ceil(total / perPage)
  const out = []
  for (let p = 1; p <= pages; p++) {
    if (pages <= display) {
      out.push(p)
    } else {
      let prefix = Math.floor(display / 2)
      let suffix = Math.floor(display / 2)
      if (display % 2 === 0) {
        prefix--
      }
      if (page <= prefix) {
        suffix += prefix - page + 1
        prefix = page
      } else if (pages < page + suffix) {
        const diff = page + suffix - pages
        suffix -= diff
        prefix += diff
      }
      if (p === page || (p >= page - prefix && p <= page + suffix)) {
        out.push(p)
      }
    }
  }
  return out
}

function openDrawer(container) {
  document.body.classList.add("drawer-opened")
}
function closeDrawer(container) {
  document.body.classList.remove("drawer-opened")
}

function filesInputs() {
  const wrappers = document.querySelectorAll(".file-input-wrapper")
  wrappers.forEach((wrapper) => {
    inputFile(wrapper)
  })
}
function inputFile(wrapper) {
  const input = wrapper.querySelector("input[type=file]")
  if (input) {
    const placeholder = wrapper.dataset.placeholder
    input.addEventListener("input", (e) => {
      const file = e.target.files[0] ?? null
      if (file) {
        wrapper.dataset.placeholder = file.name
      } else {
        wrapper.dataset.placeholder = placeholder
      }
    })
  }
}

function flashes() {
  const list = document.querySelectorAll(".flashes .flash")
  list.forEach((item) => {
    setTimeout(() => {
      item.remove()
    }, 6000)
  })
}
