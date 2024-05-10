<template>
  <div class="example">
    <apexchart
      height="370"
      type="bar"
      :options="chartOptions"
      :series="series"
    ></apexchart>
  </div>
</template>

  <script>
import VueApexCharts from "vue-apexcharts";
export default {
  name: "ReconciliationGraph",
  components: {
    apexchart: VueApexCharts,
  },
  props: {
    chartData: Object,
  },
  data: function () {
    return {
      chartOptions: {
        chart: {
          type: "bar",
          height: 350,
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: "55%",
            endingShape: "rounded",
          },
        },
        dataLabels: {
          enabled: false,
        },
        stroke: {
          show: true,
          width: 2,
          colors: ["transparent"],
        },
        xaxis: {
          categories: this.chartData.banks,
        },
        yaxis: {
          title: {
            text: "Settled Amount (₦)",
          },
        },
        fill: {
          opacity: 1,
          colors: ["#19DB83"], // Change the color of the bars here
          // colors: ['#5A67D8'] // Change the color of the bars here
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return "₦" + val;
            },
          },
        },
      },
      series: [
        {
          data: this.chartData.amount,
        },
        {},
      ],
    };
  },
  methods: {},
  mounted() {
    console.log(this.chartData);
  },
};
</script>
