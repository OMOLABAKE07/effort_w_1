import { Line  } from 'vue-chartjs'

export default {
    extends: Line ,
    data(){
        return {
          paidData: [],
          oweData: [],
          result: Math.random(),
          selectedYear: new Date().getFullYear(),
        }
      },
    mounted() {
        this.getData()
    },
    methods: {
        getData(){
          this.Loading = true;
          axios
              .get('/bursary/dashboard/overview/year/' + this.selectedYear)
              .then((res) => {
                  this.paidData = res.data.paidData;           
                  this.oweData = res.data.oweData;   
                  this.result = Math.random();        
              })
              .catch((err) => {
                //   swal("Error", this.getMessage('failedMessage'), "error");
              })
              .finally(() => {
                  this.Loading = false;
              });
        }
    },
    watch:{
        result:function() {
            this.renderChart({
                labels: ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
                datasets: [{
                    label: 'Year ' + this.selectedYear + ' Payment Distribution',
                    backgroundColor: '#7db117',
                    borderColor: '#7db117',
                    borderWidth: 1,
                    hoverBackgroundColor: '#5a7e14',
                    hoverBorderColor: '#5a7e14',
                    borderCapStyle: 'round',
                    data:  this.paidData
                },
                // {
                //     label: 'Year ' + this.selectedYear + ' Owing Distribution',
                //     backgroundColor: '#dc3545',
                //     borderColor: '#dc3545',
                //     borderWidth: 1,
                //     hoverBackgroundColor: '#591118',
                //     hoverBorderColor: '#591118',
                //     borderCapStyle: 'round',
                //     data:  this.oweData
                // }
                ],
            }, { responsive: true, maintainAspectRatio: false })
        },
    }
}

