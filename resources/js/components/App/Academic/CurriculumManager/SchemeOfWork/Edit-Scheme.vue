<template>
    <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="saveScheme()">
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Week</span>
                    </div>
                    <input type="text"  class="form-control" v-model="schemes.week_name" disabled>
                </div>
            </div>
            <div class="col-sm-12 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Topic</span>
                    </div>
                    <input type="text"  class="form-control" v-model="schemes.topic">
                </div>
            </div>
            <div class="col-sm-12 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Subtopic</span>
                    </div>
                    <textarea class="form-control" v-model="schemes.subtopic"></textarea>
                </div>
            </div>
            <div class="col-sm-12 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Resource Link</span> 
                    </div>
                    <textarea  class="form-control" v-model="schemes.resource_links"></textarea>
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
        scheme:Object,
        filter:Object,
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
        title: "Edit Content"
        };
    },
    data() {
        return {
            loading: false,
            schemes:this.scheme,
        }
    },
    methods: {
        //func to save scheme of work
        saveScheme(filters = null, url = false){
            this.schemeLoading = true;
            let uri = url ? url : this.$route("academics.scheme-of-work.update")
            axios 
            .post(uri,{filters: this.filter, schemes:this.schemes })
            .then((res) => {
                // this.scheme = res.data;
                this.schemeLoading = false;
                toastr["success"](
                    this.getMessage("editSuccess", ["Scheme of Work"]),
                    "Success"
                );
                this.$emit("scheme-Edited");
                this.closeMe();
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.schemeLoading = false;
            })
            .finally(() => {
                this.schemeLoading = false;
            });
        },
        closeMe() {
            this.$bvModal.hide("edit-scheme");
        },
    },
    mounted(){
        console.log(this.scheme);
    }
}
</script>
<style scoped>

</style>