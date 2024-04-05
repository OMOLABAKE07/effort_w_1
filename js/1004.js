(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1004],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=script&lang=js&":
/*!**************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=script&lang=js& ***!
  \**************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var toastr__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! toastr */ "./node_modules/toastr/toastr.js");
/* harmony import */ var toastr__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(toastr__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var vue_element_loading__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! vue-element-loading */ "./node_modules/vue-element-loading/lib/vue-element-loading.min.js");
/* harmony import */ var vue_element_loading__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(vue_element_loading__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var sweetalert__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! sweetalert */ "./node_modules/sweetalert/dist/sweetalert.min.js");
/* harmony import */ var sweetalert__WEBPACK_IMPORTED_MODULE_2___default = /*#__PURE__*/__webpack_require__.n(sweetalert__WEBPACK_IMPORTED_MODULE_2__);
/* harmony import */ var _fortawesome_fontawesome_svg_core__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! @fortawesome/fontawesome-svg-core */ "./node_modules/@fortawesome/fontawesome-svg-core/index.es.js");




/* harmony default export */ __webpack_exports__["default"] = ({
  props: {
    my_modal: Object,
    user: Object
  },
  components: {
    VueElementLoading: vue_element_loading__WEBPACK_IMPORTED_MODULE_1___default.a
  },
  layout: function layout(h, page) {
    return h(Main, [page]);
  },
  data: function data() {
    return {
      filter: {},
      states: {},
      lgas: {},
      PhoneNumber: '',
      form: new Form(this.user),
      instLoading: false
    };
  },
  methods: {
    UpdateUser: function UpdateUser() {
      var _this = this;

      this.instLoading = true;
      this.form.post('/app/UpdateUser').then(function (_ref) {
        var data = _ref.data;

        _this.$emit('update-user');

        _this.instLoading = false;

        _this.closeMe();

        toastr__WEBPACK_IMPORTED_MODULE_0___default.a["success"](_this.getMessage('SuccessMessage'), "Success");
      })["catch"](function (err) {
        _this.instLoading = false;
        console.log(err);
      });
    },
    getAllState: function getAllState() {
      var _this2 = this;

      this.instLoading = true;
      axios.get(this.$route("app.states")).then(function (res) {
        _this2.states = res.data;
      })["catch"](function (err) {//swal("Error", "Unable to fetch State Data ", "error");
      })["finally"](function () {
        _this2.instloading = false;
      });
    },
    getLga: function getLga(data) {
      var _this3 = this;

      this.instLoading = true;
      axios.get(this.$route("app.lgas", data)).then(function (res) {
        _this3.lgas = res.data;
      })["catch"](function (err) {// swal("Error", "Unable to fetch Local Govt Data ", "error");
      })["finally"](function () {
        _this3.instLoading = false;
      });
    },
    closeMe: function closeMe() {
      //   this.$page.errors = {};
      this.my_modal.hide("edit-profile");
    }
  },
  mounted: function mounted() {
    this.getAllState();

    if (this.form.lgas != null) {
      this.getLga(this.form.lgas.state_id);
    }
  }
});

