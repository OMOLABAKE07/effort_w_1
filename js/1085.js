(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1085],{

/***/ "./resources/js/components/Agent/Dashboards/Analytics/chart2.js":
/*!**********************************************************************!*\
  !*** ./resources/js/components/Agent/Dashboards/Analytics/chart2.js ***!
  \**********************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");
//Importing Line class from the vue-chartjs wrapper
 //Exporting this so it can be used in other components

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Line"],
  data: function data() {
    return {
      datacollection: {
        //Data to be represented on x-axis
        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August'],
        datasets: [{
          label: 'My First dataset',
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
          data: [46, 55, 59, 80, 81, 38, 65, 59, 80]
        }]
      },
      //Chart.js options that controls the appearance of the chart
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
    };
  },
  mounted: function mounted() {
    //renderChart function renders the chart with the datacollection and options object.
    this.renderChart(this.datacollection, this.options);
  }
});

/***/ })

}]);