<template>
    <div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right">
            <b-badge href="#" variant="info" id="userIndex" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>            
            <b-popover :target="'userIndex'"
                    :placement="'right'"
                    title="User Guide"
                    triggers="hover focus"
                    :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
            </b-popover>
        </div>
        <b-tabs card>
            <b-tab active>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">5a</i> Staff
              </template>
            <b-card-text>
                <div>
                <show-staffs />
                </div>
            </b-card-text>
            </b-tab>
            <b-tab>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">5b</i> Parent
              </template>
            <b-card-text>
                <div>
                <show-parents />
                </div>
            </b-card-text>
            </b-tab>
            <b-tab title="">
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">5c</i> Student
              </template>
            <b-card-text>
                <div>
                <show-students />
                </div>
            </b-card-text>
            </b-tab>
        </b-tabs>
    </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import StaffIndex from '@/components/App/UsersManager/Staff/Staff-index';
import StudentIndex from '@/components/App/UsersManager/Student/Student-index';
import ParentIndex from '@/components/App/UsersManager/Parent/Parent-index';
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
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    "show-staffs": StaffIndex,
    "show-parents": ParentIndex,
    "show-students": StudentIndex,
    Spinner,
    VueElementLoading
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Users Management"
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      search: ''
    }
  }
}
</script>



<style scoped>

</style>