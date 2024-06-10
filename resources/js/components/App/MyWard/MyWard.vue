<template>
  <div>
      <div class="main-card mb-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
            <i class="pe-7s-users icon-gradient bg-primary mr-2"></i>My Wards  &nbsp; <b-badge href="#" variant="primary" id="ward" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'ward'"
                :placement="'right'"
                title="My Wards"
                triggers="hover focus"
                :content="' view all your wards here'">
            </b-popover>
        </div>
        <div class="card-body">
            <div class="row" v-if="wards.length > 0">
                <div class="col-md-12 col-lg-6 col-xl-3" v-for="(ward, index) in wards" :key="index">
                    <div class="card-shadow-primary card-border mb-3 ml-3 card">
                        <div class="dropdown-menu-header">
                            <div class="dropdown-menu-header-inner bg-dark">
                                <div class="menu-header-content">
                                    <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                                        <div class="avatar-icon"><img
                                            :src="ward.image"
                                            :alt="ward.fname"></div>
                                    </div>
                                    <div><h5 class="menu-header-title">{{ward.fullname}}</h5><h6 class="menu-header-subtitle">[{{ward.user_id}}]</h6></div>
                                    <div class="menu-header-btn-pane pt-1">
                                        <button class="btn-icon btn btn-primary btn-sm" @click="loginAs(ward.id)">Login As</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row" v-else>
                <div class="col-md-12 col-lg-6 col-xl-4" >
                    <div class="card-shadow-primary card-border mb-3 ml-3 card">
                        <div class="dropdown-menu-header">
                            <div class="dropdown-menu-header-inner bg-dark">
                                <div class="menu-header-content">
                                    <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                                    </div>
                                    <div><h5 class="menu-header-title">You have no ward in this School 👨‍👧‍👧</h5><h6 class="menu-header-subtitle"></h6></div>
                                    <div class="menu-header-btn-pane pt-1">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { Inertia } from '@inertiajs/inertia';
import Vue from 'vue';

export default {
components:{
    VueElementLoading,
},
data(){
    return{
        loading:false,
        wards:{},
    }
},
methods:{
    //get parent wards
    getWards(){
        this.loading = true;
        axios
        .get(this.$route("myward.get"))
        .then((res)=>{
            this.loading = false;
            this.wards = res.data;
            res.data.forEach(ward => {
                if(ward.mname == null){
                    Object.assign(ward, { fullname: ward.lname + '  ' + ward.fname   });
                }     else{
                    Object.assign(ward, { fullname: ward.lname + '  ' + ward.fname + '  ' + ward.mname   });
                } 
            });
        })
        .catch((err)=>{
            swal("Error", this.getMessage("failedMessage"), "error");
           this.loading = false; 
        })
    },
    loginAs(id){
       this.loading = true;
        axios
        .post(this.$route("myward.login.as", id))
        .then((res)=>{
            this.loading = false;
            eventBus.$emit('loginAsSuccess');
            location.assign(this.$route("home"));
        })
        .catch((err)=>{
            swal("Error", this.getMessage("failedMessage"), "error");
           this.loading = false; 
        }) 
    }
},
mounted(){
    this.getWards();
},
}
</script>

<style scoped>

</style>