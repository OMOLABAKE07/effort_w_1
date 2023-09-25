<template>
  <div class="main-card card">    
      <VueElementLoading :active="ACLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
          <form @submit.prevent="addClass" @keydown="form.onKeydown($event)">
                <div class="row">  
                    <div class="col-md-12 mb-3">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Division</span>
                        </div>
                        <select class="form-control custom-select" required v-model="form.division" name="division" :class="{ 'is-invalid': form.errors.has('division') }">
                            <option value="">-- choose --</option>
                            <option v-for="div in divisions" :key="div.id" :value="div.id">{{div.div_name}}</option>
                        </select>
                        <has-error :form="form" field="division"></has-error>
                        </div>
                    </div>

                    <div class="col-md-12 mb-5">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Class Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.name" name="name" :class="{ 'is-invalid': form.errors.has('name') }" required/>  
                        <has-error :form="form" field="name"></has-error>            
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <b-button variant="primary" type="submit" class="float-right">Save</b-button>
                        <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>          
                    </div>
                </div>
            </form>
      </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {
    subschid: '',
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
  },
  data: () => ({  
    ACLoading : false,
    divisions: {},
    form: new Form({
        division: '',
        name: '',       
    }),
  }),
  
  methods: {

    closeMe() {
      this.my_modal.hide(this.subschid+ "add-class");
    },

    getDivision(){
        this.ACLoading = true;
        axios
            .get(this.$route("academics.subschool.divisions", this.subschid))
            .then((res) => {
                this.divisions = res.data;           
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.ACLoading = false;
            });
      },
       addClass() {
          this.ACLoading = true
          this.form.post(this.$route("academics.subschool.class.create", this.subschid))
            .then(({ data }) => {
                this.ACLoading = false
                this.$emit('classUpdated');
                this.closeMe();
                toastr["success"](this.getMessage('SuccessMessage'), "Success");                
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.ACLoading = false
            })
        },



  },

  mounted: function() {
        this.getDivision()        
  }
};
</script>

<style scoped>
</style>
