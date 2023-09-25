import { Bar } from 'vue-chartjs'

export default {
    extends: Bar,
    props: {
        classDistribution: {}
    },
    data() {
        return {}
    },
    mounted() {
        console.log(this.classDistribution);
    },
    watch: {
        classDistribution() {
            this.renderChart({
                labels: this.classDistribution.class_distribution,
                datasets: [{
                    label: 'No. of Participants',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    hoverBackgroundColor: 'rgba(54, 126, 235,0.4)',
                    hoverBorderColor: 'rgba(54, 126, 235,1)',
                    borderCapStyle: 'round',
                    data: this.classDistribution.class_values
                }]
            }, { responsive: true, maintainAspectRatio: false })
        }
    }
}