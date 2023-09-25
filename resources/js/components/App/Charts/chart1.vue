<template>
  <div class="example">
    <VueElementLoading
      :active="!loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    
    <!-- <bar v-if="loading" :chartdata="chartdata" :options="chatoptions" /> -->
    <bar :options="chatoptions" />
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import bar from "./chart";
export default {
  components: {
    bar,
    VueElementLoading,
  },
  data() {
    return {
      loading: true,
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
      // chartdata: {
      //   labels: [],
      //   datasets: [
      //     {
      //       label: "CE",
      //       backgroundColor: "RGBA(37,0,191,0.32)",
      //       borderColor: "RGBA(37,0,191,1)",
      //       borderWidth: 1,
      //       hoverBackgroundColor: "RGBA(225,0,0,0.23)",
      //       hoverBorderColor: "RGBA(0,255,0,0.99)",
      //       borderCapStyle: "round",
      //       data: [63, 59, 80, 81, 56, 55, 40],
      //     },
      //     {
      //       label: "BECE",
      //       backgroundColor: "RGBA(0,254,0,0.32)",
      //       borderColor: "RGBA(0,254,0,1)",
      //       borderWidth: 1,
      //       hoverBackgroundColor: "RGBA(225,0,0,0.23)",
      //       hoverBorderColor: "RGBA(0,255,0,0.99)",
      //       borderCapStyle: "round",
      //       data: [63, 59, 80, 81, 56, 55, 40],
      //     },
      //   ],
      // },
    };
  },
  methods: {
    // getChatData() {
    //   this.loading = false;
    //   axios
    //     .get(route("api.get_analytics"))
    //     .then((res) => {
    //       this.chartdata.labels = res.data.data.LGA;
    //       this.chartdata.datasets[0].label = "MALE";
    //       this.chartdata.datasets[0].data = res.data.data.MALE;
    //       this.chartdata.datasets[1].label = "FEMALE";
    //       this.chartdata.datasets[1].data = res.data.data.FEMALE;
    //     })
    //     .catch((err) => {})
    //     .finally(() => {
    //       this.loading = true;
    //     });
    // },
  },
  mounted() {
    // this.getChatData();
  },
};
</script>
