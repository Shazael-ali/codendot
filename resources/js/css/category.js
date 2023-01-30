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
var __assign = (this && this.__assign) || function () {
    __assign = Object.assign || function(t) {
        for (var s, i = 1, n = arguments.length; i < n; i++) {
            s = arguments[i];
            for (var p in s) if (Object.prototype.hasOwnProperty.call(s, p))
                t[p] = s[p];
        }
        return t;
    };
    return __assign.apply(this, arguments);
};
exports.__esModule = true;
exports.Category = void 0;
var model_1 = require("@/lib/form/model");
var init_1 = require("@/lib/init");
var category_local_1 = require("./category-local");
var Category = /** @class */ (function (_super) {
    __extends(Category, _super);
    function Category() {
        return _super !== null && _super.apply(this, arguments) || this;
    }
    Object.defineProperty(Category.prototype, "id", {
        get: function () {
            var _a, _b;
            return this.field("id", init_1.translate("ID"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.id) !== null && _b !== void 0 ? _b : "");
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "parent_id", {
        get: function () {
            var _a, _b;
            return this.field("parent_id", init_1.translate("Parent Id"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.parent_id) !== null && _b !== void 0 ? _b : null);
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "position", {
        get: function () {
            var _a, _b;
            return this.field("position", init_1.translate("Position"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.position) !== null && _b !== void 0 ? _b : 0);
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "status", {
        get: function () {
            var _a, _b;
            return this.field("status", init_1.translate("Status"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.status) !== null && _b !== void 0 ? _b : 'enabled');
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "attrs", {
        get: function () {
            var _a, _b;
            return this.field("attrs", init_1.translate("Attrs"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.attrs) !== null && _b !== void 0 ? _b : []);
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "template", {
        get: function () {
            var _a, _b;
            return this.field("template", init_1.translate("Template"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.template) !== null && _b !== void 0 ? _b : '');
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "path", {
        get: function () {
            var _a, _b;
            return this.field("path", init_1.translate("Path"), (_b = (_a = this.initData) === null || _a === void 0 ? void 0 : _a.path) !== null && _b !== void 0 ? _b : '');
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "en", {
        get: function () {
            return this.hasOne("en", function (initData) { return new category_local_1.CategoryLocal(__assign(__assign({}, initData), { language: 'en' })); });
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "ar", {
        get: function () {
            return this.hasOne("ar", function (initData) { return new category_local_1.CategoryLocal(__assign(__assign({}, initData), { language: 'ar' })); });
        },
        enumerable: false,
        configurable: true
    });
    Object.defineProperty(Category.prototype, "rules", {
        get: function () {
            return [
            // [[this.template], StringRule],
            // [[this.template], RequiredRule],
            ];
        },
        enumerable: false,
        configurable: true
    });
    return Category;
}(model_1.Model));
exports.Category = Category;
