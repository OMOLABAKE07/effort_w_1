<template>
  <div>
    <b-row>
        <b-col
            lg="12"
            md="12"
            sm="12"
            class="h-300 d-flex bg-animation justify-content-center"
            :class="colorScheme.sidecolor"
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
    colorScheme: "",
    AdmLoading: false,
    showForm:false
  }},
  methods: {
    getTenant() {
      axios.get(this.$route("app.tenant.details")).then((res) => {
        this.colorScheme = JSON.parse(res.data.colorScheme);
      });  
    }
  },

  mounted: function () {
    this.getTenant()
  },

}
</script>