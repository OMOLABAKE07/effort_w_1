(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1110],{

/***/ "./resources/js/components/App/Dashboards/BarChart.js":
/*!************************************************************!*\
  !*** ./resources/js/components/App/Dashboards/BarChart.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Bar"],
  props: {
    admClass: {}
  },
  mounted: function mounted() {
    this.renderChart({
      labels: this.admClass["class"],
      datasets: [{
        label: 'Male',
        //backgroundColor: 'rgb(0, 143, 251)',
        backgroundColor: 'lightblue',
        borderColor: 'rgb(0, 143, 251)',
        borderWidth: 1,
        hoverBackgroundColor: '#7097e1',
        hoverBorderColor: '#7097e1',
        borderCapStyle: 'round',
        barPercentage: 0.7,
        data: this.admClass.male
      }, {
        label: 'Female',
        //backgroundColor: 'rgb(254, 176, 25)',
        backgroundColor: '#FFDC70',
        borderColor: 'rgb(254, 176, 25)',
        borderWidth: 1,
        hoverBackgroundColor: '#F8CD46',
        hoverBorderColor: '#F8CD46',
        borderCapStyle: 'round',
        barPercentage: 0.7,
        data: this.admClass.female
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
  } // watch: {
  //     admClass() {
  //         this.renderChart({
  //             labels: this.admClass.class,
  //             datasets: [{
  //                     label: 'Male',
  //                     //backgroundColor: 'rgb(0, 143, 251)',
  //                     backgroundColor: 'lightblue',
  //                     borderColor: 'rgb(0, 143, 251)',
  //                     borderWidth: 1,
  //                     hoverBackgroundColor: '#7097e1',
  //                     hoverBorderColor: '#7097e1',
  //                     borderCapStyle: 'round',
  //                     barPercentage: 0.7,
  //                     data: this.admClass.male
  //                 },
  //                 {
  //                     label: 'Female',
  //                     //backgroundColor: 'rgb(254, 176, 25)',
  //                     backgroundColor: '#FFDC70',
  //                     borderColor: 'rgb(254, 176, 25)',
  //                     borderWidth: 1,
  //                     hoverBackgroundColor: '#F8CD46',
  //                     hoverBorderColor: '#F8CD46',
  //                     borderCapStyle: 'round',
  //                     barPercentage: 0.7,
  //                     data: this.admClass.female
  //                 }
  //             ]
  //         }, {
  //             responsive: true,
  //             maintainAspectRatio: false,
  //             barValueSpacing: 30,
  //             scales: {
  //                 yAxes: [{
  //                     ticks: {
  //                         beginAtZero: true
  //                     },
  //                     gridLines: {
  //                         display: true
  //                     }
  //                 }],
  //                 xAxes: [{
  //                     ticks: {
  //                         beginAtZero: true
  //                     },
  //                     gridLines: {
  //                         display: false
  //                     }
  //                 }]
  //             },
  //         })
  //     }
  // }

});

/***/ })

}]);