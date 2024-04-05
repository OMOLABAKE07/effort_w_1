(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1096],{

/***/ "./resources/js/components/App/Admission/Admin/Overview/Doughnut.js":
/*!**************************************************************************!*\
  !*** ./resources/js/components/App/Admission/Admin/Overview/Doughnut.js ***!
  \**************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Doughnut"],
  props: {
    admClass: {}
  },
  mounted: function mounted() {},
  watch: {
    admClass: function admClass() {
      this.renderChart({
        labels: this.admClass["class"],
        datasets: [{
          data: this.admClass.enrol,
          backgroundColor: ['#8dace7', '#71deb9', '#ef869e', '#3df26d', '#f02eec', '#8f1f1f', '#27b09e', '#1b518f', '#545353', '#f5debf'],
          hoverBackgroundColor: ['#7097e1', '#4dd6a7', '#eb6886', '#37b859', '#cc2fc9', '#731f1f', '#236e64', '#183e6b', '#171616', '#deceb8']
        }]
      }, {
        responsive: true,
        maintainAspectRatio: false
      });
    }
  }
});

/***/ })

}]);