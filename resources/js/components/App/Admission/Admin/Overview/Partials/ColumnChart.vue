<template>
  <div class="example">
    <apexchart height="350" type="bar" :options="chartOptions" :series="series"></apexchart>
    <!-- <div class="text-center">
      <button @click="updateChart" class="btn btn-primary">Update!</button>
    </div> -->
  </div>
</template>

<script>
  import VueApexCharts from 'vue-apexcharts'

  export default {
    props:{
      admClass: {}
    },
    name: 'ColumnExample',
    components: {
      'apexchart': VueApexCharts

    },
    data: function () {
      return {
        chartOptions: {
          plotOptions: {
            bar: {
              horizontal: false,
              endingShape: 'rounded',
              columnWidth: '20%',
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
            categories: [],
          },
          yaxis: {
            title: {
              text: 'No. of Students'
            }
          },
          fill: {
            opacity: 1
          },
          tooltip: {
            y: {
              formatter: function (val) {
                return val + " students"
              }
            }
          }
        },
        series: [{
          name: 'Male',
          data: []
        }, 
        {
          name: '',
          data: []
        },
        {
          name: 'Female',
          data: []
        }],
      }
    },
    methods: {
    //   updateChart() {
    //     const max = 100;
    //     const min = 20;
    //     let newSeries = [];

    //     this.series.map((s) => {
    //       const data = s.data.map(() => {
    //         return Math.floor(Math.random() * (max - min + 1)) + min
    //       })
    //       newSeries.push({data})
    //     })

    //     this.series = newSeries
    //   }
    },
    created(){
        if(this.admClass){
          this.series[0].data = this.admClass.male;
          this.series[2].data = this.admClass.female;
          this.chartOptions.xaxis.categories = this.admClass.class;
        }
    }
  }
</script>
