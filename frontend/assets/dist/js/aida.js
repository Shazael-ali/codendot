(function () {

    "use strict";

    const Aida = function ({selector, data, videoUrl, remoteUrl, humanAgentMessage}) {

        const liveAgentBtn = `<button type="button" class="btn btn-primary btn-block" style="margin-top:10px;" onclick="aidaApp.directOpenTawk()">Open Live Agent</button>`;
        humanAgentMessage = `${humanAgentMessage}${liveAgentBtn}`;

        const VIDEO_BLINKING = videoUrl + '/blinking.mp4';
        const VIDEO_BYE = videoUrl + '/bye.mp4';
        const VIDEO_SERIOUSLY = videoUrl + '/seriously.mp4';
        const VIDEO_THINKING = videoUrl + '/thinking.mp4';

        let aidaSession = localStorage.getItem('aida-session');
        if (!aidaSession) {
            aidaSession = uuid();
            localStorage.setItem('aida-session', aidaSession);
        }

        const AIDA_SESSION = aidaSession;

        let aidaNotice = localStorage.getItem('aida-notice');
        if (!aidaNotice) {
            aidaNotice = 'yes';
            localStorage.setItem('aida-notice', 'yes');
        }

        let countFallBack = 0;

        const app = new Vue({
            el: selector,
            data() {
                return {
                    enabled: true,
                    showNotice: false,
                    maximized: false,
                    messages: [],
                    question: "",
                    questionLineHeight: '44px',
                    footerHeight: 1,
                    video: VIDEO_BLINKING,
                    typing: false,
                    tawkIsOpened: false
                };
            },
            mounted() {
                this.showNotice = aidaNotice === 'yes';
                this.aida(this.intro);
            },
            computed: {
                name() {
                    return data.title;
                },
                title() {
                    return data.excerpt;
                },
                intro() {
                    return data.text;
                },
                blinking() {
                    return VIDEO_BLINKING;
                },
                bye() {
                    return VIDEO_BYE;
                },
                seriously() {
                    return VIDEO_SERIOUSLY;
                },
                thinking() {
                    return VIDEO_THINKING;
                }
            },
            watch: {
                question(value, oldValue) {
                    if (value !== oldValue) {
                        this.calculateQuestionLineHeight();
                    }
                },
                enabled(value){
                    if(value){
                        Tawk_API.hideWidget();
                        Tawk_API.minimize();
                    }
                }
            },
            methods: {
                show() {
                    this.enabled = true;
                },
                hide() {
                    this.enabled = false;
                },
                closeNotice() {
                    this.showNotice = false;
                    aidaNotice = 'no';
                    localStorage.setItem('aida-notice', 'no');
                },
                maximizeChatWindow() {
                    this.maximized = true;
                    this.showNotice = false;
                    aidaNotice = 'no';
                    localStorage.setItem('aida-notice', 'no');
                    this.$nextTick(() => {
                        this.$refs.question.focus();
                        $( this.$refs.messages ).on( 'mousewheel DOMMouseScroll', function ( e ) {
                            var e0 = e.originalEvent,
                                delta = e0.wheelDelta || -e0.detail;
                            this.scrollTop += ( delta < 0 ? 1 : -1 ) * 30;
                            e.preventDefault();
                        });
                        this.scrollDown();
                    });
                },
                minimizeChatWindow() {
                    this.maximized = false;
                },
                aida(text, replace = null) {
                    if (replace >= 0 && this.messages[replace]) {
                        this.messages[replace].text = text;
                    } else {
                        this.messages.push({
                            text: text,
                            date: new Date(),
                            user: 'aida'
                        });
                    }
                    this.scrollDown();
                },
                client(text) {
                    text = new Option(text).innerHTML;
                    this.send(text);
                    this.messages.push({
                        text: text,
                        date: new Date(),
                        user: 'client'
                    });
                    this.scrollDown();
                },
                sendMessage() {
                    if (this.question.trim()) {
                        this.client(this.question.trim());
                        this.question = "";
                        this.questionLineHeight = '44px';
                        this.footerHeight = 1;
                    }
                },
                sendMessageNewLine() {
                    this.question = `${this.question}\n`;
                },
                scrollDown() {
                    if (this.$refs.messages) {
                        let el = this.$refs.messages;
                        this.$nextTick(() => {
                            $(el).scrollTop(el.scrollHeight);
                        });
                    }
                },
                calculateQuestionLineHeight() {
                    if (this.$refs.question) {
                        this.$nextTick(() => {
                            if (this.$refs.question) {
                                let lines = countLines(this.$refs.question);
                                if (lines === 1) {
                                    this.questionLineHeight = '44px';
                                } else {
                                    this.questionLineHeight = '25px';
                                }
                                this.footerHeight = lines;
                            }
                        })
                    }
                },
                changeVideo(name) {
                    this.video = name;
                },
                beforeSend() {
                    this.typing = true;
                    this.changeVideo(VIDEO_THINKING);
                },
                afterResponse(response) {
                    this.typing = false;
                    this.changeVideo(VIDEO_BLINKING);
                    if (response.queryResult && response.queryResult.fulfillmentText) {
                        this.aida(response.queryResult.fulfillmentText);
                        if (response.queryResult.intent && response.queryResult.intent.displayName) {
                            this.resolveIntent(response.queryResult.intent.displayName);
                        }
                    } else {
                        this.aida(response);
                    }
                },
                send(text) {
                    $.ajax({
                        type: "post",
                        url: remoteUrl,
                        data: {
                            text: text,
                            session: AIDA_SESSION
                        },
                        dataType: 'json',
                        beforeSend: () => {
                            this.beforeSend();
                        },
                        success: (response) => {
                            this.afterResponse(response);
                        },
                        error: (jqXHR, exception) => {
                            let msg = '';
                            if (jqXHR.status === 0) {
                                msg = 'Not connect, Verify Network.';
                            } else if (jqXHR.status == 404) {
                                msg = 'Requested page not found. [404]';
                            } else if (jqXHR.status == 500) {
                                msg = 'Internal Server Error [500].';
                            } else if (exception === 'parsererror') {
                                msg = 'Requested JSON parse failed.';
                            } else if (exception === 'timeout') {
                                msg = 'Time out error.';
                            } else if (exception === 'abort') {
                                msg = 'Ajax request aborted.';
                            } else {
                                msg = 'Uncaught Error : ' + jqXHR.responseText;
                            }
                            this.afterResponse(msg);
                        }
                    });
                },
                resolveIntent(name) {
                    if (name === "Default_Fallback_Intent" || name === "smalltalk.user.angry" || name === "smalltalk.user.Isnt.Happy") {
                        if (name === "Default_Fallback_Intent") {
                            countFallBack++;
                            if (countFallBack >= 3) {
                                countFallBack = 0;
                                this.aida(humanAgentMessage, this.messages.length - 1);
                                this.openTawk();
                            }
                        } else {
                            this.aida(humanAgentMessage, this.messages.length - 1);
                            this.openTawk();
                        }
                    } else {
                        countFallBack = 0;
                    }
                    if (name === "smalltalk.agent.annoying" || name.toLowerCase() === "insult") {
                        this.changeVideo(VIDEO_SERIOUSLY);
                        window.setTimeout(() => {
                            this.changeVideo(VIDEO_BLINKING);
                        }, 3000);
                    } else if (name === "smalltalk.greetings.bye") {
                        this.changeVideo(VIDEO_BYE);
                        window.setTimeout(() => {
                            this.changeVideo(VIDEO_BLINKING);
                        }, 600);
                    } else if (name === "Request_Live_Agent") {
                        this.aida(this.messages[this.messages.length - 1].text + liveAgentBtn, this.messages.length - 1);
                        this.openTawk();
                    }
                },
                openTawk() {
                    setTimeout(() => {
                        if (!this.tawkIsOpened) {
                            this.directOpenTawk();
                        }
                    }, 5000);
                },
                directOpenTawk() {
                    this.tawkIsOpened = true;
                    this.hide();
                    this.minimizeChatWindow();
                    Tawk_API.showWidget();
                    Tawk_API.maximize();
                },
                closeTawk() {
                    setTimeout(() => {
                        this.tawkIsOpened = false;
                    }, 5000);
                    this.show();
                    Tawk_API.hideWidget();
                    Tawk_API.minimize();
                }
            }
        });

        window.aidaApp = app;
    };

    String.prototype.lines = function () {
        return this.split(/\r*\n/);
    }
    String.prototype.lineCount = function () {
        return this.lines().length;
    }

    window.aida = Aida;
})();