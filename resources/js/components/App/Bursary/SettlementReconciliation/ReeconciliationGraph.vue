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
          categories: ['School Fees', 'Acceptance Fee', 'App Fee', 'Transport Fee', 'PTA Fee', 'Hostel Fee', 'Library Fee'],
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
        data: [44, 55, 57, 56, 61, 58, 63]
      }, {
        name: '',  // the name of what this bar represents
        data: [35, 41, 36, 26, 45, 48, 52]
      }],
    }
  },
  methods: {



  },
  mounted() {
  }
}
</script>