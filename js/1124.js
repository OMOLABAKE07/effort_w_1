(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1124],{

/***/ "./resources/js/components/MiniPay/Admin/Bursary/PayOverview/Bar.js":
/*!**************************************************************************!*\
  !*** ./resources/js/components/MiniPay/Admin/Bursary/PayOverview/Bar.js ***!
  \**************************************************************************/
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
        // tooltips: {
        //     callbacks: {
        //         label: function(tooltipItem, data) {
        //             var label = data.datasets[0].label || '';
        //             if (label) {
        //                 label += ': ';
        //             }
        //             label += Math.round(tooltipItem.yLabel * 100) / 100;
        //             return label;
        //         }
        //     }
        // },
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
        labels: this.chartData["class"],
        datasets: [{
          label: 'Payments',
          backgroundColor: 'rgba(255, 206, 86, 1)',
          borderColor: 'rgba(255, 206, 86, 1)',
          borderWidth: 1,
          hoverBackgroundColor: 'rgba(255, 206, 86, 0.2)',
          hoverBorderColor: 'rgba(255, 206, 86)',
          borderCapStyle: 'round',
          // barPercentage: 0.5,
          // barThickness: 9,
          data: this.chartData.payments
        }, {
          label: 'Outstandings',
          backgroundColor: 'rgba(108, 168, 47, 1)',
          borderColor: 'rgba(108, 168, 47, 1)',
          borderWidth: 1,
          hoverBackgroundColor: 'rgba(108, 168, 47, 0.2)',
          hoverBorderColor: 'rgba(108, 168, 47)',
          borderCapStyle: 'round',
          // barPercentage: 0.5,
          // barThickness: 9,
          data: this.chartData.debtors
        }]
      }, this.options);
    }
  }
});

/***/ })

}]);