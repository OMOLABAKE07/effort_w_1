<template>
    <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
            <i class="pe-7s-info"/>Please rate this class. Your Teacher will not be notified of your rating.
        </div> 
        <div v-for="(cat,index) in rateCat" :key="index" >
        <center>
            <input type="hidden" v-model="cat.id"/> 
            <h5>{{cat.name}}</h5>
        <rate :length="5" :ratedesc="[ 'bad', 'Normal', 'Good', 'Very good','Excellent']" v-model="cat.rate"/></center> <br><br>
        </div>
        <div class="d-block text-right card-footer">                
        <button type="submit" class="btn btn-primary btn-sm  float-right" @click="saveRating">Rate</button>
        <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
        </div>  
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Vue from 'vue'
import rate from 'vue-rate'
import 'vue-rate/dist/vue-rate.css'
Vue.use(rate);
export default {
    components: {
        VueElementLoading,
    },
data() {
    return {
        rateCat:{},
        loading: false
    }
},
props:{
  lesson: Object,
},
methods:{

  //func to get rating categories
    getRatingCat(){
          this.loading = true;
          axios
          .get("/recorded/rating/get")
          .then((res) => {
              this.rateCat = res.data;
              this.rateCat.forEach(cat => {
                Object.assign(cat,{ rate : 0 })
                
              });
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      },

    // save student rating
        saveRating() {       
              this.loading = true;              
              axios({
                  method: 'post',
                  url: this.$route("recorded.save.rate"),
                  data: {
                      rateCat: this.rateCat, 
                      lsid: this.lesson.lsid
                  }         
              }) 
                  .then((res) => {
                        this.closeMe()  
                        this.$emit("lessonRated");                 
                  })
                  .catch((err) => {
                        swal("Error", err.response.data.message, "error");
                  })
                  .finally(() => {
                        this.loading = false;
                  });
            
        },

    closeMe() {
        this.$bvModal.hide("rate-lesson");
    },
},
mounted(){
  this.getRatingCat();
},
}
</script>

<style scoped>
</style>