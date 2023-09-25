<template>
<div class="main-card mb-3 card shadow-none border-primary">
  <div class="card-header">
    <i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>Class Manager
    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
      <b-badge href="#" variant="info" id="schTwoClass" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
      <b-popover :target="'schTwoClass'"
                :placement="'right'"
                title="Class Setup"
                triggers="hover focus"
                :content="'Here is the overview of where you can manage your class, arm, edit, and add classes of your choice.'">
      </b-popover>
    </div>
  </div>
  <div class="card-body">

      <div class="main-card card">
      <VueElementLoading :active="SLLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row">  

                <div class="col-md-10 offset-1 mb-4">
                    <div class="input-group">
                          <div class="input-group-prepend">
                              <span class="input-group-text">Add Class</span>
                          </div>
                          <input type="text" class="form-control" v-model="new_class" v-on:keyup.enter="addClass()"/>
                          <div class="input-group-append">                                       
                              <button class="btn btn-secondary" type="button" @click="addClass()">Add</button>
                          </div>
                      </div>
                </div>

                <div class="col-md-12 mb-3">
                    <h5 class="card-title">Class order according promotion</h5>
                    <draggable class="list-group" :list="classes" group="classes" style="min-height:40px; border-radius: 5px;">
                        <div
                        class="list-group-item bg-light"
                        v-for="(element, index) in classes"
                        :key="element.name"
                        style="cursor: pointer;"
                        >
                        <b>{{ element.name }}</b> <span class="badge badge-secondary badge-pill float-right">{{ index + 1 }}</span>
                        </div>
                      </draggable>                                
                </div>

                <!-- <div class="col-md-6 mb-3">
                  <selectedClass :classes="classes" /> 
                </div> -->

                <div class="col-md-12 mb-3">
                    <b-button variant="primary" class="float-right">Save</b-button>
                </div>                                  

        </div>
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
import selectedClass from "@/components/App/Academic/Classes/selected-class.vue"; 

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
    selectedClass,
  },
  data: () => ({  
    SLLoading : false,
    new_class: '',
  }),
  
  methods: {
    
    addClass(){
      this.SLLoading = true
      this.classes.push({"name": this.new_class, "tags": []});

      toastr["success"](this.getMessage('SuccessMessage'), "Success");
      this.SLLoading = false
    }

  },

  mounted: function() {
    
  }
};
</script>

<style scoped>
</style>
