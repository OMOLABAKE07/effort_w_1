<template>
  <div>
    <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row justify-content-center">
      <div class="col-md-12" v-if="subschid > 0 ">
        <ManageTransaction :subSchoolId="subschid" v-if="userHasPermission('setup.app.subscription_transaction.view')"/>
      </div>
    </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ManageTransaction from "./view-transaction.vue";
import VueElementLoading from "vue-element-loading";

library.add(faTh);
export default {
  props: {
    my_modal: Object,
  },
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    ManageTransaction,
  },
  data() {
    return {
      SSLoading: false,
      subschid: Number,
    };
  },
  methods: {
   getSubSchol(){
        axios
          .get(this.$route("app.sub-school", this.$cookies.get("current_sub_school")))
          .then((res) => {                
              this.subschid = res.data.id
              // this.subschName = res.data.name               
          })
          .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
        })                      
    }
  },
  mounted: function () {
  this.getSubSchol()
  },
  computed: {},
};
</script>

<style scoped>
</style>