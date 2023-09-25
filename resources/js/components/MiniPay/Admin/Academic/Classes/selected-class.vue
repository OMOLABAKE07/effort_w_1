<template>
  <div>
      <VueElementLoading :active="SLTLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row">  

                <div class="col-md-12">
                    <h5 class="card-title">Selected Classes</h5>
                    <draggable class="list-group bg-light" :list="classes" group="classes" style="min-height:40px; border-radius: 5px;">
                    <div
                        class="list-group-item"
                        v-for="(element, index) in classes"
                        :key="element.name"
                        style="cursor: pointer;"
                    >
                        <b>{{ element.name }}</b> <span class="badge badge-secondary badge-pill float-right">{{ index + 1 }}</span>
                    </div>
                    </draggable>
                </div> 
                                      

        </div>
      </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import draggable from 'vuedraggable'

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
  props: {
    classes: Array
  },
  components: {
    VuePerfectScrollbar, 
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,  
    draggable,
  },
  data: () => ({  
    SLTLoading : false,
  }),
  
  methods: {

   

  },

  mounted: function() {
    //this.get_referer();      
  }
};
</script>

<style scoped>
</style>
