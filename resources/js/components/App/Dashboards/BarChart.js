import { Bar } from 'vue-chartjs'

export default {
    extends: Bar,
    props: {
        admClass: {}
    },
    mounted() {
        this.renderChart({
            labels: this.admClass.class,
            datasets: [{
                    label: 'Male',
                    //backgroundColor: 'rgb(0, 143, 251)',
                    backgroundColor: 'lightblue',
                    borderColor: 'rgb(0, 143, 251)',
                    borderWidth: 1,
                    hoverBackgroundColor: '#7097e1',
                    hoverBorderColor: '#7097e1',
                    borderCapStyle: 'round',
                    barPercentage: 0.7,
                    data: this.admClass.male
                },
                {
                    label: 'Female',
                    //backgroundColor: 'rgb(254, 176, 25)',
                    backgroundColor: '#FFDC70',
                    borderColor: 'rgb(254, 176, 25)',
                    borderWidth: 1,
                    hoverBackgroundColor: '#F8CD46',
                    hoverBorderColor: '#F8CD46',
                    borderCapStyle: 'round',
                    barPercentage: 0.7,
                    data: this.admClass.female
                }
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
    // watch: {
    //     admClass() {
    //         this.renderChart({
    //             labels: this.admClass.class,
    //             datasets: [{
    //                     label: 'Male',
    //                     //backgroundColor: 'rgb(0, 143, 251)',
    //                     backgroundColor: 'lightblue',
    //                     borderColor: 'rgb(0, 143, 251)',
    //                     borderWidth: 1,
    //                     hoverBackgroundColor: '#7097e1',
    //                     hoverBorderColor: '#7097e1',
    //                     borderCapStyle: 'round',
    //                     barPercentage: 0.7,
    //                     data: this.admClass.male
    //                 },
    //                 {
    //                     label: 'Female',
    //                     //backgroundColor: 'rgb(254, 176, 25)',
    //                     backgroundColor: '#FFDC70',
    //                     borderColor: 'rgb(254, 176, 25)',
    //                     borderWidth: 1,
    //                     hoverBackgroundColor: '#F8CD46',
    //                     hoverBorderColor: '#F8CD46',
    //                     borderCapStyle: 'round',
    //                     barPercentage: 0.7,
    //                     data: this.admClass.female
    //                 }
    //             ]
    //         }, {
    //             responsive: true,
    //             maintainAspectRatio: false,
    //             barValueSpacing: 30,
    //             scales: {
    //                 yAxes: [{
    //                     ticks: {
    //                         beginAtZero: true
    //                     },
    //                     gridLines: {
    //                         display: true
    //                     }
    //                 }],
    //                 xAxes: [{
    //                     ticks: {
    //                         beginAtZero: true
    //                     },
    //                     gridLines: {
    //                         display: false
    //                     }
    //                 }]
    //             },
    //         })
    //     }


    // }
}