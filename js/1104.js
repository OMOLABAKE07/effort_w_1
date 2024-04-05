(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1104],{

/***/ "./resources/js/components/App/Charts/Doughnut2.js":
/*!*********************************************************!*\
  !*** ./resources/js/components/App/Charts/Doughnut2.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Doughnut"],
  props: {
    labels: [],
    datasets: {}
  },
  mounted: function mounted() {
    // this.renderChart({labels: this.labels, datasets: this.datasets},{responsive: true, maintainAspectRatio: true})
    this.renderChart({
      labels: ['Cars', 'Trains', 'Airplanes'],
      datasets: [{
        data: [300, 50, 100],
        backgroundColor: ['#8dace7', '#71deb9', '#ef869e'],
        hoverBackgroundColor: ['#7097e1', '#4dd6a7', '#eb6886']
      }]
    }, {
      responsive: true,
      maintainAspectRatio: true
    });
  }
});

/***/ })

}]);