/***/ }),

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=template&id=8bf24c80&":
/*!************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=template&id=8bf24c80& ***!
  \************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function render() {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", [_c("VueElementLoading", {
    attrs: {
      active: _vm.instLoading,
      spinner: "line-scale",
      color: "var(--primary)"
    }
  }), _vm._v(" "), _c("form", {
    on: {
      submit: function submit($event) {
        $event.preventDefault();
        return _vm.UpdateUser.apply(null, arguments);
      }
    }
  }, [_c("div", {
    staticClass: "row mb-3 mt-3"
  }, [_c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(0), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.fname,
      expression: "form.fname"
    }],
    staticClass: "form-control",
    "class": {
      "is-invalid": _vm.form.errors.has("fname")
    },
    attrs: {
      type: "text",
      name: "fname",
      required: ""
    },
    domProps: {
      value: _vm.form.fname
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.form, "fname", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("has-error", {
    attrs: {
      form: _vm.form,
      field: "fname"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(1), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.lname,
      expression: "form.lname"
    }],
    staticClass: "form-control",
    "class": {
      "is-invalid": _vm.form.errors.has("lname")
    },
    attrs: {
      type: "text",
      name: "lname",
      required: ""
    },
    domProps: {
      value: _vm.form.lname
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.form, "lname", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("has-error", {
    attrs: {
      form: _vm.form,
      field: "lname"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(2), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.mname,
      expression: "form.mname"
    }],
    staticClass: "form-control",
    "class": {
      "is-invalid": _vm.form.errors.has("mname")
    },
    attrs: {
      type: "text",
      name: "mname",
      required: ""
    },
    domProps: {
      value: _vm.form.mname
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.form, "mname", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("has-error", {
    attrs: {
      form: _vm.form,
      field: "mname"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(3), _vm._v(" "), _c("input", {
    directives: [{
      name: "mask",
      rawName: "v-mask",
      value: "###########",
      expression: "'###########'"
    }, {
      name: "model",
      rawName: "v-model",
      value: _vm.form.phone,
      expression: "form.phone"
    }],
    staticClass: "form-control",
    "class": {
      "is-invalid": _vm.form.errors.has("phone")
    },
    attrs: {
      type: "text",
      placeholder: "08012345678",
      name: "phone"
    },
    domProps: {
      value: _vm.form.phone
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.form, "phone", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("has-error", {
    attrs: {
      form: _vm.form,
      field: "phone"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(4), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.email,
      expression: "form.email"
    }],
    staticClass: "form-control",
    "class": {
      "is-invalid": _vm.form.errors.has("email")
    },
    attrs: {
      type: "email",
      name: "email"
    },
    domProps: {
      value: _vm.form.email
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.form, "email", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("has-error", {
    attrs: {
      form: _vm.form,
      field: "email"
    }
  })], 1)]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(5), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.sex,
      expression: "form.sex"
    }],
    staticClass: "custom-select form-control",
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });

        _vm.$set(_vm.form, "sex", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
      }
    }
  }, [_c("option", {
    attrs: {
      value: "male"
    }
  }, [_vm._v("Male")]), _vm._v(" "), _c("option", {
    attrs: {
      value: "female"
    }
  }, [_vm._v("Female")])])])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(6), _vm._v(" "), _c("input", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.dob,
      expression: "form.dob"
    }],
    staticClass: "form-control",
    attrs: {
      type: "date",
      required: ""
    },
    domProps: {
      value: _vm.form.dob
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.form, "dob", $event.target.value);
      }
    }
  })])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(7), _vm._v(" "), _vm.form.lgas != null ? _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.lgas.state_id,
      expression: "form.lgas.state_id"
    }],
    staticClass: "form-control custom-select",
    on: {
      change: [function ($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });

        _vm.$set(_vm.form.lgas, "state_id", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
      }, function ($event) {
        return _vm.getLga(_vm.form.lgas.state_id);
      }]
    }
  }, [_c("option", {
    attrs: {
      value: ""
    }
  }, [_vm._v("-- Choose --")]), _vm._v(" "), _vm._l(_vm.states, function (state) {
    return _c("option", {
      key: state.id,
      domProps: {
        value: state.id
      }
    }, [_vm._v(_vm._s(state.stname))]);
  })], 2) : _vm._e()])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(8), _vm._v(" "), _c("select", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.lga_id,
      expression: "form.lga_id"
    }],
    staticClass: "form-control custom-select",
    on: {
      change: function change($event) {
        var $$selectedVal = Array.prototype.filter.call($event.target.options, function (o) {
          return o.selected;
        }).map(function (o) {
          var val = "_value" in o ? o._value : o.value;
          return val;
        });

        _vm.$set(_vm.form, "lga_id", $event.target.multiple ? $$selectedVal : $$selectedVal[0]);
      }
    }
  }, [_c("option", [_vm._v("-- Choose --")]), _vm._v(" "), _vm._l(_vm.lgas, function (lga) {
    return _c("option", {
      key: lga.id,
      domProps: {
        value: lga.id
      }
    }, [_vm._v(_vm._s(lga.lganame))]);
  })], 2)])]), _vm._v(" "), _c("div", {
    staticClass: "col-md-6 mb-4"
  }, [_c("div", {
    staticClass: "input-group"
  }, [_vm._m(9), _vm._v(" "), _c("textarea", {
    directives: [{
      name: "model",
      rawName: "v-model",
      value: _vm.form.address,
      expression: "form.address"
    }],
    staticClass: "form-control",
    "class": {
      "is-invalid": _vm.form.errors.has("address")
    },
    attrs: {
      id: "",
      name: "address"
    },
    domProps: {
      value: _vm.form.address
    },
    on: {
      input: function input($event) {
        if ($event.target.composing) return;

        _vm.$set(_vm.form, "address", $event.target.value);
      }
    }
  }), _vm._v(" "), _c("has-error", {
    attrs: {
      form: _vm.form,
      field: "address"
    }
  })], 1)])]), _vm._v(" "), _c("div", {
    staticClass: "d-block text-right card-footer"
  }, [_c("button", {
    staticClass: "mr-2 btn btn-link btn-sm",
    attrs: {
      type: "button"
    },
    on: {
      click: _vm.closeMe
    }
  }, [_vm._v("Cancel")]), _vm._v(" "), _c("button", {
    staticClass: "btn btn-primary btn-sm",
    attrs: {
      type: "submit"
    }
  }, [_vm._v("Save")])])])], 1);
};

var staticRenderFns = [function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v("First Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v("Last Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v("Other Name")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v(" Phone")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v(" Email")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v("Sex")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v("DOB")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v(" State")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v(" Lga")])]);
}, function () {
  var _vm = this,
      _c = _vm._self._c;

  return _c("div", {
    staticClass: "input-group-prepend"
  }, [_c("span", {
    staticClass: "input-group-text"
  }, [_vm._v(" Address")])]);
}];
render._withStripped = true;


/***/ }),

