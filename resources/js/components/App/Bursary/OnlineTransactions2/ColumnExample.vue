<template>
    <div class="example">
        <apexchart type="line" height="370" :options="chartOptions" :series="series"></apexchart>
        <div class="text-center">
            <!-- <button @click="updateChart" class="btn btn-primary">Update!</button> -->
        </div>
    </div>
</template>

<script>
import VueApexCharts from 'vue-apexcharts'

export default {
    name: 'ColumnExample',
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
                    height: 350,
                    type: 'line',
                    zoom: {
                        enabled: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'straight',
                    colors: ['#26EB69'], // Set the color to green
                    width: 5 // Adjust the width of the line if needed
                },
                title: {
                    text: '',
                    align: 'left'
                },
                grid: {
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },

                xaxis: {
                    categories: this.chartData.days_title,
                },
                yaxis: {
                    title: {
                        text: 'Total Amount'
                    }
                },

            },
            series: [{
                name: "Total Transactions",
                data: this.chartData.total_amount
            }],
        }
    },
    methods: {
        // updateChart() {
        //     const max = 100;
        //     const min = 20;
        //     let newSeries = [];

        //     this.series.map((s) => {
        //         const data = s.data.map(() => {
        //             return Math.floor(Math.random() * (max - min + 1)) + min
        //         })
        //         newSeries.push({ data })
        //     })

        //     this.series = newSeries
        // },

        //  function to get all class count bar chart display
        // getAdmitedClassCountAll(filters = null, url = false){
        //     this.Loading = true;
        //     let uri = url ? url : this.$route("app.admission.report.overview.dashboard");
        //     axios
        //         .post(uri, {})
        //         .then((res) => {     
        //             this.admClassCountAll = res.data;  
        //             console.log(this.admClassCountAll,3333);    
        //         })
        //         .catch((err) => {
        //             // swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
        //         })
        //         .finally(() => {
        //             this.Loading = false;
        //         });
        // },
    },
    mounted() {
        console.log(this.chartData)
    }
}
</script>
