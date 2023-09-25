<template>
    <div class="row">
        <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">             
                <form @submit.prevent="attachPermission">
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
                                <div class="col-md-4 mb-2" v-for="perm in filteredPerms" :key="perm.name">
                                    <div class="form-check-inline form-lab">
                                        <label class="form-check-label text-capitalize" :for="perm.name">
                                            <input type="checkbox" v-model="perm.status" :id="perm.name" class="form-check-input">
                                                {{perm.description}}
                                        </label>
                                    </div>
                                </div>  
                            </div>
                            
                        </VuePerfectScrollbar>                                                                             
                    </div>
                    <div class="d-block text-right card-footer">
                        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    </div>
                </form>             
            </div>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from 'vue-perfect-scrollbar';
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
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        VuePerfectScrollbar,
    },
    props: {
        my_modal: Object,
        permissions: Array,
        role_id: Number,
        user_id: String,
    },

    data() {
        return {
            APloading: false,  
            search: '',          
        }
    }, 
    
    methods: {
        closeMe() {
            this.my_modal.hide("Attach-Perm");
        },
        attachPermission(){
            this.APloading = true;
            let uri = this.user_id != undefined ? this.$route("app.attach.perm.touser", this.user_id) : this.$route("app.attach.perm.torole", this.role_id)
            axios({
            method: 'post',
            url: uri,
            data: this.permissions,
            })
            .then((res) => {
                this.APloading = false;
                toastr["success"](this.getMessage("SuccessMessage"),"Success");
                this.closeMe()
            })
            .catch((err) => {
                this.APloading = false;
                this.$swal("Error",  this.getMessage('failedMessage'), "error");
            });
        }
    },

    computed:{
        filteredPerms(){
            return this.permissions.filter( perm =>{
                return  perm.name.toLowerCase().match(this.search.toLowerCase());
            })
        }
    },
    

}
</script>

<style scoped>

</style>