(function () {
    const Aida = function ({selector, data, videoUrl}) {

        const VIDEO_BLINKING = videoUrl + '/blinking.mp4';
        const VIDEO_BYE = videoUrl + '/bye.mp4';
        const VIDEO_SERIOUSLY = videoUrl + '/seriously.mp4';
        const VIDEO_THINKING = videoUrl + '/thinking.mp4';

        const app = new Vue({
            el: selector,
            data() {
                return {
                    showNotice: false,
                    maximized: false,
                    messages: [],
                    question: "",
                    questionLineHeight: '44px',
                    footerHeight: 1,
                    video: VIDEO_BLINKING
                };
            },
            mounted() {
                this.showNotice = true;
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
                }
            },
            watch: {
                question(value, oldValue) {
                    if (value !== oldValue) {
                        this.calculateQuestionLineHeight();
                    }
                }
            },
            methods: {
                closeNotice() {
                    this.showNotice = false;
                },
                maximizeChatWindow() {
                    this.maximized = true;
                },
                minimizeChatWindow() {
                    this.maximized = false;
                },
                aida(text) {
                    this.messages.push({
                        text: text,
                        date: new Date(),
                        user: 'aida'
                    });
                    this.scrollDown();
                },
                client(text) {
                    this.messages.push({
                        text: new Option(text).innerHTML,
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
                    let el = this.$refs.messages;
                    this.$nextTick(() => {
                        $(el).scrollTop(el.scrollHeight);
                    });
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
                blinking() {
                    this.video = VIDEO_BLINKING;
                },
                bye() {
                    this.video = VIDEO_BYE;
                },
                seriously() {
                    this.video = VIDEO_SERIOUSLY;
                },
                thinking() {
                    this.video = VIDEO_THINKING;
                }
            }
        });
    };

    String.prototype.lines = function () {
        return this.split(/\r*\n/);
    }
    String.prototype.lineCount = function () {
        return this.lines().length;
    }

    window.aida = Aida;
})();