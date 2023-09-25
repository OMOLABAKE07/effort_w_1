<template>
  <div>
      <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" /> 
      <h4><b> {{pageData.sesTerm}} {{pageData.Class}} {{pageData.Payname}} </b></h4>
    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
        <thead>
            <th>Title</th>
            <th>No Of Students</th>
            <th>Projected Revenue</th>
        </thead>
        <tbody>
            <tr>
                <td>Total Registered Students</td>
                <td>{{pageData.totalReg}}</td>
                <td>{{pageData.totalRegAmt | toCurrency}}</td>
            </tr>
            <tr>
                <td>Total Paid</td>
                <td>{{pageData.sumFulPaid}}</td>
                <td>{{pageData.sumFulPaidAmt | toCurrency}}</td>
            </tr>
            <tr>
                <td>Total Installment Pay</td>
                <td>{{pageData.sumPartPaid}}</td>
                <td>{{pageData.sumPartPaidAmt | toCurrency}}</td>
            </tr>
            <tr>
                <td>Total Not Paid</td>
                <td>{{pageData.sumOwing}}</td>
                <td>{{pageData.sumOwingAmt | toCurrency}}</td>
            </tr>                     
        </tbody>
    </table>
    <div class="col-md-12">                
        <button  type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
    </div>  
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
export default {
     components:{
        VueElementLoading,
    },
  props: {
      filterdata: {},
      class_id: Number,
  },

  data () {
      return {
          Loading: false,
          filter: {
              paynameID: this.filterdata.paynameID,
              sessionTermID: this.filterdata.sessionTermID,
              classID: this.class_id
          },
          pageData: {}
      }
  },
methods: {
    getData(){
        this.Loading = true;
        axios
            .post(this.$route("bursary.class.overview"), this.filter)
            .then((res) => {
                this.pageData = res.data;  
            })
            .catch((err) => {
                // swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.Loading = false;
            });
    },
    closeMe() {
      this.$bvModal.hide("payview");
    },
},
filters: {
    toCurrency(value) {
    return Number(value).toLocaleString() ;
    },
},
 mounted: function() {
     this.getData()
 },
};
</script>

<style scoped>
</style>