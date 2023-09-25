<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="changeColor">
      <div class="card-body">
        <div class="row">
      
            <div class="col-sm-12">
                <CustomColorPicker :user="user" v-on:selectedTenantColorSide="getSelectedColorSide($event)"  v-on:selectedTenantColorHead="getSelectedColorHead($event)" v-on:selectedTenantColorBody="getSelectedColorBody($event)"/>
            </div>

        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>

<script>
import Vue from 'vue'
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import CustomColorPicker from "@/AgentLayouts/Components/CustomColorPicker.vue";


  export default {
   components: {
    VueElementLoading,
    CustomColorPicker
  },
     data() {
            return {              
                 loading: false,          
                 sidecolor: '',  
                 headcolor: '',  
                 bodycolor: '',  
            }
        },
    
    /////component props to be decleared by the parent component
    props: {
    my_modal: Object,
    user: Object,
    type: String,
    userPage: String
  },

    methods: {
         /////function to get selected color
        getSelectedColorSide(data) {
        this.sidecolor = data;
        },
        getSelectedColorHead(data) {
        this.headcolor = data;
        },
        getSelectedColorBody(data) {
        this.bodycolor = data;
        },
        closeMe() {
            this.my_modal.hide("change-color");
        },
        changeColor() {
            this.loading = true;
            let data = new FormData();
            data.append("headcolor", this.headcolor);
            data.append("sidecolor", this.sidecolor);
            data.append("bodycolor", this.bodycolor);
            data.append("type", this.type);

            ///use axios to send post rerquest
                axios({
                method: 'post',
                url: this.$route("agent.agent.savecolor", this.user.id),
                data: data,
                })
                .then((response) => {
                    //handle success
                    this.loading = false;
                    if(this.userPage == 'profile'){
                        ////if the change is done for the logged in user reload the page
                        this.loading = true;
                        location.reload();                        
                    } else {
                        this.$swal("Success", 'Action Successful', "success");
                        this.$inertia.reload({
                        method: "get",
                        data: {},
                        preserveState: false,
                        preserveScroll: false,
                        only: []
                        });
                    }
                })
                .catch((response) => {
                    //handle error
                    this.loading = false;
                    this.$swal("Error", "No changes happened", "error");
                });
            }, 
    }
  }
</script>
