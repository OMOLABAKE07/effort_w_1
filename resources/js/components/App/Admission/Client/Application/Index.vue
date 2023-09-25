<template>
  <div>
    <b-row>
        <b-col
            lg="12"
            md="12"
            sm="12"
            class="h-300 d-flex bg-plum-plate bg-animation justify-content-center"
          >
          <b-col lg="9" md="10" sm="12" class="">
             <application-form :batch_data="batch_data" :applicants="applicants"/>
          </b-col>
     </b-col>
    </b-row>
  </div>
</template>
<script>
import Vue from "vue";
import VueElementLoading from "vue-element-loading";
import AppForm from "./application-form.vue";
export default {
  props: {
    my_modal: Object,
    batch_data: {},
    applicants: {}
  },
  components: {
    VueElementLoading,
    "application-form": AppForm,
  },
  data () {
    return {
    tenant: {},
    AdmLoading: false,
    showForm:false
  }},
  methods: {

  },
  created() {
    //  console.log(this.batch_data)
  },
  mounted: function () {

  },

}
</script>