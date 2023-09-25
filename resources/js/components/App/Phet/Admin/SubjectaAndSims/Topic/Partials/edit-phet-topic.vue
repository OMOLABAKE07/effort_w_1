<template>
    <div class="main-card card">
    <VueElementLoading :active="editPhetTopicLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="editTopic">
        <div class="card-body">
           <div v-if="errorMsg !== ''" class="mb-3 alert alert-danger shadow-sm">
              <p> {{errorMsg.message}}</p>
              <ul class="mb-0" v-for="(keys, i) in Object.keys(errorMsg.errors)" :key="i">
                <li v-for="(msg,index) in errorMsg.errors[keys]" :key="index">{{msg}}</li>
              </ul>
           </div>
            <div class="row">
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Topic</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.topic"  required 
                        />
                    </div>
                    <p></p>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Subject Name</span>
                        </div>
                        <input type="text" disabled class="form-control" :value="phetSubjects.subject_name" name="" id="">

                    </div>
                    <p></p>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Status</span>
                        </div>
                        <select class="form-control custom-select" v-model="form.status" name="status"   required>
                            <option value="">-Choose-</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <p></p>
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
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
    props: {
        my_modal: Object,
        phetSubjects:[],
        data:{}
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    metaInfo() {
        return {
        title: "EDUTAMS - Create Student"
        };
    },
    data() {
        return {
            editPhetTopicLoading: false,
            programmes: {},
           form: new Form(
               this.data
           ),
           errorMsg:''
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("edit-phet-topic");
        },
        editTopic(){
            this.editPhetTopicLoading = true;
            this.form.post('/agent/phet/admin/manage_topics/edit_topic')
            .then(({ data }) => {
                this.editPhetTopicLoading = false;
                this.$emit('topic-edited');
                toastr["success"](this.getMessage("editSuccess", ['Topic']), "success"); 
                this.closeMe();
            })
            .catch((err) => {
                this.editPhetTopicLoading = false;
                
                if(err.response.data.message.errors) {
                    swal("Error", err.response.data.message, "error");
                 this.errorMsg = err.response.data

                }
                else {
                    swal("Error", this.getMessage("createFailed", ['Phet']), "error");
                }
            }).finally(() => {
                this.editPhetTopicLoading = false;
            });
        },
    },
    mounted(){
        this.form.phet_subject_id = this.phetSubjects.id;
    }
}
</script>
<style scoped>

</style>