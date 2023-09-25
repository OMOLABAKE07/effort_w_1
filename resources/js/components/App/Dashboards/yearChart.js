import { Bar } from 'vue-chartjs'

export default {
    extends: Bar,
    props: {
        selected_year: String
    },
    data() {
        return {
            arrData: []
        }
    },
    mounted() {
        this.getData();
    },
    methods: {
        getData() {
            this.Loading = true;
            axios
                .get('/bursary/overview/year/' + this.selected_year)
                .then((res) => {
                    this.arrData = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        }
    },
    watch: {
        arrData: function() {
            this.renderChart({
                labels: ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
                datasets: [{
                    label: 'Year ' + this.selected_year + ' Fee Distribution',
                    backgroundColor: '#7db1179e',
                    borderColor: '#658a1a',
                    borderWidth: 1,
                    hoverBackgroundColor: '#5e8019bf',
                    hoverBorderColor: '#4b6516',
                    borderCapStyle: 'round',
                    data: this.arrData
                }]
            }, { responsive: true, maintainAspectRatio: false })
        },
    }
}