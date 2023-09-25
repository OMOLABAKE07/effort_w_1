<template>
  <div class="card-body">
    <VueElementLoading :active="false" spinner="line-scale" color="var(--primary)" />
    <b-row>
     
    </b-row>
  </div>
</template>  
<script>
import VueElementLoading from "vue-element-loading";
export default {
  props: {
  
  },
  components: {
    VueElementLoading,
  },
  data: () => ({
    loading_a: false,
    loading_b: false,
    planActionLoading_a:false,
    planAction_a:true,
    planActionLoading_b:false,
    planAction_b:true,
    plan_detail_a: {
      student_limit: "",
      id: "",
    },
    plan_detail_b: {
      student_limit: "",
      id: "",
    },
    plans_a:{},
    plans_b:{},
    showTextA: false,
    showTextB: false,
    text_a: "View Modules",
    text_b: "View Modules",
    showPlanA: false,
    showPlanB: false,
    plan_a: {},
    plan_b: {},
    package_plan_a: {},
    package_plan_b: {}
  }),
  filters:{
    toNumber(value) {
      return Number((value)).toLocaleString()
        }
    },
  methods: {
    getAllPlansA(){
       this.planActionLoading_a = true
       this.planAction_a = false
      axios
        .post(this.$route("app.plans"), {data:this.plan_detail_a.student_limit})
        .then((result) => {
          this.planActionLoading_a = false
          this.planAction_a = true
          this.plans_a = result.data;
        })
        .catch((err) => {
          this.planActionLoading_a = false
          this.planAction_a = true
          swal("Error", "Unable to fetch Plans", "error");
        });
    },
    getAllPlansB(){
       this.planActionLoading_b = true
       this.planAction_b = false
      axios
        .post(this.$route("app.plans"), {data:this.plan_detail_b.student_limit})
        .then((result) => {
          this.planActionLoading_b = false
          this.planAction_b = true
          this.plans_b = result.data;
        })
        .catch((err) => {
          this.planActionLoading_b = false
          this.planAction_b = true
          swal("Error", "Unable to fetch Plans", "error");
        });
    },
    getPlanA() {
      this.loading_a = true;
      axios
        .get(this.$route("app.plan_details", this.plan_detail_a.id))
        .then((res) => {
          this.loading_a = false;
          this.plan_a = res.data;
          this.showPlanA = true;
        })
        .catch((err) => {
          this.loading_a = false;
          swal("Error", "Unable to fetch Plan Detail", "error");
        });
    },
    getPlanB() {
      this.loading_b = true;
      axios
        .get(this.$route("app.plan_details", this.plan_detail_b.id))
        .then((res) => {
          this.loading_b = false;
          this.plan_b = res.data;
          this.showPlanB = true;
        })
        .catch((err) => {
          this.loading_b = false;
          swal("Error", "Unable to fetch Plan Detail", "error");
        });
    },
    showModuleA() {
      if (this.text_a == "View Modules") {
        this.text_a = "Hide Modules";
      } else if (this.text_a == "Hide Modules") {
        this.text_a = "View Modules";
      }
      this.showTextA = !this.showTextA;

      axios
        .get(this.$route("app.plan_package", this.plan_a.id))
        .then((pck) => {
          // this.loading_a = false;
          this.package_plan_a = pck.data;
        })
        .catch((err) => {
          // this.loading_a = false;
          swal("Error", "Unable to fetch plan-package detail", "error");
        });
    },
    showModuleB() {
      // this.text_b = "Processing...";
      axios
        .get(this.$route("app.plan_package", this.plan_b.id))
        .then((pck) => {
          // this.text_b = "Hide Modules";
          this.package_plan_b = pck.data;
        })
        .catch((err) => {
          // this.loading_a = false;
          swal("Error", "Unable to fetch plan-package detail", "error");
        });

      if (this.text_b == "View Modules") {
        this.text_b = "Hide Modules";
      } else if (this.text_b == "Hide Modules") {
        this.text_b = "View Modules";
      }
      this.showTextB = !this.showTextB;


    },
  },
  mounted: function () {
   
  },
};
</script>