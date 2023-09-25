import { Bar } from 'vue-chartjs'

export default {
    extends: Bar,
    props: {
        classReport: {}
    },
    watch: {
        classReport() {
            this.renderChart({
                labels: this.classReport.class,
                datasets: [{
                        label: 'Total Attendance',
                        //backgroundColor: 'rgb(0, 143, 251)',
                        backgroundColor: 'lightblue',
                        borderColor: 'rgb(0, 143, 251)',
                        borderWidth: 1,
                        hoverBackgroundColor: '#7097e1',
                        hoverBorderColor: '#7097e1',
                        borderCapStyle: 'round',
                        barPercentage: 0.7,
                        data: this.classReport.count
                    },
                ]
            }, {
                responsive: true,
                maintainAspectRatio: false,
                barValueSpacing: 30,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        },
                        gridLines: {
                            display: true
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            beginAtZero: true
                        },
                        gridLines: {
                            display: false
                        }
                    }]
                },
            })
        }


    }
}