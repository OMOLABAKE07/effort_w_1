<template>
  <div>
    <center class=" text-center">
      <div class="col-6 col-sm-6 mt-2 md-2">
        <img :src="subschool.image" alt="image" width="30%">
      </div>
      <span>
        <h3 style="text-transform:uppercase; font-weight:bold;">{{ subschool.sub_sch_name }}</h3>
        <p><b>Address:</b> {{ subschool.sub_sch_address }} <b>Phone:</b> {{ subschool.sub_sch_phone }}</p>
      </span>
    </center>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTh);

export default {
  props: {
  },
  components: {
    Main,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    subschool: {},
  }),

  methods: {
    getSubSch() {
      axios
        .get(this.$route("app.current.sub-school"))
        .then((res) => {
          this.subschool = res.data;
          console.log(this.subschool.image);
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          // this.getLgaLoading = false;
        });
    }
  },
  created() {
    this.getSubSch();
  }
};
</script>
<style scoped></style>
