<template>
  <div>
    <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
          />
    <div class="card">
        <!-- <div class="card-header">
            <div class="text-right">
              <select class="form-control form-select" id="chart-select">
                <option value="">--Select--</option>
              </select>
            </div>
        </div> -->
        <div class="card-body">
            <!-- <DoughNut :labels="this.doughNutPrimary.labels" :datasets="this.doughNutPrimary.datasets" :key="chatComponentKey"/> -->
            <BarChat height="170" :chartdata="chartdata"  :options="chatoptions"/>
        </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import DoughNut from "../Charts/Doughnut2";
import BarChat from '../Charts/chart';
import {ToggleButton} from 'vue-js-toggle-button';
export default {
  components: {
    VueElementLoading,
    // DoughNut,
    BarChat,
    ToggleButton
  },
  data: () => ({
    filters:{},
    analytics_data:{},
    school_analytics_data:{},
    loading: false,
    school_category: '',
    localGovt: {},
    // doughNutPrimary:{
    //   labels: ['Student', 'Teachers'],
    //   datasets: [{
    //     data: [0, 0],
    //     backgroundColor: [
    //       '#8dace7',
    //       '#ef869e'
    //     ],
    //     hoverBackgroundColor: [
    //       '#7097e1',
    //       '#eb6886'
    //     ]
    //   }]
    // },
    chatComponentKey: 0,
    chatoptions: {
        layout: {
          padding: {
            left: 0,
            right: 8,
            top: 0,
            bottom: 0,
          },
        },
        scales: {
          yAxes: [
            {
              ticks: {
                display: true,
                beginAtZero: true,
              },
              gridLines: {
                display: true,
              },
            },
          ],
          xAxes: [
            {
              ticks: {
                display: true,
              },
              gridLines: {
                display: true,
              },
            },
          ],
        },
        legend: {
          display: true,
        },
        responsive: true,
        maintainAspectRatio: true,
    },
    chartdata: {
        labels: ['UBA', 'FCMB', 'GTBANK', 'EcoBANK', 'First Bank', 'Union Bank', 'ZenithBank'],
        datasets: [
          {
            label: "Settlements",
            backgroundColor: "rgba(78, 40, 145, 0.8)",
            borderColor: "rgba(149, 40, 145, 0.8)",
            borderWidth: 1,
            hoverBackgroundColor: "rgba(238, 152, 46, 0.8)",
            hoverBorderColor: "rgba(180, 117, 40, 0.8)",
            borderCapStyle: "round",
            data: [200, 1000, 800, 900, 100, 500, 190],
          },
        ],
      },
  }),

  methods: {
    // fetchMoestLgas() {
    //   axios.get(this.route('api.get_moest_lga')).then((res) => {
    //     this.localGovt = res.data
    //   });
    // },
    // getClassStudentRatio(school_category=null){

    //    if(school_category != null){
    //     if(school_category == true){
    //       this.filters.school_category = 'public';
    //     }else{
    //       this.filters.school_category = 'private';
    //     }
    //   }
    //   // console.log(this.filters)
    //   this.loading = true;
    //   axios
    //     .get(route("core.analytics.state_wide.student_class_registration", this.filters))
    //     .then((res) => {

    //       this.chartdata.labels = res.data.label;
    //       this.chartdata.datasets[0].label = "Students";
    //       this.chartdata.datasets[0].data = res.data.total;

    //     })
    //     .catch((err) => {

    //     })
    //     .finally(() => {
    //       this.loading = false;
    //       this.chatComponentKey += 1;
    //     });
    // },

  },
  mounted() {
    // this.getClassStudentRatio();
    // this.fetchMoestLgas();
  },
};
</script>

<style>
  .widget-chart{
    padding: 1rem !important;
  }
  #chart-select{
    /* width: 43% !important; */
    margin-left: 10%;
    display: inline;
}
</style>
