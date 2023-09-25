<template>
  <div>
    <!-- <div class="row justify-content-center">
      <div class="col-md-6 mb-3">
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">Sub-School</span>
          </div>
          <select
            class="form-control custom-select"
            required
            v-model="selectsubsch"
            @change="selectSch"
          >
            <option value>-- choose --</option>
            <option
              v-for="subsch in subschools"
              :key="subsch.id"
              :value="subsch.id +','+ subsch.sub_sch_name"
            >{{subsch.sub_sch_name}}</option>
          </select>
        </div>
      </div>
    </div> -->

    <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row justify-content-center">
      <div class="col-md-12" v-if="subschid > 0 ">
        <ManageSubscription :subSchoolId="subschid" v-if="userHasPermission('setup.app.subscription')"/>
      </div>
    </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ManageSubscription from "./manage-subscription.vue";
import VueElementLoading from "vue-element-loading";

library.add(faTh);
export default {
  props: {
    my_modal: Object,
  },
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    ManageSubscription,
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