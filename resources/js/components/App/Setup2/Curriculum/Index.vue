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
        <b-tabs>
            <b-tab active>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">6a</i> Nur/Pry School
              </template>
            <b-card-text>
                <div>
                    <b-tabs card>
                        <b-tab active>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary">6a(I)</i> Subject Bank
                          </template>
                        <b-card-text>
                            <div>
                            <subject-bank/>
                            </div>
                        </b-card-text>
                        </b-tab>
                        <b-tab>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary">6a(II)</i> Class Subject
                          </template>
                        <b-card-text>
                            <div>
                            <class-subject/>
                            </div>
                        </b-card-text>
                        </b-tab>
                        <b-tab>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary">6a(III)</i> Scheme of Work
                          </template>
                        <b-card-text>
                            <div>
                            <scheme-of-work />
                            </div>
                        </b-card-text>
                        </b-tab>
                    </b-tabs>
               </div>
            </b-card-text>
            </b-tab>
            <b-tab>
              <template v-slot:title>
                <i class="badge badge-pill badge-primary">6b</i> Secondary School
              </template>
            <b-card-text>
                <div>
                    <b-tabs card>
                        <b-tab active>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary">6b(I)</i> Subject Bank
                          </template>
                        <b-card-text>
                            <div>
                            <subject-bank/>
                            </div>
                        </b-card-text>
                        </b-tab>
                        <b-tab>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary">6b(II)</i> Class Subject
                          </template>
                        <b-card-text>
                            <div>
                            <class-subject/>
                            </div>
                        </b-card-text>
                        </b-tab>
                        <b-tab>
                          <template v-slot:title>
                            <i class="badge badge-pill badge-primary">6b(III)</i> Scheme of Work
                          </template>
                        <b-card-text>
                            <div>
                            <scheme-of-work />
                            </div>
                        </b-card-text>
                        </b-tab>
                    </b-tabs>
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