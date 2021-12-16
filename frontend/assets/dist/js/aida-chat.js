let aidaSession = localStorage.getItem("aida-session")
if (!aidaSession) {
  aidaSession = uuid()
  localStorage.setItem("aida-session", aidaSession)
}

const AIDA_SESSION = aidaSession

class AidaChat {
  constructor({ id, intro, videoUrl, remoteUrl, cover, humanAgentMessage }) {
    this.id = id
    this.intro = intro
    this.videoUrl = videoUrl
    this.remoteUrl = remoteUrl
    this.cover = cover
    this.liveAgentBtn = `
        <button type="button" class="btn btn-primary btn-block" style="margin:10px 0;" onclick="openTawk()">
            Open Live Agent
        </button>
    `
    this.humanAgentMessage = `${humanAgentMessage}${this.liveAgentBtn}`
    this.countFallBack = 0
    this.container = document.getElementById(id)
    if (this.container) {
      this.createData()
    }
  }

  get template() {
    return `
        <div class="container">
            <div class="inner">
                <div class="header">
                    <div class="video-container">
                        <video src="${this.blinking}" class="video-load" controls autoplay muted loop playsinline></video>
                        <video src="${this.bye}" class="video-load" controls autoplay muted loop playsinline></video>
                        <video src="${this.seriously}" class="video-load" controls autoplay muted loop playsinline></video>
                        <video src="${this.thinking}" class="video-load" controls autoplay muted loop playsinline></video>
                        <video autoplay muted loop playsinline class="video" poster="${this.cover}" src="${this.data.video}"></video>
                    </div>
                    <div class="name"><span>AIDA</span></div>
                </div>
                <div class="body"></div>
                <div class="footer" style="--h:${this.data.inputHeight}px;">
                    <textarea id="user-input" placeholder="Type a question">${this.data.question}</textarea>
                </div>
            </div>
        </div>
      `
  }

  createData() {
    this.data = new Proxy(
      {
        video: this.blinking,
        typing: false,
        messages: [],
        question: "",
        inputHeight: 60,
        inputCaret: 0,
      },
      {
        set: (obj, prop, value) => {
          const oldValue = obj[prop]
          obj[prop] = value
          this.dataChange(prop, value, oldValue)
          const fctName = `${prop}Change`
          if (typeof this[fctName] === "function") {
            this[fctName](value, oldValue)
          }
          return true
        },
      },
    )
    this.render()
    this.aida(this.intro.text, 0)
  }

  videoChange(url) {
    this.container.querySelector(".video").src = url
  }

  dataChange(prop, value, oldValue) {
    // console.log(prop, value)
  }

  inputHeightChange(value, oldValue) {
    this.container
      .querySelector(".footer")
      ?.style?.setProperty("--h", `${value}px`)
  }

  messagesChange(value, oldValue) {
    const template = `
        <div class="messages">
            ${value
              .map(
                ({ text, date, user }) => `
                <div class="message message-${user}">
                    <div class="text">${text}</div>
                    <div class="date">${date.getHours()}:${date.getMinutes()}</div>
                </div>
            `,
              )
              .join("")}
        </div>
    `
    this.container.querySelector(".body").innerHTML = template
  }

  render() {
    this.container.innerHTML = this.template
    const input = this.container.querySelector("#user-input")
    if (input) {
      // focus and fix caret position
      input.focus()
      input.setSelectionRange(this.data.inputCaret, this.data.inputCaret)
      // on input changed
      input.addEventListener("input", (e) => {
        this.data.inputCaret = e.target.selectionStart
        this.data.question = e.target.value
        this.data.inputHeight = e.target.scrollHeight
      })
      // on press enter key
      input.addEventListener("keypress", (e) => {
        const key = e.keyCode
        // If the user has pressed enter
        if (key === 13) {
          e.preventDefault()
          this.sendQuestion(e.target)
          return false
        }
        return true
      })
    }
    // observe messages changes
    const body = this.container.querySelector(".body")
    if (body) {
      const observer = new MutationObserver((mutations, observer) => {
        // body.scrollTop = body.scrollHeight
        window.scrollTo(0, document.body.scrollHeight)
      })
      observer.observe(body, {
        attributes: true,
        childList: true,
        subtree: true,
      })
    }
    // on scroll body
    document.body.onscroll = (e) => {
        console.log(e)
      const rect = this.container.getBoundingClientRect()
      const top = rect.top > 0 ? 25 : Math.abs(rect.top)
      this.container
        .querySelector(".header")
        .style.setProperty("--top", `${top}px`)
    }
  }

