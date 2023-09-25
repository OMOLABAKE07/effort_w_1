import { Bar } from 'vue-chartjs'

export default {
    extends: Bar,
    props: {
        chartData: {}
    },
    data() {
        return {
            options: {
                scales: {
                    xAxes: [{
                        stacked: true,
                        // gridLines: { display: true }
                    }],
                    yAxes: [{
                        stacked: true
                    }]
                },
                legend: { display: true },
                responsive: true,
                maintainAspectRatio: false
            },
        }
    },
    mounted() {

    },
    watch: {
        chartData() {
            this.renderChart({
                labels: this.chartData.labels,
                datasets: [{
                        label: 'Male',
                        backgroundColor: 'rgba(0, 227, 150, 0.2)',
                        borderColor: 'rgb(0, 227, 150)',
                        borderWidth: 1,
                        hoverBackgroundColor: 'rgba(0, 227, 125)',
                        hoverBorderColor: 'rgba(0, 227, 125)',
                        borderCapStyle: 'round',
                        barPercentage: 0.5,
                        barThickness: 9,
                        data: this.chartData.data1
                    },
                    {
                        label: 'Female',
                        backgroundColor: 'rgba(0, 143, 251, 0.2)',
                        borderColor: 'rgba(0, 143, 251)',
                        borderWidth: 1,
                        hoverBackgroundColor: 'rgba(37, 130, 217)',
                        hoverBorderColor: 'rgba(37, 130, 217)',
                        borderCapStyle: 'round',
                        barPercentage: 0.5,
                        barThickness: 9,
                        data: this.chartData.data2
                    }
                ]
            }, this.options)
        }
    },
}