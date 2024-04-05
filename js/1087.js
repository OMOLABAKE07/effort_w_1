(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1087],{

/***/ "./resources/js/components/Agent/Dashboards/Area.js":
/*!**********************************************************!*\
  !*** ./resources/js/components/Agent/Dashboards/Area.js ***!
  \**********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Line"],
  props: {
    lineChartData: {},
    labels: {}
  },
  data: function data() {
    return {
      options: {
        legend: {
          display: true
        },
        scales: {
          yAxes: [{
            ticks: {
              beginAtZero: true
            }
          }]
        },
        responsive: true,
        maintainAspectRatio: false,
        lgas: {}
      }
    };
  },
  watch: {
    lineChartData: function lineChartData() {
      this.renderChart({
        labels: this.lineChartData.labels,
        datasets: [{
          label: 'Schools',
          fill: false,
          lineTension: 0.1,
          backgroundColor: 'rgba(237, 15, 81, .2)',
          borderColor: '#ed0f51',
          borderCapStyle: 'round',
          borderDash: [],
          borderDashOffset: 0.0,
          borderJoinStyle: 'miter',
          pointBorderColor: '#ed0f51',
          pointBackgroundColor: '#ffffff',
          pointBorderWidth: 2,
          pointHoverRadius: 10,
          pointHoverBackgroundColor: '#ed0f51',
          pointHoverBorderColor: '#ed0f51',
          pointHoverBorderWidth: 2,
          pointRadius: 1,
          pointHitRadius: 10,
          data: this.lineChartData.data
        }]
      }, this.options);
    }
  },
  mounted: function mounted() {
    this.lgas = this.lineChartData.labels;
  }
});

/***/ })

}]);