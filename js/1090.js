(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1090],{

/***/ "./resources/js/components/Agent/Dashboards/PM/chart1.js":
/*!***************************************************************!*\
  !*** ./resources/js/components/Agent/Dashboards/PM/chart1.js ***!
  \***************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Line"],
  props: {
    labels: {
      type: Array,
      "default": function _default() {
        return ['January', 'February', 'March', 'April', 'May', 'June', 'July'];
      }
    },
    datalabel: {
      type: String,
      "default": 'Downloads per Week'
    },
    chartdata: {
      type: Array,
      "default": function _default() {
        return [60, 55, 32, 10, 2, 12, 53];
      }
    }
  },
  data: function data() {
    return {
      gradient: null
    };
  },
  mounted: function mounted() {
    this.gradient = this.$refs.canvas.getContext('2d').createLinearGradient(55, 15, 55, 250);
    this.gradient.addColorStop(1, 'rgba(131, 88, 138, .2)');
    this.gradient.addColorStop(0, 'rgba(131, 88, 138, 1)');
    this.renderChart({
      labels: this.labels,
      datasets: [{
        label: this.datalabel,
        borderColor: '#83588a',
        borderWidth: 3,
        backgroundColor: this.gradient,
        data: this.chartdata
      }]
    }, {
      responsive: true,
      maintainAspectRatio: false
    });
  }
});

/***/ })

}]);