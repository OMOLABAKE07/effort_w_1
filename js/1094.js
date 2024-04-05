(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1094],{

/***/ "./resources/js/components/Agent/Dashboards/Polar.js":
/*!***********************************************************!*\
  !*** ./resources/js/components/Agent/Dashboards/Polar.js ***!
  \***********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["PolarArea"],
  mounted: function mounted() {
    this.renderChart({
      datasets: [{
        data: [11, 16, 7, 3, 14],
        backgroundColor: ['#8dace7', '#4BC0C0', '#ef869e', '#E7E9ED', '#71deb9'],
        label: 'My dataset' // for legend

      }],
      labels: ['Red', 'Green', 'Yellow', 'Grey', 'Blue']
    }, {
      responsive: true,
      maintainAspectRatio: false
    });
  }
});

/***/ })

}]);