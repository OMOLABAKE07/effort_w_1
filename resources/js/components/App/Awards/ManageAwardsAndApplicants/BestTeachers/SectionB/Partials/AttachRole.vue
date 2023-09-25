<template>
    <div class="row">
        <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12" v-if="has_permission('core.acl.user.manage.role')">
            <div class="card shadow">             
                <form @submit.prevent="attachRole">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-10 offset-1 mb-5">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">Name Filter</span>
                                    </div>
                                    <input type="text" v-model="search" class="form-control" />
                                </div>
                            </div>

                        </div>
                        <VuePerfectScrollbar class="scrollbar-container mb-3">

                            <div class="row mb-3" style="max-height:500px;">
                                <div class="col-md-6 col-6 mb-2" v-for="role in filteredRoles" :key="role.name">
                                    <div class="form-check-inline form-lab">
                                        <label class="form-check-label text-capitalize" :for="role.name">
                                            <input type="checkbox" v-model="role.status" :id="role.name" class="form-check-input">
                                                {{role.name}}
                                        </label>
                                    </div>
                                </div>  
                            </div>
                            
                        </VuePerfectScrollbar>                                                                             
                    </div>
                    <div class="d-block text-right card-footer">
                        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Attach Role </button>
                    </div>
                </form>             
            </div>
        </div>
        <div class="alert alert-danger" v-else>
        <p>You do not have permission for this</p>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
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
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        VuePerfectScrollbar,
    },
    props: {
        my_modal: Object,
        user_model: Object
    },

    data() {
        return {
            APloading: false,  
            search: '',
            roles: [],           
        }
    }, 
    
    methods: {
        closeMe() {
            this.my_modal.hide("attach-role");
        },
        getAllRoles(){
            this.APloading = true;
            axios
            .get(this.route("core.acl.user.roles", this.user_model.id))
            .then(res => {  
                if(res.data.status){
                    this.roles = res.data.data;
                }          
            })
            .catch(err => {
            }).finally(r => {
                this.APloading = false;
            })
        },
        attachRole(){
            this.APloading = true;
            axios({
            method: 'put',
            url: this.route("core.acl.user.role", this.user_model.id),
            data: this.roles,
            })
            .then((res) => {
                this.APloading = false;
                this.$emit("role-attached", );
                toastr.success("success ", res.data);
                this.my_modal.hide("attach-role");
            })
            .catch((err) => {
                this.APloading = false;
            });
        }
    },

    mounted(){
        this.getAllRoles()
    },

    computed:{
        filteredRoles(){
            return this.roles.filter( role =>{
                return  role.name.toLowerCase().match(this.search.toLowerCase());
            })
        }
    },
    

}
</script>

<style scoped>

</style>