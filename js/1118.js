(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1118],{

/***/ "./resources/js/components/App/Dashboards/adminChart.js":
/*!**************************************************************!*\
  !*** ./resources/js/components/App/Dashboards/adminChart.js ***!
  \**************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Line"],
  data: function data() {
    return {
      paidData: [],
      oweData: [],
      result: Math.random(),
      selectedYear: new Date().getFullYear()
    };
  },
  mounted: function mounted() {
    this.getData();
  },
  methods: {
    getData: function getData() {
      var _this = this;

      this.Loading = true;
      axios.get('/bursary/dashboard/overview/year/' + this.selectedYear).then(function (res) {
        _this.paidData = res.data.paidData;
        _this.oweData = res.data.oweData;
        _this.result = Math.random();
      })["catch"](function (err) {//   swal("Error", this.getMessage('failedMessage'), "error");
      })["finally"](function () {
        _this.Loading = false;
      });
    }
  },
  watch: {
    result: function result() {
      this.renderChart({
        labels: ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
        datasets: [{
          label: 'Year ' + this.selectedYear + ' Payment Distribution',
          backgroundColor: '#7db117',
          borderColor: '#7db117',
          borderWidth: 1,
          hoverBackgroundColor: '#5a7e14',
          hoverBorderColor: '#5a7e14',
          borderCapStyle: 'round',
          data: this.paidData
        } // {
        //     label: 'Year ' + this.selectedYear + ' Owing Distribution',
        //     backgroundColor: '#dc3545',
        //     borderColor: '#dc3545',
        //     borderWidth: 1,
        //     hoverBackgroundColor: '#591118',
        //     hoverBorderColor: '#591118',
        //     borderCapStyle: 'round',
        //     data:  this.oweData
        // }
        ]
      }, {
        responsive: true,
        maintainAspectRatio: false
      });
    }
  }
});

/***/ })

}]);