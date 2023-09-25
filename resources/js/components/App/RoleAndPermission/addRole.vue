<template>
    <div class="row">
        <VueElementLoading :active="CRloading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">             
                <form @submit.prevent="createRole">
                    <div class="card-body">
                        <div class="row">
                        
                        <div class="col-md-12 mb-3">
                            <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Name</span>
                            </div>
                            <input type="text" class="form-control"
                            v-model="form.name" 
                            :class="{ 'is-invalid': form.errors.has('name') }"
                            
                            />
                            <has-error :form="form" field="name"></has-error>
                            </div>
                        </div> 

                        <div class="col-md-12 mb-3">
                            <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Display Name</span>
                            </div>
                            <input type="text" class="form-control"
                            v-model="form.display_name" 
                            :class="{ 'is-invalid': form.errors.has('display_name') }"
                            required
                            />
                            <has-error :form="form" field="display_name"></has-error>
                            </div>
                        </div> 

                        <div class="col-md-12 mb-3">
                            <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Description</span>
                            </div>
                            <textarea class="form-control" 
                            v-model="form.description"
                             :class="{ 'is-invalid': form.errors.has('description') }"
                            
                            />
                            <has-error :form="form" field="description"></has-error>
                            </div>
                        </div>                                                       

                        </div>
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
    },
    props: {
        my_modal: Object
    },

    data() {
        return {
            CRloading: false,
            form: new Form({
                name: '',
                display_name : '',
                description: '',
            })            
        }
    }, 
    
    methods: {
        closeMe() {
            this.my_modal.hide("Add-Role");
        },
        createRole(){
            this.CRloading = true
            this.form
                .post(this.$route("app.create.role"))
                .then(({ data }) => {
                this.CRloading = false;
                toastr["success"](this.getMessage("createSuccess", ["Role"]),"Success");
                this.$emit("roleCreated");
                this.closeMe();
                })
                .catch((err) => {
                this.CRloading = false;
                this.$swal("Error",err.response.data.message,"error");
                });
        }
    }
    

}
</script>

<style scoped>

</style>