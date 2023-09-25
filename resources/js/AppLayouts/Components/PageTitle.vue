<template>
  <div class="app-page-title">
    <div class="page-title-wrapper">
      <div class="page-title-heading">
        <div class="page-title-icon">
          <i :class="icon" />
        </div>
        <div>
          {{ heading }}
          <div class="page-title-subheading">{{ subheading }}</div>
        </div>
      </div>
      <!-- <div class="page-title-actions">
                <button type="button" class="btn-shadow mr-3 btn btn-dark">
                    <font-awesome-icon icon="star"/>
                </button>
                <button type="button" class="btn-shadow d-inline-flex align-items-center btn btn-success">
                    <font-awesome-icon class="mr-2" icon="plus"/>
                    Create New
                </button>
      </div>-->
      <div
        class="position-absolute font-weight-bold text-center"
        style="right: 0"
        v-if="
          $page.tenant.state == 27 && schoolcode && !$page.auth.user.student
        "
      >
        <span style="font-size: 9px"
          >SCHOOL CODE <br /><code style="font-size: 23px">{{
            schoolcode
          }}</code></span
        >
      </div>
      <div
        class="position-absolute font-weight-bold text-center"
        style="right: 0"
        v-if="
          $page.tenant.state == 27 &&
          schoolcode &&
          ($page.auth.user.student || $page.auth.roles.includes('student'))
        "
      >
        <span style="font-size: 15px"
          >LEARNER ID <br /><code style="font-size: 23px">{{
            $page.auth.user.student.learner_id
          }}</code></span
        >
      </div>
    </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faStar, faPlus } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faStar, faPlus);

export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
  },
  props: {
    icon: String,
    heading: String,
    subheading: String,
  },
  mounted() {
    this.getSubSchool();
    this.checkSchoolSubscription();
  },
  data() {
    return {
      subschool: {},
      schoolcode: "",
    };
  },
  methods: {
    getSubSchool() {
      this.Loading = true;
      axios
        .get("/dashboard/admin/subSchool")
        .then((res) => {
          this.schoolcode =
            res.data.school_state_code == null
              ? this.$page.tenant.school_code
              : res.data.school_state_code;
        })

        .finally(() => {
          this.Loading = false;
        });
    },
    checkSchoolSubscription() {
      this.loading = true;
      axios
        .get(this.$route("ogsera.registration.subscription"))
        .then((res) => {
          let sub = res.data;
          if (
            sub.my_plans.plan_id == 22 ||
            sub.my_plans.plan_id == 29 ||
            sub.my_plans.plan_id == 30
          ) {
            return this.$toast.error(
              "Hello dear SPA,. do you know that you can enjoy more of our modules such as  Admission, user manager, bursary, digital class, home work, quiz, attendance ,result and  more, when you choose any of our paid subscriptions. You can make special request when you are on our custom plan. Why not choose paid subscription!",
              {
                position: "top-center",
                timeout: 0,
                closeOnClick: true,
                pauseOnFocusLoss: true,
                pauseOnHover: true,
                draggable: true,
                draggablePercent: 0.6,
                showCloseButtonOnHover: false,
                hideProgressBar: true,
                closeButton: "button",
                icon: false,
                rtl: false,
              }
            );
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
};
</script>
<style>
.Vue-Toastification__toast-body {
    font-size: 13px !important;
}
</style>
