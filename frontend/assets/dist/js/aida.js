(function () {
    const Aida = function ({selector, data}) {
        const app = new Vue({
            el: selector,
            data() {
                return {
                    showNotice: false,
                    maximized: false,
                    messages: [],
                    question: null,
                    questionLineHeight: '25px'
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
                question(value, oldValue){
                    if(value !== oldValue) {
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
                        this.client(this.question);
                        this.question = null;
                    }
                },
                scrollDown() {
                    let el = this.$refs.messages;
                    this.$nextTick(() => {
                        $(el).scrollTop(el.scrollHeight);
                    });
                },
                calculateQuestionLineHeight() {
                    if(this.$refs.question) {
                        this.$nextTick(() => {
                            /*let x = this.$refs.question.scrollHeight - this.$refs.question.clientHeight;
                            console.log(x);
                            if(x - 6 <= 0){
                                this.questionLineHeight = '44px';
                            }else {
                                this.questionLineHeight = '25px';
                            }*/
                            var lht = parseInt($(this.$refs.question).css('lineHeight'),10);
                            var lines = $(this.$refs.question).attr('scrollHeight') / lht;
                            console.log(lines);
                            //console.log(this.$refs.question.linesCount);
                        })
                    }
                }
            },
            filters: {
                nicetime(value) {
                    return '2m';
                }
            }
        });
    };

    String.prototype.lines = function() { return this.split(/\r*\n/); }
    String.prototype.lineCount = function() { return this.lines().length; }

    window.aida = Aida;
})();