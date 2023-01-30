"use strict";
exports.__esModule = true;
exports.createModel = void 0;
var vue_1 = require("vue");
function createModel(ModelClass) {
    var instance = vue_1.getCurrentInstance();
    var modelRef = vue_1.ref(null);
    var newModel = function (initData) {
        if (initData === void 0) { initData = {}; }
        var _model = new ModelClass(initData);
        _model.events.afterValidate.listen(function (_a) {
            var _b;
            var sender = _a.sender;
            (_b = instance === null || instance === void 0 ? void 0 : instance.proxy) === null || _b === void 0 ? void 0 : _b.$forceUpdate();
        });
        _model.events.afterUpdate.listen(function (_a) {
            var _b;
            var sender = _a.sender;
            (_b = instance === null || instance === void 0 ? void 0 : instance.proxy) === null || _b === void 0 ? void 0 : _b.$forceUpdate();
        });
        modelRef.value = function () { return _model; };
    };
    var destroyModel = function () {
        modelRef.value = null;
    };
    var model = vue_1.computed(function () {
        return modelRef.value ? modelRef.value() : null;
    });
    var out = [
        model,
        newModel,
        destroyModel,
    ];
    return out;
}
exports.createModel = createModel;
