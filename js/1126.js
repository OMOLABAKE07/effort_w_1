(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1126],{

/***/ "./resources/js/components/MiniPay/Admin/Bursary/PayOverview/yearChart.js":
/*!********************************************************************************!*\
  !*** ./resources/js/components/MiniPay/Admin/Bursary/PayOverview/yearChart.js ***!
  \********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Bar"],
  props: {
    selected_year: String
  },
  data: function data() {
    return {
      arrData: []
    };
  },
  mounted: function mounted() {
    this.getData();
  },
  methods: {
    getData: function getData() {
      var _this = this;

      this.Loading = true;
      axios.get('/bursary/overview/year/' + this.selected_year).then(function (res) {
        _this.arrData = res.data;
      })["catch"](function (err) {
        swal("Error", _this.getMessage('failedMessage'), "error");
      })["finally"](function () {
        _this.Loading = false;
      });
    }
  },
  watch: {
    arrData: function arrData() {
      this.renderChart({
        labels: ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
        datasets: [{
          label: 'Year ' + this.selected_year + ' Fee Distribution',
          backgroundColor: '#7db1179e',
          borderColor: '#658a1a',
          borderWidth: 1,
          hoverBackgroundColor: '#5e8019bf',
          hoverBorderColor: '#4b6516',
          borderCapStyle: 'round',
          data: this.arrData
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