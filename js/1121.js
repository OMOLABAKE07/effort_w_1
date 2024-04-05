(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1121],{

/***/ "./resources/js/components/App/HomeWork/Report/Bar.js":
/*!************************************************************!*\
  !*** ./resources/js/components/App/HomeWork/Report/Bar.js ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Bar"],
  props: {
    classDistribution: {}
  },
  data: function data() {
    return {};
  },
  mounted: function mounted() {
    console.log(this.classDistribution);
  },
  watch: {
    classDistribution: function classDistribution() {
      this.renderChart({
        labels: this.classDistribution.class_distribution,
        datasets: [{
          label: 'No. of Participants',
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1,
          hoverBackgroundColor: 'rgba(54, 126, 235,0.4)',
          hoverBorderColor: 'rgba(54, 126, 235,1)',
          borderCapStyle: 'round',
          data: this.classDistribution.class_values
        }]
      }, {
        responsive: true,
        maintainAspectRatio: false
      });
    }
  }
});

/***/ })

}]);