/***/ "./resources/js/components/MiniPay/Profile/EditProfile.vue":
/*!*****************************************************************!*\
  !*** ./resources/js/components/MiniPay/Profile/EditProfile.vue ***!
  \*****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _EditProfile_vue_vue_type_template_id_8bf24c80___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./EditProfile.vue?vue&type=template&id=8bf24c80& */ "./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=template&id=8bf24c80&");
/* harmony import */ var _EditProfile_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./EditProfile.vue?vue&type=script&lang=js& */ "./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _EditProfile_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _EditProfile_vue_vue_type_template_id_8bf24c80___WEBPACK_IMPORTED_MODULE_0__["render"],
  _EditProfile_vue_vue_type_template_id_8bf24c80___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/MiniPay/Profile/EditProfile.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=script&lang=js&":
/*!******************************************************************************************!*\
  !*** ./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=script&lang=js& ***!
  \******************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_EditProfile_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./EditProfile.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_index_js_vue_loader_options_EditProfile_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=template&id=8bf24c80&":
/*!************************************************************************************************!*\
  !*** ./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=template&id=8bf24c80& ***!
  \************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_EditProfile_vue_vue_type_template_id_8bf24c80___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??ref--6!../../../../../node_modules/vue-loader/lib??vue-loader-options!./EditProfile.vue?vue&type=template&id=8bf24c80& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/MiniPay/Profile/EditProfile.vue?vue&type=template&id=8bf24c80&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_EditProfile_vue_vue_type_template_id_8bf24c80___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vue_loader_lib_loaders_templateLoader_js_ref_6_node_modules_vue_loader_lib_index_js_vue_loader_options_EditProfile_vue_vue_type_template_id_8bf24c80___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);