import { Doughnut } from 'vue-chartjs'

export default {
    extends: Doughnut,
    props: {
        admClass: {}
    },
    mounted() {
        console.log(this.admClass)
    },
    watch: {
        admClass: function() {
            this.renderChart({
                labels: this.admClass.class,
                datasets: [{
                    data: this.admClass.enrol,
                    backgroundColor: [
                        '#8dace7',
                        '#71deb9',
                        '#ef869e',
                        '#3df26d',
                        '#f02eec',
                        '#8f1f1f',
                        '#27b09e',
                        '#1b518f',
                        '#545353',
                        '#f5debf'
                    ],
                    hoverBackgroundColor: [
                        '#7097e1',
                        '#4dd6a7',
                        '#eb6886',
                        '#37b859',
                        '#cc2fc9',
                        '#731f1f',
                        '#236e64',
                        '#183e6b',
                        '#171616',
                        '#deceb8'
                    ]
                }]
            }, { responsive: true, maintainAspectRatio: false })

        }
    }
}