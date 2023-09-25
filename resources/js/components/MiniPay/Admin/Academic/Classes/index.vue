<template>
  <div>

    <!-- <selectSubSchool /> -->

    <div class="row justify-content-center">
      <div class="col-md-9" v-if="subschid != '' ">

          <manageClasses :key="subschid" :subschid="subschid" :subschName="subschName"/>

      </div>

      <!-- <div class="col-md-6">
              
          <classOrder :classes="classes" />            

      </div> -->
    </div>    
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

import manageClasses from "@/components/MiniPay/Admin/Academic/Classes/manage-classes.vue";
import selectSubSchool from "@/components/MiniPay/Admin/Academic/selectSubSchool.vue";
import classOrder from "@/components/MiniPay/Admin/Academic/Classes/class-order.vue";
import VueElementLoading from "vue-element-loading";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    manageClasses,
    classOrder,
    VueElementLoading,
    selectSubSchool,
  },
    data() {
    return {
        subschid: '',
        subschName: '',
    };
  },
  methods: {  
    getSubSchol(){
          axios
              .get(this.$route("app.sub-school", this.$cookies.get("current_sub_school")))
              .then((res) => {                
                  this.subschid = res.data.id
                  this.subschName = res.data.name               
              })
              .catch((err) => {
                  // swal("Error", this.getMessage('failedMessage'), "error");
              })                      
    }
  },
  mounted : function(){
    this.getSubSchol()
  }
};
</script>

<style scoped>
</style>