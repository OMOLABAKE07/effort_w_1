<template>
    <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-12 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Week</span>
                    </div>
                    <select class="custom-select form-control" disabled>
                      <option value>Week 1</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-12 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Class</span>
                    </div>
                    <select class="custom-select form-control">
                      <option value>JSS 1</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-12 mb-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Subject</span>
                    </div>
                    <select class="custom-select form-control">
                      <option value>English</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Upload file</span>
                </div>
                <input type="file" class="form-control" required />
              </div>
              <small>Uploaded file should be in csv format</small>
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
        my_modal: Object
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
        title: "Add Content"
        };
    },
    data() {
        return {
            showmore: false,
            text: "Show More",
            loading: false,
            student_phone:''
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("create-scheme");
        },
    }
}
</script>
<style scoped>

</style>