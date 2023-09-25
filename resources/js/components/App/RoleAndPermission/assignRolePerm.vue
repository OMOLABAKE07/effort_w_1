<template>
    <div class="row" v-if="userHasPermission('setup.alc.index')">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header"><i class="header-icon pe-7s-key icon-gradient bg-plum-plate"></i>Manage User Permission/Role             
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-10 offset-1 mb-5">
                             <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Search User</span>
                                </div>
                                <input type="text" class="form-control" v-model="search" placeholder="Search Staff/Student/Parent" v-on:keyup.enter="searchUser()"/>
                                <div class="input-group-append">                                       
                                    <button class="btn btn-primary" type="button" @click="searchUser()">Search</button>
                                </div>
                            </div>
                        </div>  

                        <div class="col-md-12">
                            <div class="alert alert-info" v-if="users.length == 0">
                                You can manage your user roles/permissions by searching for the existing user name and attach permissions to it
                            </div>
                            <table class="table table-sm table-bordered table-hover" v-else>
                                <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="40%">Fullname</th>
                                    <th width="40%">Roles</th>
                                    <th width="10%">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(user, index) in users" :key="user.id">
                                    <td>{{index+1}}</td>
                                    <td>{{user.fullname}} - {{user.user_id}}</td> 
                                    <td>
                                        <div v-if="user.roles.length > 0">
                                            <small v-for="role in user.roles" :key="role.id">
                                                <b-badge  variant="secondary">{{role.display_name}}</b-badge> &nbsp;
                                            </small>    
                                        </div> 
                                        <div v-else>
                                            <small>
                                                <b-badge  variant="danger">NO ROLES</b-badge> &nbsp;
                                            </small>  
                                        </div>   
                                    </td>                           
                                    <td>
                                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                                <span slot="button-content">
                                                    <font-awesome-icon icon="th" />
                                                </span>
                                                <div>
                                                    <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    v-if="userHasPermission('setup.alc.permission.user.attach')"
                                                    @click="$bvModal.show('Attach-Perm'); SelectedUser(user); attachUserPerm(user.id)"
                                                    >
                                                    <i class="pe-7s-door-lock icon-gradient bg-grow-early mr-2"></i>
                                                    <span> Assign Direct Permission </span>
                                                    </button>

                                                    <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    v-if="userHasPermission('setup.alc.role.user.attach')"
                                                    @click="$bvModal.show('Attach-Role'); SelectedUser(user)"
                                                    >
                                                    <i class="pe-7s-key icon-gradient bg-night-sky mr-2"></i>
                                                    <span> Attach Role </span>
                                                    </button>

                                                    <button
                                                    type="button"
                                                    tabindex="0"
                                                    class="dropdown-item"
                                                    v-if="userHasPermission('setup.alc.permission.user.view')"
                                                    @click="$bvModal.show('View-Perm'); SelectedUser(user); viewUserPerm(user.id)"
                                                    >
                                                    <i class="pe-7s-look icon-gradient bg-primary mr-2"></i>
                                                    <span> View Direct Permissions </span>
                                                    </button>                                                    
                                                </div>
                                            </b-dropdown>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table> 
                        </div> 
                    </div>                    
                </div>
            </div>
        </div>

         <!-- Attach Permission modal  -->
        <b-modal id="Attach-Perm" hide-footer size="xl" v-if="userHasPermission('setup.alc.permission.user.attach')">
            <template v-slot:modal-title>Attach Permission to {{selected_user.fullname}} <b-badge href="#" variant="info" id="assignPermModalUser" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover :target="'assignPermModalUser'"
                          :placement="'right'"
                          title="Attach Permission"
                          triggers="hover focus"
                          :content="'Portal Admin can attach direct permissions to each role user.'">
                </b-popover>
            <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
            <attachPerm :my_modal="this.$bvModal" :permissions="attachPermissions" :key="APloading" :user_id="selected_user.id"/>        
        </b-modal>

        <!-- View Permission modal  -->
        <b-modal id="View-Perm" hide-footer size="md" v-if="userHasPermission('setup.alc.role.user.attach')">
            <template v-slot:modal-title>View Permissions attached to {{selected_user.fullname}} <b-badge href="#" variant="info" id="viewPermModalUser" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover :target="'viewPermModalUser'"
                          :placement="'right'"
                          title="View Permissions"
                          triggers="hover focus"
                          :content="'Portal Admin can view permissions that is attached to role user.'">
                </b-popover>
                <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
            <viewPerm :my_modal="this.$bvModal"  :permissions="permissions" :key="APloading"/>        
        </b-modal>

        <!-- Attach Role modal  -->
        <b-modal id="Attach-Role" hide-footer size="md" v-if="userHasPermission('setup.alc.permission.user.view')">
            <template v-slot:modal-title>Attach Role to {{selected_user.fullname}} <b-badge href="#" variant="info" id="attachRoleModal" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover :target="'attachRoleModal'"
                          :placement="'right'"
                          title="Attach Role"
                          triggers="hover focus"
                          :content="'Portal Admin can attach direct permissions to each role user.'">
                </b-popover>
            <attachRole :my_modal="this.$bvModal"  :user_id="selected_user.id" @roleAttached="searchUser"/>        
        </b-modal>


    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import attachPerm from "@/components/App/RoleAndPermission/attachPerm.vue";
import viewPerm from "@/components/App/RoleAndPermission/viewPerm.vue";
import attachRole from "@/components/App/RoleAndPermission/attachRole.vue";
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
        attachPerm,
        viewPerm,
        attachRole,
    },

    data() {
        return {
            loading: false,
            selected_user: Object,
              users:[],
            search : '' ,
            APloading: false,
            permissions: [],
            attachPermissions: [],
        }
    },    
    methods: {
        SelectedUser(data){
            this.selected_user = data
        },
        searchUser(){
             this.loading = true;
            axios({
            method: 'post',
            url: this.$route("app.search.user"),
            data: {search : this.search},
            })
            .then((res) => {
                this.loading = false;
                this.users = res.data;  
                 this.users.forEach(user=>{
                    if(user.mname == null){
                    Object.assign(user,{fullname: user.lname + '   ' + user.fname})
                    }else{
                    Object.assign(user,{fullname: user.lname + ' ' + user.fname + '  ' + user.mname })
                    }
                })            
            })
            .catch((err) => {
                this.loading = false;
                this.$swal("Error",  err.response.data.message, "error");
            });
        },
        viewUserPerm(id){
            this.APloading = true;
            axios
            .get(this.$route("app.user.permissions", id))
            .then(res => {            
                this.permissions = res.data;
                this.APloading = false;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data", "error");
                this.APloading = false;
            })
        },
        attachUserPerm(id){
            this.APloading = true;
            axios
            .get(this.$route("app.user.get.attach", id))
            .then(res => {            
                this.attachPermissions = res.data;
                this.attachPermissions.forEach(perm => {
                    if(perm.users.length > 0){
                        Object.assign(perm, {status: true})
                    } else {
                        Object.assign(perm, {status: false})
                    }
                });
                this.APloading = false;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data", "error");
                this.APloading = false;
            })
        }
    }

}
</script>

<style scoped>

</style>