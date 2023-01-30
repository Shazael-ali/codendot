"use strict";
var __extends = (this && this.__extends) || (function () {
    var extendStatics = function (d, b) {
        extendStatics = Object.setPrototypeOf ||
            ({ __proto__: [] } instanceof Array && function (d, b) { d.__proto__ = b; }) ||
            function (d, b) { for (var p in b) if (b.hasOwnProperty(p)) d[p] = b[p]; };
        return extendStatics(d, b);
    };
    return function (d, b) {
        extendStatics(d, b);
        function __() { this.constructor = d; }
        d.prototype = b === null ? Object.create(b) : (__.prototype = b.prototype, new __());
    };
})();
exports.__esModule = true;
exports.CategoryLocal = void 0;
var model_1 = require("@/lib/form/model");
var required_1 = require("@/lib/form/rules/required");
var string_1 = require("@/lib/form/rules/string");
var init_1 = require("@/lib/init");
var CategoryLocal = /** @class */ (function (_super) {
    __extends(CategoryLocal, _super);
    function CategoryLocal() {
        return _super !== null && _super.apply(this, arguments) || this;
    }
    Object.defineProperty(CategoryLocal.prototype, "id", {
        get: function () {
            var _a, _b;
            return this.field("id", init_1.translate("ID"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.id) !== null && _b !== void 0 ? _b : "");
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(CategoryLocal.prototype, "categoryId", {
        get: function () {
            var _a, _b;
            return this.field("category_id", init_1.translate("Category Id"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.category_id) !== null && _b !== void 0 ? _b : null);
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(CategoryLocal.prototype, "language", {
        get: function () {
            var _a, _b;
            return this.field("language", init_1.translate("Language"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.language) !== null && _b !== void 0 ? _b : 'en');
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(CategoryLocal.prototype, "name", {
        get: function () {
            var _a, _b;
            return this.field("name", init_1.translate("Name"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.name) !== null && _b !== void 0 ? _b : '');
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(CategoryLocal.prototype, "attrs", {
        get: function () {
            var _a, _b;
            return this.field("attrs", init_1.translate("Attrs"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.attrs) !== null && _b !== void 0 ? _b : []);
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(CategoryLocal.prototype, "rules", {
        get: function () {
            return [
                [[this.name], string_1.StringRule],
                [[this.name], required_1.RequiredRule],
            ];
        },
        enumerable: false,
        configurable: true
    });
    return CategoryLocal;
}(model_1.Model));
exports.CategoryLocal = CategoryLocal;
