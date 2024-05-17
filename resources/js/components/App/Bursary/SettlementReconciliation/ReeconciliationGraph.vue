<template>
  <div class="example">
    <div class="row">

    </div>


    <apexchart height="390" type="bar" :options="chartOptions" :series="series"></apexchart>


  </div>
</template>

<script>
import VueApexCharts from 'vue-apexcharts'

export default {
  name: 'ReconciliationGraph',
  components: {
    'apexchart': VueApexCharts

  },
  props: {
    chartData: Object

  },
  data: function () {
    return {
      chartOptions: {
        chart: {
          type: 'bar',
          height: 350
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'
          },
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['transparent']
        },
        xaxis: {
          categories: this.chartData.settlement_names,
        },
        yaxis: {
          title: {
            text: '(Amount) ₦'

          }
        },
        fill: {
          opacity: 1,
          // colors: ['#19DB83'],
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return "&#8358; " + val
            }
          }
        },

        colors: ['#1DE673', '#1976D2'],
      },
      series: [{
        name: 'Expected Amount(₦)',  // the name of what this bar represents
        data: this.chartData.expected_amount

      }, {

        name: 'Settled Amount(₦)', // the name of what this bar represents
        data: this.chartData.settled_amount
      }],
    }
  },
  methods: {



  },
  mounted() {
    // console.log(this.chartData.outstanding_amount, 234);
  }
}
</script>