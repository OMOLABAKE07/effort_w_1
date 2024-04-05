(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1093],{

/***/ "./resources/js/components/Agent/Dashboards/Pie.js":
/*!*********************************************************!*\
  !*** ./resources/js/components/Agent/Dashboards/Pie.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Pie"],
  mounted: function mounted() {
    this.renderChart({
      labels: ['Cars', 'Trains', 'Airplanes'],
      datasets: [{
        data: [300, 50, 100],
        backgroundColor: ['#8dace7', '#71deb9', '#ef869e'],
        hoverBackgroundColor: ['#8dace7', '#71deb9', '#ef869e']
      }]
    }, {
      responsive: true,
      maintainAspectRatio: false
    });
  }
});

/***/ })

}]);