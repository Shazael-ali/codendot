(function () {
    const Aida = function ({selector, data}) {
        const app = new Vue({
            el: selector,
            data() {
                return {
                    showNotice: false,
                    maximized: false,
                    messages: [],
                    question: null
                };
            },
            mounted() {
                this.showNotice = true;
                this.aida(this.intro);
            },
            computed: {
                name(){
                    return data.title;
                },
                title() {
                    return data.excerpt;
                },
                intro() {
                    return data.text;
                }
            },
            methods: {
                closeNotice() {
                    this.showNotice = false;
                },
                maximizeChatWindow() {
                    this.maximized = true;
                },
                minimizeChatWindow(){
                    this.maximized = false;
                },
                aida(text) {
                    this.messages.push({
                        text: text,
                        date: new Date(),
                        user: 'aida'
                    });
                },
                client(text) {
                    this.messages.push({
                        text: new Option(text).innerHTML,
                        date: new Date(),
                        user: 'client'
                    });
                },
                sendMessage(){
                    if(this.question.trim()) {
                        this.client(this.question);
                        this.question = null;
                    }
                }
            },
            filters: {
                nicetime(value){
                    return '2m';
                }
            }
        });
    };
    window.aida = Aida;
})();