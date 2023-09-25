import { Doughnut } from 'vue-chartjs'

export default {
    extends: Doughnut,
    props: {
        sessionTermID: String
    },
    data() {
        return {
            arrData: [],
            colors: []
        }
    },
    methods: {
        getData() {
            this.Loading = true;
            axios
                .get('/bursary/overview/term/' + this.sessionTermID)
                .then((res) => {
                    this.arrData = res.data;
                    for (let i = 0; i < this.arrData.payName.length; i++) {
                        this.colors.push('#' + (Math.random() * 0xFFFFFF << 0).toString(16).padStart(6, '0'))
                    }
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        }
    },
    mounted() {
        this.getData()
    },
    watch: {
        arrData: function() {
            this.renderChart({
                labels: this.arrData.payName,
                datasets: [{
                    data: this.arrData.payAmount,
                    backgroundColor: this.colors,
                    hoverBackgroundColor: this.colors
                }]
            }, {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: true,
                    labels: {
                        boxWidth: 10,
                        fontSize: 10
                    }
                },
                tooltips: {
                    // callbacks: {
                    //     label: function(tooltipItem, data) {
                    //         var label = data.datasets[tooltipItem.datasetIndex].label || '';

                    //         if (label) {
                    //             label += ': ';
                    //         }
                    //         label += Math.round(tooltipItem.yLabel * 100) / 100;
                    //         return label;
                    //     }
                    // }
                },
            })
        },
    }
}