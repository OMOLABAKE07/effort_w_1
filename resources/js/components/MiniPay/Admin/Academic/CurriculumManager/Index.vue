<template>
  <div>
    <!-- <div class="row justify-content-center">
      <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
      <div class="col-md-6 mb-3">
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">Sub-School</span>
          </div>
          <select class="form-control custom-select" required v-model="selectsubsch" @change="selectSch">
            <option value="">-- choose --</option>
            <option v-for="subsch in subschools" :key="subsch.id" :value="subsch.id +','+ subsch.sub_sch_name">{{subsch.sub_sch_name}}</option>
          </select>
        </div>
      </div>
      </div> -->
      <div class="row">
        <div class="col-md-12" v-if="subschid != '' ">
            <SubjectClassSubject :key="subschid" :sub_school_id="subschid" :sub_school_name="subschName"/>
        </div>
      </div>    
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

import SubjectClassSubject from "./SubjectClassSubject";

import VueElementLoading from "vue-element-loading";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    SubjectClassSubject,
    
    VueElementLoading,
  },
    data() {
    return {
        SSLoading: false,        
        selected: [],
        options: ['Nursery & Primary ', 'Secondary'],
        selectedValue: [],
        subschools: {},
        disabled:false,
        showSave:true,
        showEdit:false,
        // subschid: '',
        subschName: '',
        selectsubsch: '',
        subschid: this.$cookies.get("current_sub_school"),
    };
  },
  methods: {
      selectSch(){
        this.subschid = parseInt(this.selectsubsch.split(",")[0])
        this.subschName = this.selectsubsch.split(",")[1]
      },
      getSubSchool(){
        this.SSLoading = true;
        axios
            .get(this.$route("app.sub-schools.all"))
            .then((res) => {
                this.subschools = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SSLoading = false;
            });
      }

  },
  mounted : function(){
    this.getSubSchool();
  }
};
</script>

<style scoped>
</style>