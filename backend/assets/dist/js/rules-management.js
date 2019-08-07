(() => {
    const rulesManagement = function (selectorId, data, saveUrl) {
        const app = new Vue({
            el: selectorId,
            data() {
                return {
                    data: data.map((item) => {
                        let params = [];
                        if(item.defaults){
                            for(let  i in item.defaults){
                                params.push({
                                    name: i,
                                    value: item.defaults[i]
                                });
                            }
                            item.defaults = params;
                        }
                        return item;
                    })
                };
            },
            methods: {
                addRow() {
                    this.data.push({
                        pattern: "",
                        route: "",
                        defaults: []
                    });
                },
                removeRow(index) {
                    if (this.data[index] !== undefined)
                        this.data.splice(index, 1);
                },
                addParam(index) {
                    if (this.data[index] !== undefined) {
                        if (this.data[index].defaults === undefined) {
                            this.data[index].defaults = [];
                        }
                        this.data[index].defaults.push({
                            name: null,
                            value: null
                        });
                        this.data = [...this.data];
                    }
                },
                removeParam(index, i) {
                    if (this.data[index] !== undefined && this.data[index].defaults[i] !== undefined) {
                        this.data[index].defaults.splice(i, 1);
                        this.data = [...this.data];
                    }
                },
                save(){
                    var loader;
                    $.ajax({
                        type: "post",
                        url: saveUrl,
                        data: {
                            data: this.data
                        },
                        dataType: "json",
                        success(data){
                            loader.close();
                            popup.success("Saved Successfully");
                        },
                        beforeSend(){
                            loader = popup.loader("Saving...");
                        },
                        error(jqXHR, exception){
                            loader.close();
                            var msg = '';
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
                            popup.warning(msg);
                        }
                    });
                }
            }
        });
    }

    window.rulesManagement = rulesManagement;
})();