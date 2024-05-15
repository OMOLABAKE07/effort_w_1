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
            // text: '$ (thousands)'
          }
        },
        fill: {
          opacity: 1,
          // colors: ['#19DB83'],
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return "$ " + val + " thousands"
            }
          }
        }
      },
      series: [{
        name: '', // the name of what this bar represents
        data: this.chartData.settled_amount

      }, {
        name: '',  // the name of what this bar represents
        data: this.chartData.outstanding_amount
      }],
    }
  },
  methods: {



  },
  mounted() {
    console.log(this.chartData, 234);
  }
}
</script>