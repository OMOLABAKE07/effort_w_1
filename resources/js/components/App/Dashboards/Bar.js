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
                // tooltips: {
                //     callbacks: {
                //         label: function(tooltipItem, data) {
                //             var label = data.datasets[0].label || '';

                //             if (label) {
                //                 label += ': ';
                //             }
                //             label += Math.round(tooltipItem.yLabel * 100) / 100;
                //             return label;
                //         }
                //     }
                // },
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
                labels: this.chartData.class,
                datasets: [{
                        label: 'Payments',
                        backgroundColor: 'rgba(255, 206, 86, 1)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1,
                        hoverBackgroundColor: 'rgba(255, 206, 86, 0.2)',
                        hoverBorderColor: 'rgba(255, 206, 86)',
                        borderCapStyle: 'round',
                        // barPercentage: 0.5,
                        // barThickness: 9,
                        data: this.chartData.totalOwedAmount
                    },
                    {
                        label: 'Outstandings',
                        backgroundColor: 'rgba(108, 168, 47, 1)',
                        borderColor: 'rgba(108, 168, 47, 1)',
                        borderWidth: 1,
                        hoverBackgroundColor: 'rgba(108, 168, 47, 0.2)',
                        hoverBorderColor: 'rgba(108, 168, 47)',
                        borderCapStyle: 'round',
                        // barPercentage: 0.5,
                        // barThickness: 9,
                        data: this.chartData.totalPaidAmount
                    }
                ]
            }, this.options)
        }
    },
}