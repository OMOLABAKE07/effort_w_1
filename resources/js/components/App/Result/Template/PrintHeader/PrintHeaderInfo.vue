<template>
  <div>
    <center class="text-center" style="position: relative">
      <div class="qrcode mb-3">
        <qrcode-vue
          class="qrcodevue"
          v-if="value"
          :value="value"
          size="70"
          render-as="svg"
          level="H"
        />
      </div>
      <span><img :src="subschool.image" width="80px" alt /></span>
      <span>
        <h3 style="text-transform: uppercase; font-weight: bold">
          {{ subschool.sub_sch_name }}
        </h3>
        <p>
          <b>Address:</b> {{ subschool.sub_sch_address }} <b>Phone:</b>
          {{ subschool.sub_sch_phone }}
        </p>
      </span>
    </center>
  </div>
</template>
  
  <script>
import QrcodeVue from "qrcode.vue";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTh);

export default {
  props: ["isVerification", "registration_id"],
  components: {
    Main,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    QrcodeVue,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    subschool: {},
    value: "",
  }),

  methods: {
    getSubSch() {
      const url =
        this.isVerification == "yes"
          ? "/verify/sub-school/" +
            this.$page.tenant.id +
            "/" +
            this.$page.registration[0].sub_school_id
          : this.$route("app.current.sub-school");
      axios
        .get(url)
        .then((res) => {
          this.subschool = res.data;
          this.value =
            this.$page.app.web_url +
            "/verifyresult/" +
            this.$page.tenant.id +
            "/" +
            this.registration_id;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          // this.getLgaLoading = false;
        });
    },
  },
  created() {
    this.getSubSch();
  },
};
</script>
  <style scoped>
.qrcode {
  position: absolute;
  right: 10px;
  top: -5px;
}
@media print {
  .qrcode {
    display: block !important;
  }
}
</style>
  