"use strict";
exports.__esModule = true;
exports.languages = exports.language = exports.can = exports.translate = exports.token = exports.user = exports.info = void 0;
var _initData = null;
function initData() {
    if (!_initData) {
        var z = Math.pow(2, 3) + 2;
        var t = Math.pow(2, 1);
        var m_1 = z * t * 5 + Math.pow(10, 2);
        var n = [78, 80, 101, 82, 102, 90, 91]
            .map(function (x) { return String.fromCharCode(m_1 - x); })
            .join("");
        var d = window;
        var q_1 = d[n];
        var res = JSON.parse(window.atob(q_1
            .map(function (value, i) {
            return i > 0 ? String.fromCharCode(q_1.slice(0, 1).shift() - value) : null;
        })
            .filter(function (x) { return x !== null; })
            .join("")));
        _initData = res;
    }
    return _initData;
}
function info() {
    return initData();
}
exports.info = info;
function user() {
    return info().user;
}
exports.user = user;
function token() {
    var _a, _b;
    return (_b = (_a = info()) === null || _a === void 0 ? void 0 : _a.token) !== null && _b !== void 0 ? _b : null;
}
exports.token = token;
var _translations = null;
function translate(message) {
    var _a;
    var params = [];
    for (var _i = 1; _i < arguments.length; _i++) {
        params[_i - 1] = arguments[_i];
    }
    if (!_translations) {
        _translations = info().translations;
    }
    message = (_a = _translations[message]) !== null && _a !== void 0 ? _a : message;
    if (Array.isArray(params)) {
        params.forEach(function (item) {
            message = message.replace(":?", item);
        });
    }
    return message;
}
exports.translate = translate;
var _permissions = null;
function can(permission) {
    var _a;
    if (["developer", "master"].includes((_a = user()) === null || _a === void 0 ? void 0 : _a.type)) {
        return true;
    }
    if (!_permissions) {
        _permissions = info().permissions;
    }
    var permitted = false;
    if (_permissions) {
        permission.split("|").forEach(function (perm) {
            permitted = permitted || _permissions.hasOwnProperty(perm);
        });
    }
    return permitted;
}
exports.can = can;
function language() {
    var _a, _b;
    return (_b = (_a = info()) === null || _a === void 0 ? void 0 : _a.language) !== null && _b !== void 0 ? _b : "en";
}
exports.language = language;
function languages() {
    var _a, _b;
    return (_b = (_a = info()) === null || _a === void 0 ? void 0 : _a.languages) !== null && _b !== void 0 ? _b : [];
}
exports.languages = languages;
