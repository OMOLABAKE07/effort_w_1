<template>
  <div class="example">
    <apexchart height="350" type="bar" :options="chartOptions" :series="series"></apexchart>
    <div class="text-center">
      <!-- <button @click="updateChart" class="btn btn-primary">Update!</button> -->
    </div>
  </div>
</template>

<script>
  import VueApexCharts from 'vue-apexcharts'

  export default {
    name: 'staffChart',
    components: {
      'apexchart': VueApexCharts
    },
    props:{
      last_three_ses_term:Array,
    },
    data: function () {
      return {
        chartOptions: {
          plotOptions: {
            bar: {
              horizontal: false,
              endingShape: 'rounded',
              columnWidth: '55%',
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
            categories: 
            this.class,
          },
          yaxis: {
            title: {
              text: 'Student Scores'
            }
          },
          fill: {
            opacity: 1
          },
          tooltip: {
            y: {
              formatter: function (val) {
                return " " + val + " students"
              }
            }
          }
        },
        series: [{
          name: (typeof this.last_three_ses_term[2] === 'undefined')?'': this.last_three_ses_term[2].sesname+'-'+this.last_three_ses_term[2].term_name,
          data: [5,3,5,2,6,0,7]
        }, {
          name: (typeof this.last_three_ses_term[1] === 'undefined')?'': this.last_three_ses_term[1].sesname+'-'+this.last_three_ses_term[1].term_name,
          data: [5,3,5,2,6,0,7]
        }, {
          name: (typeof this.last_three_ses_term[0] === 'undefined')?'': this.last_three_ses_term[0].sesname+'-'+this.last_three_ses_term[0].term_name,
          data: [5,3,5,2,6,0,7]
        }],
      }
    },
    methods: {
      updateChart() {
        const max = 100;
        const min = 20;
        let newSeries = [];

        this.series.map((s) => {
          const data = s.data.map(() => {
            return Math.floor(Math.random() * (max - min + 1)) + min
          })
          newSeries.push({data})
        })

        this.series = newSeries
      },

      //  function to get all class count bar chart display
    getAdmitedClassCountAll(filters = null, url = false){
        this.Loading = true;
        let uri = url ? url : this.$route("app.admission.report.overview.studentPerformance");
        axios
            .post(uri, {})
            .then((res) => {     
                this.admClassCountAll = res.data;  
            })
            .catch((err) => {
    //             // swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },
    },
    mounted(){
      // console.log(this.last_three_ses_term);
    }
  }
</script>
