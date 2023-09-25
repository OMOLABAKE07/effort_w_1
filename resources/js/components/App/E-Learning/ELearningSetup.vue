<template>
  <div>
    <b-row>
      <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
      <b-col md="12">           

            <center>
                <b>Allow rating</b>    
                <br>
                <toggle-button
                    v-model="value"
                    :color="'var(--primary)'"                                        
                    :labels="{checked: 'YES', unchecked: 'NO'}"
                    @change="updateSettings($event)"/>
            </center> 

            <div class="col-md-12 mb-3 mt-3">
                <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>
            </div>        
                           
      </b-col>
    </b-row>
  </div>
</template>

<script>
  import {ToggleButton} from 'vue-js-toggle-button'
  import VueElementLoading from "vue-element-loading";
  import toastr from "toastr";

  export default {
    components: {
        ToggleButton,
        VueElementLoading,
    },

    data() {
      return {
          Loading: false,
          // settings: {},
          // rating:  true
      };
    },
    
    /////component props to be decleared by the parent component
    props: { 
      my_modal: Object,                 
      value: Boolean,
    },

    methods: {
        getSettings(){
              
        },

        updateSettings(event){
          axios.post("/learning/settings/update", {value: event.value})
                .then(({ data }) => {
                    this.Loading = false;
                    toastr["success"](this.getMessage("SuccessMessage"),"Success");
                    // this.closeMe();
                    this.$inertia.reload({
                      method: "get",
                      data: {},
                      preserveState: false,
                      preserveScroll: false,
                      only: []
                    });
                })
                .catch((err) => {
                    this.Loading = false;
                    this.$swal("Error",err.response.data.message,"error");
                });
        },
        closeMe() {
          this.my_modal.hide("setup");
        },
    },
     beforeCreate: function() {
                                    
   },
    mounted(){
      this.getSettings()
    }
  }
</script>
