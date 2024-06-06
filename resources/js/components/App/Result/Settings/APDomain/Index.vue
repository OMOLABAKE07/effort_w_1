<template>
  <div>
        <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />    
    
    <div class="row" v-if="affectives.length != 0 && psychomotors.length != 0">
        <div class="col-md-6">
          <Affective :affectives="affectives"/>
        </div>
        <div class="col-md-6">
          <Psychomotor :psychomotors="psychomotors"/>
        </div>
    </div>

    <div class="alert alert-warning" v-else>
      <p>The affective and psychomotor domain keys are yet to be configured , click the <b>Sync Configuration</b> button below to synchronize the configuration.</p>
      <button class="btn btn-primary" @click="syncConfig">Sync Configuration</button>
    </div>  

  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import Affective from "./Affective.vue";
import Psychomotor from "./Psychomotor.vue";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";


export default {
   components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Affective,
    Psychomotor
  },
  data() {
    return {
      loading: false,
      affectives:{},
      psychomotors:{}
    };
  },
  methods: {
    getAffective(){
        this.loading = true;
        axios
        .get("/result/admin/get_affective")
        .then((res) => {
          this.affectives = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getPsychomotor(){
        this.loading = true;
        axios
        .get("/result/admin/get_psychomotor")
        .then((res) => {
          this.psychomotors = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    syncConfig (){
      this.loading = true;
        axios({
          method: 'get',
          url: this.$route("result.admin.setup.sync_setup"),        
        })   
        .then((res) => {
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
          this.loading  = false;
          this.getAffective()
          this.getPsychomotor()
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch configuration data", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    reloadData(){
      this.getAffective()
      this.getPsychomotor()
    }
  },
  created(){
    this.reloadData();
    eventBus.$on('psychomotorUpdated', ()=>{
        this.reloadData();
    });
    eventBus.$on('affectiveUpdated', ()=>{
        this.reloadData();
    });
  }

};
</script>

<style scoped>

</style>