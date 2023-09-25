import { Line } from 'vue-chartjs'

export default {
    extends: Line,
    props: {
        lineChartData: {},
        labels : {}
    },
    data() {
        return {
            options: {
                legend: {
                    display: true
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                },
                responsive: true,
                maintainAspectRatio: false,
                lgas : {}
            },
        }
    },
    watch: {
        lineChartData() {
            this.renderChart({
                labels: this.lineChartData.labels,
                datasets: [{
                    label: 'Schools',
                    fill: false,
                    lineTension: 0.1,
                    backgroundColor: 'rgba(237, 15, 81, .2)',
                    borderColor: '#ed0f51',
                    borderCapStyle: 'round',
                    borderDash: [],
                    borderDashOffset: 0.0,
                    borderJoinStyle: 'miter',
                    pointBorderColor: '#ed0f51',
                    pointBackgroundColor: '#ffffff', 
                    pointBorderWidth: 2,
                    pointHoverRadius: 10,
                    pointHoverBackgroundColor: '#ed0f51',
                    pointHoverBorderColor: '#ed0f51',
                    pointHoverBorderWidth: 2,
                    pointRadius: 1,
                    pointHitRadius: 10,
                    data: this.lineChartData.data
                }]
            }, this.options)
        }
    },
    mounted () {
        this.lgas = this.lineChartData.labels;
    }
}