<template>
  <div>
    <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
        <i class="pe-7s-info mr-2"/>Please rate this homework. The homework creator will not be notified of your rating.
    </div>   
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <div v-for="(cat,index) in rateCat" :key="index" >
      <center>
        <input type="hidden" v-model="cat.id"/> 
        <h6>{{cat.name}}</h6>
      <rate :length="5" :ratedesc="[ 'bad', 'Normal', 'Good', 'Very good','Excellent']" v-model="cat.rate"/></center> <br><br>
    </div>
    <div class="d-block text-right card-footer">                
      <button type="submit" class="btn btn-primary btn-sm  float-right" @click="saveRating">Rate</button>
      <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
    </div>  
  </div> 
</template>

<script>
import Vue from 'vue'
import rate from 'vue-rate'
import 'vue-rate/dist/vue-rate.css'
Vue.use(rate);
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

export default {
components:{
    VueElementLoading,
},
data() {
    return {
    loading:false,
    rateCat:{},

    }
},
props:{
  current_homework:Object,
},
methods:{

  //func to get rating categories
    getRatingCat(){
          this.loading = true;
          axios
          .get("/homework/rating/category/get")
          .then((res) => {
              this.rateCat = res.data;
              this.rateCat.forEach(cat => {
                Object.assign(cat,{rate:2})
              });
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      },

    // save student or staff rating for each homework
    saveRating(filters = null, url = false) {
          this.loading = true;
          axios({
              method: 'post',
              url: this.$route("homework.save.rating"),
              data: {
                  rateCat: this.rateCat, 
                  homework_id: this.current_homework.id,
              }            
          }) 
            .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                this.getMessage("SuccessMessage", ["homework rating"]),
                "Success"
                );
                this.$emit("rate-Created");
                this.closeMe();
            })
            .catch((err) => {
            // swal("Error", this.getMessage("fetchError", ['Live Classes']), "error");
            })
            .finally(() => {
            this.loading = false;
            });
            
        },

    closeMe() {
        this.$bvModal.hide("rate-homework");
    },
},
mounted(){
  this.getRatingCat();
},
}
</script>

<style scoped>
</style>