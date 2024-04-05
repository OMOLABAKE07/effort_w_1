(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1088],{

/***/ "./resources/js/components/Agent/Dashboards/Bar.js":
/*!*********************************************************!*\
  !*** ./resources/js/components/Agent/Dashboards/Bar.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Bar"],
  props: {
    chartData: {}
  },
  data: function data() {
    return {
      options: {
        scales: {
          xAxes: [{
            stacked: true // gridLines: { display: true }

          }],
          yAxes: [{
            stacked: true
          }]
        },
        legend: {
          display: true
        },
        responsive: true,
        maintainAspectRatio: false
      }
    };
  },
  mounted: function mounted() {},
  watch: {
    chartData: function chartData() {
      this.renderChart({
        labels: this.chartData.labels,
        datasets: [{
          label: 'Male',
          backgroundColor: 'rgba(0, 227, 150, 0.2)',
          borderColor: 'rgb(0, 227, 150)',
          borderWidth: 1,
          hoverBackgroundColor: 'rgba(0, 227, 125)',
          hoverBorderColor: 'rgba(0, 227, 125)',
          borderCapStyle: 'round',
          barPercentage: 0.5,
          barThickness: 9,
          data: this.chartData.data1
        }, {
          label: 'Female',
          backgroundColor: 'rgba(0, 143, 251, 0.2)',
          borderColor: 'rgba(0, 143, 251)',
          borderWidth: 1,
          hoverBackgroundColor: 'rgba(37, 130, 217)',
          hoverBorderColor: 'rgba(37, 130, 217)',
          borderCapStyle: 'round',
          barPercentage: 0.5,
          barThickness: 9,
          data: this.chartData.data2
        }]
      }, this.options);
    }
  }
});

/***/ })

}]);