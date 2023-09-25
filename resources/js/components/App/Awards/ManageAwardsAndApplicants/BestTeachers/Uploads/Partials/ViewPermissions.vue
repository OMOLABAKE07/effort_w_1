<template>
    <div class="row">
        <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">             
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
                    <VuePerfectScrollbar class="scrollbar-container mb-3" v-if="filteredPerms.length > 0">
                        <div class="row mb-3" style="max-height:500px;">
                            <div class="col-md-12 mb-3">
                                <ul class="list-group mb-3">
                                    <li class="list-group-item"  v-for="(perm, index) in filteredPerms" :key="index"><div class="mb-2 mr-2 badge badge-dot badge-dot-md badge-primary">Primary</div>  &nbsp; <b>{{perm.description}}</b></li>                                        
                                </ul>
                            </div>  
                        </div>                                                                                 
                    </VuePerfectScrollbar> 
                    <div class="alert alert-info" v-else>
                        No Record    
                    </div>                                                                            
                </div>
                <div class="d-block text-right card-footer">
                    <button type="button" class="mr-2 btn btn-secondary btn-sm" @click="closeMe">Close</button>
                </div>            
            </div>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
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
        model: Object,
    },

    data() {
        return {
            APloading: false,  
            search: '', 
            permissions: []         
        }
    }, 
    
    methods: {
        closeMe() {
            this.my_modal.hide("View-Perm");
        },
        getRolePermission(){
             this.APloading = true;
            axios
            .get(this.route("core.acl.role.permissions", {role_id: this.model.id}))
            .then(res => {   
                if(res.data.status) {
                    this.permissions = res.data.data;
                }        
                this.APloading = false;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data", "error");
                this.APloading = false;
            });
        }
    },
    mounted(){
        this.getRolePermission();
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