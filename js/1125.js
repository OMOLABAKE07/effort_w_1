(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[1125],{

/***/ "./resources/js/components/MiniPay/Admin/Bursary/PayOverview/SessionChart.js":
/*!***********************************************************************************!*\
  !*** ./resources/js/components/MiniPay/Admin/Bursary/PayOverview/SessionChart.js ***!
  \***********************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vue_chartjs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vue-chartjs */ "./node_modules/vue-chartjs/es/index.js");

/* harmony default export */ __webpack_exports__["default"] = ({
  "extends": vue_chartjs__WEBPACK_IMPORTED_MODULE_0__["Doughnut"],
  props: {
    sessionTermID: String
  },
  data: function data() {
    return {
      arrData: [],
      colors: []
    };
  },
  methods: {
    getData: function getData() {
      var _this = this;

      this.Loading = true;
      axios.get('/bursary/overview/term/' + this.sessionTermID).then(function (res) {
        _this.arrData = res.data;

        for (var i = 0; i < _this.arrData.payName.length; i++) {
          _this.colors.push('#' + (Math.random() * 0xFFFFFF << 0).toString(16).padStart(6, '0'));
        }
      })["catch"](function (err) {
        swal("Error", _this.getMessage('failedMessage'), "error");
      })["finally"](function () {
        _this.Loading = false;
      });
    }
  },
  mounted: function mounted() {
    this.getData();
  },
  watch: {
    arrData: function arrData() {
      this.renderChart({
        labels: this.arrData.payName,
        datasets: [{
          data: this.arrData.payAmount,
          backgroundColor: this.colors,
          hoverBackgroundColor: this.colors
        }]
      }, {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
          display: true,
          labels: {
            boxWidth: 10,
            fontSize: 10
          }
        },
        tooltips: {// callbacks: {
          //     label: function(tooltipItem, data) {
          //         var label = data.datasets[tooltipItem.datasetIndex].label || '';
          //         if (label) {
          //             label += ': ';
          //         }
          //         label += Math.round(tooltipItem.yLabel * 100) / 100;
          //         return label;
          //     }
          // }
        }
      });
    }
  }
});

/***/ })

}]);