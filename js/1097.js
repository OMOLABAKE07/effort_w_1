(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1097],{

/***/ "./resources/js/components/App/Attendance/AttendanceReport/Partials/BarChart.js":
/*!**************************************************************************************!*\
  !*** ./resources/js/components/App/Attendance/AttendanceReport/Partials/BarChart.js ***!
  \**************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Bar"],
  props: {
    classReport: {}
  },
  watch: {
    classReport: function classReport() {
      this.renderChart({
        labels: this.classReport["class"],
        datasets: [{
          label: 'Total Attendance',
          //backgroundColor: 'rgb(0, 143, 251)',
          backgroundColor: 'lightblue',
          borderColor: 'rgb(0, 143, 251)',
          borderWidth: 1,
          hoverBackgroundColor: '#7097e1',
          hoverBorderColor: '#7097e1',
          borderCapStyle: 'round',
          barPercentage: 0.7,
          data: this.classReport.count
        }]
      }, {
        responsive: true,
        maintainAspectRatio: false,
        barValueSpacing: 30,
        scales: {
          yAxes: [{
            ticks: {
              beginAtZero: true
            },
            gridLines: {
              display: true
            }
          }],
          xAxes: [{
            ticks: {
              beginAtZero: true
            },
            gridLines: {
              display: false
            }
          }]
        }
      });
    }
  }
});

/***/ })

}]);