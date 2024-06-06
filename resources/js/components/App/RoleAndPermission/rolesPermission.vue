<template>
    <div class="row" v-if="userHasPermission('setup.alc.index')">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header"><i class="header-icon pe-7s-config icon-gradient bg-primary"></i>Roles
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn" v-if="userHasPermission('setup.alc.role.create')">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                            <font-awesome-icon icon="th" />
                        </span>
                        <div>
                            <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="$bvModal.show('Add-Role')"
                            >
                            <i class="pe-7s-airplay icon-gradient bg-grow-early mr-2"></i>
                            <span> Add New Role </span>
                            </button>
                            <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="defaultRolePerm()"
                            >
                            <i class="pe-7s-refresh icon-gradient bg-primary mr-2"></i>
                            <span> Sync Default Permission </span>
                            </button>
                        </div>
                    </b-dropdown>
                </div>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-bordered table-hover">
                        <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Role</th>
                            <th width="50%">Description</th>
                            <th width="10%">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(role, index) in roles" :key="role.id">
                            <td>{{index+1}}</td>
                            <td>
                                {{role.display_name}} 
                                <small v-if="role.is_sys == 'yes'">
                                    <b-badge  variant="focus">SYS</b-badge> &nbsp;
                                </small>
                            </td>                            
                            <td>{{role.description}}</td>  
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
                                            v-if="userHasPermission('setup.alc.permission.attach')"
                                            @click="$bvModal.show('Attach-Perm'); SelectedRole(role); attachRolePerm(role.id)"
                                            >
                                            <i class="pe-7s-door-lock icon-gradient bg-grow-early mr-2"></i>
                                            <span> Attach Permission </span>
                                            </button>

                                            <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            v-if="userHasPermission('setup.alc.permission.view')"
                                            @click="$bvModal.show('View-Perm'); SelectedRole(role); viewRolePerm(role.id)"
                                            >
                                            <i class="pe-7s-look icon-gradient bg-primary mr-2"></i>
                                            <span> View Permissions </span>
                                            </button>

                                            <!-- <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            v-if="role.is_sys == 'no'"
                                            @click="$bvModal.show('Delete-Role'); SelectedRole(role)"
                                            >
                                            <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                            <span> Delete Role </span>
                                            </button> -->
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

        <!-- Manage class modal  -->
        <b-modal id="Add-Role" hide-footer size="md" v-if="userHasPermission('setup.alc.role.create')">
            <template v-slot:modal-title>Add New Role <b-badge href="#" variant="primary" id="addNewRoleModal" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover :target="'addNewRoleModal'"
                          :placement="'right'"
                          title="Add New Role"
                          triggers="hover focus"
                          :content="'Admin can add new role and description to the existing roles of their preference then click on save button.'">
                </b-popover>
            <addRole :my_modal="this.$bvModal"  @roleCreated="getAllRoles"/>        
        </b-modal>

        <!-- Attach Permission modal  -->
        <b-modal id="Attach-Perm" hide-footer size="xl">
            <template v-slot:modal-title>Attach Permission to {{selected_role.display_name}} Role <b-badge href="#" variant="primary" id="attachPermModal" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover :target="'attachPermModal'"
                          :placement="'right'"
                          title="Attach Permission"
                          triggers="hover focus"
                          :content="'Portal Admin can attach direct permissions to each role user.'">
                </b-popover>
                <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
            <attachPerm :my_modal="this.$bvModal" :permissions="attachPermissions" :key="APloading" :role_id="selected_role.id"/>        
        </b-modal>

        <!-- View Permission modal  -->
        <b-modal id="View-Perm" hide-footer size="md">
            <template v-slot:modal-title>View Permissions attached to {{selected_role.display_name}} Role <b-badge href="#" variant="primary" id="viewPermModal" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge></template>
                <b-popover :target="'viewPermModal'"
                          :placement="'right'"
                          title="View Permissions"
                          triggers="hover focus"
                          :content="'Portal Admin can view permissions that is attached to role user.'">
                </b-popover>
                <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
            <viewPerm :my_modal="this.$bvModal"  :permissions="permissions" :key="APloading"/>        
        </b-modal>

    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import addRole from "@/components/App/RoleAndPermission/addRole.vue";
import attachPerm from "@/components/App/RoleAndPermission/attachPerm.vue";
import viewPerm from "@/components/App/RoleAndPermission/viewPerm.vue";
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
import toastr from "toastr";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        addRole,
        attachPerm,
        viewPerm,
    },

    data() {
        return {
            loading: false,
            APloading: false,
            selected_role: Object,
            permissions: [],
            attachPermissions: [],
            roles: [],
        }
    }, 
    
    methods: {
        SelectedRole(data){
            this.selected_role = data
        },
        getAllRoles(){
            this.loading = true;
            axios
            .get(this.$route("app.all.roles"))
            .then(res => {            
                this.roles = res.data;
                this.loading = false;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data", "error");
                this.loading = false;
            })
        },
        viewRolePerm(id){
            this.APloading = true;
            axios
            .get(this.$route("app.role.permissions", id))
            .then(res => {            
                this.permissions = res.data;
                this.APloading = false;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data", "error");
                this.APloading = false;
            })
        },
        attachRolePerm(id){
            this.APloading = true;
            axios
            .get(this.$route("app.role.get.attach", id))
            .then(res => {            
                this.attachPermissions = res.data;
                this.attachPermissions.forEach(perm => {
                    if(perm.roles.length > 0){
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
        },
        defaultRolePerm(){
            this.$swal({
            icon: "warning",
            title: "Sync Permissions",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.loading = true;
              axios
                .get("/app/default-role-perm")
                .then((data) => {
                    this.loading = false;
                    toastr["success"](this.getMessage("SuccessMessage"), "Success");
                })
                .catch((error) => {
                  this.$swal("Error", this.getMessage("failedMessage"), "error");
                  this.loading = false;
                });
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }
          });
        }
    },
    mounted(){
        this.getAllRoles()
    }
    

}
</script>

<style scoped>

</style>