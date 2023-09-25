<template>
  <div>
    <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row justify-content-center">

      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header"> <i class="header-icon pe-7s-menu icon-gradient bg-plum-plate"></i> School Details &nbsp;
             <b-badge href="#" variant="info" :id="'subschhelp'" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
              <b-popover :target="'subschhelp'"
                        :placement="'right'"
                        :title="' School Details'"
                        triggers="hover focus"
                        :content="'Here, fill in your correct school information appropriately then click on save button.'">
              </b-popover>
          </div>
          <div class="card-body">

                <EditSubSchool :currentsubsch="subschool" :key="subschool.id" :schoolPage="false"/>   

          </div>
        </div>
      </div>
      <div class="col-md-6">
          <!--  classs manager -->
          <manageClasses :key="subschool.id" :subschid="subschool.id" :subschName="subschool.sub_sch_name"/>
      </div>
    

    </div>

  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import manageClasses from "@/components/App/Academic/Classes/manage-classes.vue";
import EditSubSchool from "@/components/App/Academic/Sub-Schools/edit-sub-school";
import classOrder from "@/components/App/Academic/Classes/class-order.vue";
import {ToggleButton} from 'vue-js-toggle-button'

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
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    manageClasses,
    classOrder,
    ToggleButton,
    EditSubSchool,
  },
   props: {
    subschool: "",
  },

  data() {
    return {
        SSLoading: false,              
    };
  },
  methods: {

  },
  computed: {
      // availableOptions() {
      //   return this.options.filter(opt => this.selectedValue.indexOf(opt) === -1)
      // }
    },
};
</script>

<style scoped>
</style>
