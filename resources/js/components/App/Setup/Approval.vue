<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <div class="row justify-content-center">
          <div class="col-md-8">
            <VueElementLoading :active="SCLoading" spinner="line-scale" color="var(--primary)" />
            <div class="main-card mb-3 card">
              <div class="card-body"><h5 class="card-title">Awaiting Approval</h5>
                    <div class="alert alert-success">
                        Your school details is currently undergoing a verification process. Your account will be automatically activated once the school details has been approved , you will also get a notification to start engaging your portal immediately.
                    </div>
                    <!-- <div class="text-center mt-3">
                        <button class="btn btn-alternate btn-lg" @click="setToLive">SET TO LIVE</button>
                    </div> -->
              </div>
            </div>
          </div>
        </div>




    </div>

  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";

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
    school: "",
    plans: {},
    suschid: "",
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,

    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Institution Setup ",
    subheading:
      "",
    icon: "vsm-icon pe-7s-tools",
    SCLoading: false,
    subschool: {},
    subschid: this.$cookies.get("current_sub_school"),


  }},

  methods: {
    getSubSchool(id){
        if(this.subschid != undefined || this.subschid != null){
            this.SCLoading = true;
            axios
            .get(this.$route("app.sub-school", id))
            .then((res) => {
                this.subschool = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.SCLoading = false;
            });
        }
    },

    setToLive(){
        this.$swal({
            icon: "info",
            title: "Set School to Live",
            text: "Are you sure you want to perform this operation?",
            type: "info",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#6c757d",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.SCLoading = true;
                axios.post("/setup/finish")
                .then(({ data }) => {
                    eventBus.$emit("subscriptionSuccessful");
                    this.$inertia.visit("/setup/", { preserveScroll: false });
                })
                .catch((err) => {
                    this.SCLoading = false;
                    swal("Error", this.getMessage('failedMessage'), "error");
                });
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
            }
        });
    },

  },
  mounted : function(){
    this.getSubSchool(this.subschid)
  },
};
</script>
<style scoped>

</style>
