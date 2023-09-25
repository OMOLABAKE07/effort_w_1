<template>
    <div>
        <div class="row">
            <div class="col-md-4">
              <div class="card mb-3 widget-chart widget-chart2 bg-vicious-stance text-left">
                  <div class="widget-chart-content text-white">
                      <div class="widget-chart-flex">
                          <div class="widget-title">
                            <span>Total Reg. Students</span>
                            <span class="widget-numbers text-warning">{{statistics.all_registered}}</span>
                          </div>
                          <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid white">
                            <span>Male:<span class="ml-3 text-right" style="color: #6dfcb2; font-weight:500; font-size: 16px">{{statistics.male_registered}}</span></span><br>
                            <span>Female:<span class="ml-3 text-right" style="color: #6dfcb2; font-weight:500;  font-size: 16px">{{statistics.female_registered}}</span></span>
                          </div>
                      </div>
                  </div>
              </div>
            </div>
            <div class="col-md-8">
              <div class="card mb-3 widget-chart widget-chart2 bg-slick-carbon text-left">
                  <div class="widget-chart-content text-white">
                      <div class="widget-chart-flex">
                          <div class="widget-title">
                            <span>Bursary Pay Category</span>
                            <span class="widget-numbers text-danger">{{statistics.bursary_pay.length}}</span>
                          </div>
                          <div class="widget-subtitle opacity-7 pl-3 row" style="border-left: 1px solid white">
                            <span class="col-6" v-for="(pay_cat, index) in payCategories" :key="pay_cat.id" style="text-transform: capitalize">
                                {{pay_cat.name}}:<span class="ml-3 text-right" style="color: #b2fc21; font-weight:500; font-size: 16px">{{statistics.bursary_pay | bursaryTotal(pay_cat.id)}}</span>
                            </span>
                          </div>
                      </div>
                  </div>
              </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    props :{
        statistics: {
            type: Object
        }
    },
    data: function () {
        return {
          payCategories: {},
        }
    },
    filters : { 
        bursaryTotal(bursary, id){     
          var bursCount =   bursary.filter(burs=>{
                return burs.id==id
            }) 
            return bursCount.length;
        }
    },
    methods: {
        //  method to get pay categories
        getPayCategories(){
            axios
            .get(this.$route("bursary.get.all-pay-category"))
            .then(res => {            
                this.payCategories = res.data;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data", "error");
            })
        },
    },
    created() {
        this.getPayCategories();
    },
}
</script>
<style scoped>
  .widget-chart {
    text-align: center;
    padding: 1.5rem !important;
    position: relative;
  }
  .widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 400 !important;
  }

  .widget-chart2 .widget-chart-flex .widget-title{
    font-size: 1.25rem !important;
  }

  .widget-chart2 .widget-chart-flex .widget-subtitle{
    font-size: 1.0rem !important;
    line-height: 1.75;
  }  

  .widget-chart .widget-numbers {
    font-weight: 700 !important;
    font-size: 2.5rem !important;
    display: block;
    line-height: 1;
    margin: 1rem auto;
  }
</style>