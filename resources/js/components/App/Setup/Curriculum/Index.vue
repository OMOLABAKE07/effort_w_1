<template>
    <div>       
        <b-tabs>
          <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn float-right">
            <b-badge href="#" variant="info" id="userIndex" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>            
            <b-popover :target="'userIndex'"
                    :placement="'right'"
                    title="User Guide"
                    triggers="hover focus"
                    :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
            </b-popover>
        </div> -->
            
              <div>
                        <b-tab active>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary mr-2">6A</i> Subject Bank / Class Subject
                          </template>
                        <b-card-text>
                          <div class="row">
                            <div class="col-sm-6">
                                <subject-bank/>
                              </div>
                              <div class="col-sm-6">
                                <class-subject/>
                              </div>
                          </div> 
                        </b-card-text>
                        </b-tab>
                        <b-tab>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary mr-2">6B</i> Scheme of Work
                          </template>
                        <b-card-text>
                            <div>
                            <scheme-of-work />
                            </div>
                        </b-card-text>
                        </b-tab>
               </div>          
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
import SubjectBank from '@/components/App/Setup/Curriculum/SubjectBank';
import ClassSubject from '@/components/App/Setup/Curriculum/ClassSubject';
import SchemeOfWork from '@/components/App/Setup/Curriculum/SchemeOfWork';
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
    "subject-bank": SubjectBank,
    "class-subject": ClassSubject,
    "scheme-of-work": SchemeOfWork,
    Spinner,
    VueElementLoading
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Curriculum"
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