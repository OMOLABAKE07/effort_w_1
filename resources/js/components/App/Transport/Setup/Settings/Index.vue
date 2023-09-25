<template>
  <div class="main-card mb-4 card" >    
    <div class="card-header">
          <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>Settings  &nbsp; <b-badge href="#" variant="info" id="payCategory" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'payCategory'"
              :placement="'right'"
              title="Payment Category"
              triggers="hover focus"
              :content="'Here, you can add and edit your payment category e.g staff ward, scholarship of your preference.'">
          </b-popover>
    </div>
    <div class="card-body">        
      <div class="row">        
            <div class="col-md-12 table-responsive">
              <table class="table table-sm table-striped table-bordered table-hover">
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="20%">Name</th>
                    <th width="35%">Description</th>
                    <th width="35%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(set, index) in settings" :key="set.id">
                    <td>{{index + 1}}</td>
                    <td>{{set.name}}</td>
                    <td>{{set.description}}</td>
                    <td>

                      <b-form-group>
                        <b-form-radio-group
                          v-model="set.value"
                          @change="chnageSettings()"
                          :options="JSON.parse(set.options)"
                          :name="set.name"
                          stacked
                        ></b-form-radio-group>
                      </b-form-group>
                  
                    </td>                    
                  </tr>                 
                </tbody>
              </table>
          </div>
      </div>
      
    </div>


  </div>
</template>

<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";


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

  },
  components: {   
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data(){
      return {
        Loading: false,
        settings: {},
      }
  },
  methods: {
    getBursarySettings(){
        this.Loading = true;
        this.$emit('loading', this.loading);
        axios
          .get(this.$route("bursary.settings"))
          .then(res => {
            this.settings = res.data;
          })
          .catch(err => {
            swal("Error", err.response.data.message, "error");
          })
          .finally(er => {
            this.Loading = false;
            this.$emit('loading', this.loading);
          });
    },
    chnageSettings(){
      this.Loading = true;
      let formData = new Form(this.settings)      
      formData.post("/bursary/settings/change")
      .then(({ data }) => {
        this.Loading = false;
        toastr["success"](this.getMessage("SuccessMessage"),"Success");
        this.getBursarySettings()
      })
      .catch((err) => {
        this.Loading = false;
        this.$swal("Error",err.response.data.message,"error");
      });
    },
    getData(data){
         this.$emit('loading', data);       
    },
  },
  mounted(){
      this.getBursarySettings()
  }
}
</script>

<style scoped>

</style>