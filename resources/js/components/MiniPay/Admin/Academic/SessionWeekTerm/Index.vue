<template>
  <div>

    <VueElementLoading :active="SSLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row justify-content-center">
      <div class="col-md-12" v-if="subschid > 0 ">
        <SessionWeekTerm :subSchoolId="subschid" :subschname="subschName" />
      </div>
    </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import SessionWeekTerm from "@/components/MiniPay/Admin/Academic/SessionWeekManager/Index";
import VueElementLoading from "vue-element-loading";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    SessionWeekTerm,
  },
  data() {
    return {
      SSLoading: false,
      subschid: Number,
      subschName: String,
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
           swal("Error", this.getMessage('failedMessage'), "error");
        })                      
    }
  },
  mounted: function () {
    this.getSubSchol();
  },
  computed: {},
};
</script>

<style scoped>
</style>