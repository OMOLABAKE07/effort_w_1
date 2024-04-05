(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1098],{

/***/ "./resources/js/components/App/Attendance/AttendanceReport/Partials/chart2.js":
/*!************************************************************************************!*\
  !*** ./resources/js/components/App/Attendance/AttendanceReport/Partials/chart2.js ***!
  \************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");
//Importing Line class from the vue-chartjs wrapper
 //Exporting this so it can be used in other components

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Line"],
  props: {
    week: {}
  },
  data: function data() {
    return {};
  },
  watch: {
    week: function week() {
      this.renderChart({
        labels: this.week.weekName,
        datasets: [{
          label: 'Total Attendance',
          fill: true,
          lineTension: 0.5,
          backgroundColor: 'rgba(48, 177, 255, 0.2)',
          borderColor: '#30b1ff',
          borderCapStyle: 'round',
          borderDash: [],
          borderWidth: 4,
          borderDashOffset: 0.0,
          borderJoinStyle: 'round',
          pointBorderColor: '#30b1ff',
          pointBackgroundColor: '#ffffff',
          pointBorderWidth: 5,
          pointHoverRadius: 6,
          pointHoverBackgroundColor: '#ffffff',
          pointHoverBorderColor: '#30b1ff',
          pointHoverBorderWidth: 2,
          pointRadius: 4,
          pointHitRadius: 10,
          data: this.week.atten
        }],
        options: {
          layout: {
            padding: {
              left: 0,
              right: 8,
              top: 0,
              bottom: 0
            }
          },
          scales: {
            yAxes: [{
              ticks: {
                display: false,
                beginAtZero: true
              },
              gridLines: {
                display: false
              }
            }],
            xAxes: [{
              ticks: {
                display: false
              },
              gridLines: {
                display: false
              }
            }]
          },
          legend: {
            display: false
          },
          responsive: true,
          maintainAspectRatio: false
        }
      });
    }
  }
});

/***/ })

}]);