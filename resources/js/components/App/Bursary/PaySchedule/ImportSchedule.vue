<template>
  <div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <form @submit.prevent="ImportSchedule">
        <div class="col-12  mb-3 justify-center">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Session</span>
                </div>
                <select class="form-control custom-select" v-model="selectedSesTerm" required>
                    <option value="">-- select session term --</option>
                    <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                </select>
            </div>
        </div>
        <div class="col-md-12">                
            <button type="submit" class="btn btn-primary btn-sm  float-right">Import</button>
            <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
        </div>
      </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
components:{
    VueElementLoading,
},
props:{
    sesterm:Array,
    selSesTerm:Number,
    payCat:Number,

},
data(){
return{
    selectedSesTerm:"",
    loading:false,
}
},
methods:{
    ImportSchedule(){
        this.loading = true;
        axios
        .post(this.$route("bursary.import.pay_schedule"), {Ses_term:this.selectedSesTerm, selSesTerm:this.selSesTerm, payCat:this.payCat})
        .then(res=>{
            toastr["success"](this.getMessage("SuccessMessage"), "Success");
            this.loading = false;
            this.$emit('sch-imported');
            this.closeMe();
        })
        .catch(err=>{
            this.loading = false;

        })
    },
    closeMe() {
        this.$bvModal.hide("import-modal");
    },
},
mounted(){
    // console.log(this.payCat);
}

}
</script>

<style scoped>

</style>