  get blinking() {
    return this.videoUrl + "/blinking.mp4"
  }

  get bye() {
    return this.videoUrl + "/bye.mp4"
  }

  get seriously() {
    return this.videoUrl + "/seriously.mp4"
  }

  get thinking() {
    return this.videoUrl + "/thinking.mp4"
  }

  sendQuestion(input) {
    $.ajax({
      type: "post",
      url: this.remoteUrl,
      data: {
        text: input.value.trim(),
        session: AIDA_SESSION,
      },
      dataType: "json",
      beforeSend: () => {
        this.beforeSend()
      },
      success: (response) => {
        this.afterResponse(response)
      },
      error: (jqXHR, exception) => {
        let msg = ""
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
        this.afterResponse(msg)
      },
    })
  }

  beforeSend() {
    this.client(this.data.question.trim())
    this.aida(`<span class="typing"></span>`)
    this.container.querySelector("#user-input").value = ""
    this.container
      .querySelector("#user-input")
      .setAttribute("readonly", "readonly")
    this.data.question = ""
    this.data.typing = true
    this.data.video = this.thinking
  }

  afterResponse(response) {
    this.data.typing = false
    this.data.video = this.blinking
    if (response.queryResult && response.queryResult.fulfillmentText) {
      this.aida(
        response.queryResult.fulfillmentText,
        this.data.messages.length - 1,
      )
      if (
        response.queryResult.intent &&
        response.queryResult.intent.displayName
      ) {
        this.resolveIntent(response.queryResult.intent.displayName)
      }
    } else if (typeof response === "string") {
      this.aida(response, this.data.messages.length - 1)
    } else {
      this.aida("sorry, no response!", this.data.messages.length - 1)
    }
  }

  resolveIntent(name) {
    if (
      name === "Default_Fallback_Intent" ||
      name === "smalltalk.user.angry" ||
      name === "smalltalk.user.Isnt.Happy"
    ) {
      if (name === "Default_Fallback_Intent") {
        this.countFallBack++
        if (this.countFallBack >= 3) {
          this.countFallBack = 0
          this.aida(this.humanAgentMessage, this.data.messages.length - 1)
          this.openTawk()
        }
      } else {
        this.aida(this.humanAgentMessage, this.data.messages.length - 1)
        this.openTawk()
      }
    } else {
      this.countFallBack = 0
    }
    if (
      name === "smalltalk.agent.annoying" ||
      name.toLowerCase() === "insult"
    ) {
      this.data.video = this.seriously
      window.setTimeout(() => {
        this.data.video = this.blinking
      }, 3000)
    } else if (name === "smalltalk.greetings.bye") {
      this.data.video = this.bye
      window.setTimeout(() => {
        this.data.video = this.blinking
      }, 600)
    } else if (name === "Request_Live_Agent") {
      this.aida(
        this.data.messages[this.data.messages.length - 1].text +
          this.liveAgentBtn,
        this.data.messages.length - 1,
      )
      this.openTawk()
    }
  }

  aida(text, index = null) {
    if (index >= 0 && this.data.messages[index]) {
      this.setMessage({ ...this.data.messages[index], text }, index)
    } else {
      this.setMessage(
        {
          text: text,
          date: new Date(),
          user: "aida",
        },
        index >= 0 ? index : this.data.messages.length,
      )
    }
    this.container.querySelector("#user-input").removeAttribute("readonly")
  }
  client(text) {
    text = new Option(text).innerHTML
    this.setMessage({
      text: text,
      date: new Date(),
      user: "client",
    })
  }

  setMessage(message, index = null) {
    if (!index) {
      index = this.data.messages.length
    }
    // console.log(message, index)
    this.data.messages[index] = message
    this.data.messages = [...this.data.messages]
  }

  openTawk() {
    openTawk()
  }
}

function createAidaChat(options) {
  return new AidaChat(options)
}

function openTawk() {
  Tawk_API?.showWidget()
  Tawk_API?.maximize()
}
