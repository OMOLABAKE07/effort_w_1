<template>
  <div class="card-body">
    <VueElementLoading
      :active="changePlanLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <!-- <form @submit.prevent="changePlan"> -->
      <div class="input-group mb-3">
        <div class="input-group-prepend">
          <span class="input-group-text">Students Population</span>
        </div>
        <select
          class="form-control custom-select"
          v-model="limit.students_limit"
          @change="getAllPlansA()"
        >
          <option value>-- Choose Students Population Range --</option>
          <template v-if="$page.tenant.state == 27">
            <option value="1 - 50">1 - 50</option>
            <option value="51 - 99">51 - 99</option>
          </template>
          <template v-else>
            <option value="0 - 99">0 - 99</option>
          </template>
          <option value="100 - 199">100 - 199</option>
          <option value="200 and above">200 and above</option>
        </select>
      </div>

      <div class="input-group mb-3">
        <div class="input-group-prepend">
          <span class="input-group-text" v-show="planAction_a">Plans</span>
          <span class="input-group-text" v-show="planActionLoading_a">
            <i class="fa fa-spinner fa-spin"></i>
          </span>
        </div>
        <select class="form-control custom-select" v-model="form.agent_plan_id" @change="getPlanA()">
          <option value>-- Select Plan --</option>
          <option v-for="pln in plans_a" :key="pln.id" :value="pln.id">{{pln.display_name}} (&#8358;{{pln.price | toNumber}})</option>
        </select>
      </div>
      <VueElementLoading :active="loading_a" spinner="line-scale" color="var(--primary)" />
      <div class="card-border mb-3 card card-body border-primary" v-show="showPlanA">
        <!-- <h5 class="card-title">{{plan_a.name}} (&#8358;{{plan_a.price | toNumber}})</h5> -->
        <p>{{plan_a.description}}</p>
        <div class="row">
          <div class="col-sm-6">
            <button
              class="border-0 btn-transition btn btn-outline-primary"
              @click="showModuleA();"
            >{{text_a}}</button>
          </div>
        </div>
        <div class="row" v-if="showTextA == true">
          <div class="col-sm-6" v-for="pk in package_plan_a" :key="pk.id">
            <ul>
              <li>
                <b>{{pk.pac_name}}</b>
                <ul v-for="mod in pk.modules" :key="mod.id">
                  <li>{{mod.mod_name}}</li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
        <br />
        <button @click="changePlan()" class="btn-shadow align-items-center btn btn-primary">Proceed</button>
      </div>
    <!-- </form> -->
  </div>
</template>  
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
export default {
  props: {
    my_modal: Object,
    subschid: Number,
    subscription: Object
  },
  components: {
    VueElementLoading,
  },
  data() {
    return {
      loading_a: false,
      changePlanLoading: false,
      planActionLoading_a: false,
      planAction_a: true,
      st_active: {},
      plans_a: {},
      showTextA: false,
      text_a: "View Modules",
      showPlanA: false,
      plan_a: {},
      package_plan_a: {},
      limit: {},
      form: new Form(
          this.subscription,
        ),
    };
  },
  filters: {
    toNumber(value) {
      return Number(value).toLocaleString();
    },
  },
  methods: {
    getAllPlansA() {
      this.planActionLoading_a = true;
      this.planAction_a = false;
      axios
        .post(this.$route("app.agent_plans"), { data: this.limit.students_limit })
        .then((result) => {
          this.planActionLoading_a = false;
          this.planAction_a = true;
          this.plans_a = result.data;
        })
        .catch((err) => {
          this.planActionLoading_a = false;
          this.planAction_a = true;
          swal("Error", "Unable to fetch Plans", "error");
        });
    },

    getPlanA() {
      this.loading_a = true;
      axios
        .get(this.$route("app.agent.plan_details", this.form.my_plans.id))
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
    getActiveSessionTerm(subschid) {
      this.changePlanLoading = true;
      axios
        .get("/sessionterm/active/")
        .then((st) => {
          this.st_active = st.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
          this.changePlanLoading = false;
        });
    },
    getLimit() {
          this.limit = JSON.parse(this.form.my_plans.plan.data);
    },
    changePlan() {
      this.changePlanLoading = true;

      this.form.subschid = this.subschid;
      this.form.sesid = this.st_active.data.session_id;
      this.form.termid = this.st_active.data.term_id;
      this.form.tenant_id = this.$page.tenant.id;

      this.form
        .post("/subscription/changeplan")
        .then(({ data }) => {
          this.changePlanLoading = false;
          toastr["success"](
            this.getMessage("createSuccess", ["Subscription"]),
            "Success"
          );
          this.$emit("planChanged");
          this.closeMe();
        })
        .catch((err) => {
          this.changePlanLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Subscription"]),
            "error"
          );
        });
    },
    closeMe() {
      this.my_modal.hide("change-plan");
    },
  },
  created() {
    this.getActiveSessionTerm();
  },
  mounted: function() {
   this.getLimit()
   this.getAllPlansA()
  }
};
</script>