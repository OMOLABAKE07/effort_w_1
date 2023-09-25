<template>
  <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />   
        <div class="table-responsive ">
            <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                <tbody>
                <tr>
                    <td><strong> Fee Type </strong></td>
                    <td v-for="sch in breakdown.schedule" :key="sch.id + 7"><strong>{{sch.paymentname.name}} </strong></td>
                </tr>    
                <tr>
                    <td><strong> Amount Due (NGN) </strong></td>
                    <td v-for="(due,i) in breakdown.due" :key="i + 6"><strong>{{due}} </strong> </td>
                </tr>
                <tr>
                    <td><strong> Amount Paid (NGN) </strong></td>
                    <td v-for="(tran, index) in breakdown.transaction" :key="index + 5"><strong>{{tran}} </strong> </td>
                </tr>
                <tr>
                    <td><strong> Balance (NGN) </strong></td>
                    <td v-for="(bal, index) in breakdown.balance" :key="index+ 6"><strong>{{bal}} </strong> </td> 
                </tr>        
                </tbody>
            </table>
        </div>
        <div class="d-block text-center card-footer">                
            <button  type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe" >Close</button>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
props:{
    paytype:String,
    studentID:String,
    sesTermID:Number,
    classDescID:Number,
},
components:{
    VueElementLoading,
},
data(){
    return{
        loading:false,
        breakdown:{},
    }
},
methods:{
    feeBreakdown(){
        this.loading = true;
        axios
        .post(this.$route('bursary.fee.breakdown'),{sesTermID:this.sesTermID, classDescID:this.classDescID, studentID:this.studentID, paytype:this.paytype })
        .then(res => {
            this.breakdown = res.data;
            this.loading = false;
        })
        .catch(err =>{
            swal("Error", "Unable to get stats", "error");
            this.loading = false;
        })
    },
    closeMe() {
        this.$bvModal.hide("pay-breakdown");
    },
},
mounted(){
    this.feeBreakdown();
}

}
</script>

<style scoped>

</style>