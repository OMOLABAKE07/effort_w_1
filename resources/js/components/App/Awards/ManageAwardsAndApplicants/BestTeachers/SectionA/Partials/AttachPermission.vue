<template>
    <div>
         <div class="card" v-if="has_permission('core.acl.role.update')">
            <VueElementLoading :active="APloading" spinner="line-scale" color="var(--primary)" />
            <form @submit.prevent="attach">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-10 offset-1 mb-5">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <span class="input-group-text">Filter By Name</span>
                                </div>
                                <input type="text" v-model="search" class="form-control" />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <VuePerfectScrollbar class="scrollbar-container mb-5">
                            <div class="row mb-3" style="max-height:250px;">
                                <div class="col-md-6 mb-2" v-for="perm in filteredPerms" :key="perm.name">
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
                    </div>
                </div>
                <div class="d-block text-right card-footer">
                    <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Attach Permission</button>
                </div>
            </form>
         </div>
        <div class="alert alert-danger" v-else>
            <p>You do not have permission for this</p>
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
            this.my_modal.hide("Attach-Perm");
        },
        getAllPermissions(){
            this.APloading = true;
            axios
            .get(this.route("core.acl.permission.permission_with_perm_has_role", {role_id: this.model.id}))
            .then(res => {
                if(res.data.status) {
                    this.permissions = res.data.data;
                }
                this.APloading = false;
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data", "error");
                this.APloading = false;
            })
        },

        attach(){
            axios({
            method: 'put',
            url: this.route('core.acl.role.attach_permission', {role_id: this.model.id}),
            data: this.permissions,
            })
            .then((res) => {
                this.APloading = false;
                toastr.success("sucess","Success");
                this.closeMe()
            })
            .catch((err) => {
                this.APloading = false;
            });
        }
    },
    mounted(){
        this.getAllPermissions();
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
