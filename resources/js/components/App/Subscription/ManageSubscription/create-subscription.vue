<template>
  <div class="card-body">
    <VueElementLoading :active="createSubscriptionLoading" spinner="line-scale" color="var(--primary)" />

    <div class="row p-3">
      <div class="col-md-12 col-12 mb-1 card">
        <h5 class="mr-3 ml-3 text-center font-weight-bold mb-3">Subscription Mode</h5>
        <div class="alert alert-info text-center font-weight-bold">

          <div class="row">
            <div class="col-md-6 col-6 mb-1 text-center">
              <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" @click="clearField()" class="custom-control-input" v-model="form.createSubscription"
                  id="customRadio1" name="example1" value="per_term">
                <label class="custom-control-label" for="customRadio1">Per Term</label>
              </div>
            </div>

            <div class="col-md-6 col-6 mb-1 text-center">
              <div class="custom-control custom-radio custom-control-inline">
                <input type="radio" @click="clearField()" class="custom-control-input" v-model="form.createSubscription"
                  id="customRadio2" name="example1" value="per_session">
                <label class="custom-control-label" for="customRadio2">Per Session</label>
              </div>
            </div>
          </div>

        </div>

      </div>

      <!-- <div class="col-sm-12 mb-4 font-size-lg table-info">
        <has-error :form="form" field="createSubscription"></has-error>
        <p></p>
      </div> -->

      <div v-show="form.createSubscription == 'per_term'" class=" p-3 card mt-2 ">


        <div class="input-group mt-2 mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text">Select Session</span>
          </div>
          <select class="form-control custom-select" v-model="form.session_id" @change="getTerm(form.session_id)">
            <option value>-- Select Session --</option>
            <option v-for="ses in session" :key="ses.id" :value="ses.id">{{ ses.sesname }}</option>
          </select>
        </div>



        <div class="input-group mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text" v-if="termLoading">
              <i class="fa fa-spinner fa-spin"></i>
            </span>
            <span class="input-group-text" v-else>Select Term</span>
          </div>
          <select class="form-control custom-select" v-model="form.term_id">
            <option value>-- Select Term --</option>
            <option v-for="t in term" :key="t.id" :value="t.id">{{ t.term_name }}</option>
          </select>
        </div>

        <div v-if="subschool.subscription_method == 'plan'">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text">Students Population</span>
            </div>
            <select class="form-control custom-select" v-model="form.student_limit" @change="getAllPlansA()">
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
              <span class="input-group-text" v-show="planAction_a">Available Plans</span>
              <span class="input-group-text" v-show="planActionLoading_a">
                <i class="fa fa-spinner fa-spin"></i>
              </span>
            </div>
            <select class="form-control custom-select" v-model="form.plan" @change="getPlanA()">
              <option value>-- Select Plan --</option>
              <option v-for="pln in plans_a" :key="pln.id" :value="pln.id + ' ' + pln.price">{{ pln.display_name }}
                (&#8358;{{ pln.price | toNumber }})</option>
            </select>
          </div>
        </div>
        <div v-else>
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text">Available Plans</span>
            </div>
            <select class="form-control custom-select" v-model="form.plan" @change="getPlanA()">
              <option value>-- Select Plan --</option>
              <option v-for="pln in plans_b" :key="pln.id" :value="pln.id + ' ' + pln.price">{{ pln.display_name }}
                (&#8358;{{ pln.price | toNumber }})</option>
            </select>
          </div>
        </div>
        <VueElementLoading :active="loading_a" spinner="line-scale" color="var(--primary)" />
        <div class="card-border mb-3 card card-body border-primary" v-show="showPlanA">
          <!-- <h5 class="card-title">{{plan_a.name}} (&#8358;{{plan_a.price | toNumber}})</h5> -->
          <p>{{ plan_a.description }}</p>
          <div class="row">
            <div class="col-sm-6">
              <button class="border-0 btn-transition btn btn-outline-primary" @click="showModuleA()">{{ text_a }}</button>
            </div>
          </div>
          <div class="row" v-if="showTextA == true">
            <div class="col-sm-6" v-for="pk in package_plan_a" :key="pk.id">
              <ul>
                <li>
                  <b>{{ pk.pac_name }}</b>
                  <ul v-for="mod in pk.modules" :key="mod.id">
                    <li>{{ mod.mod_name }}</li>
                  </ul>
                </li>
              </ul>
            </div>
          </div>
          <br />
          <button @click="createSubscription()" class="btn-shadow align-items-center btn btn-primary">Proceed</button>
        </div>
      </div>

      <div v-show="form.createSubscription == 'per_session'" class="p-3 card mt-2">
        <div class="alert alert-info text-center font-weight-bold">This subscription mode allows for automatic creation
          of all terms (e.g First Term, Second Term, Third Term) in the selected session with the bulk payment of the
          subscription fees. </div>


        <div class="input-group mb-3">
          <div class="input-group-prepend">
            <span class="input-group-text">Select Session</span>
          </div>
          <select class="form-control custom-select" v-model="form.session_id" @change="getTerm(form.session_id)">
            <option value>-- Select Session --</option>
            <option v-for="ses in session_for_combined_subscription" :key="ses.id" :value="ses.id">{{ ses.sesname }}
            </option>
          </select>
        </div>

        <!-- <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="termLoading">
                  <i class="fa fa-spinner fa-spin"></i>
                </span>
                <span class="input-group-text" v-else>Select Term</span>
              </div>
              <select class="form-control custom-select" v-model="form.term_id">
                <option value>-- Select Term --</option>
                <option v-for="t in term" :key="t.id" :value="t.id">{{t.term_name}}</option>
              </select>
            </div> -->

        <div v-if="subschool.subscription_method == 'plan'">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text">Students Population</span>
            </div>
            <select class="form-control custom-select" v-model="form.student_limit" @change="getAllPlansA()">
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
              <span class="input-group-text" v-show="planAction_a">Available Plans</span>
              <span class="input-group-text" v-show="planActionLoading_a">
                <i class="fa fa-spinner fa-spin"></i>
              </span>
            </div>
            <select class="form-control custom-select" v-model="form.plan" @change="getPlanA()">
              <option value>-- Select Plan --</option>
              <option v-for="pln in plans_a" :key="pln.id" :value="pln.id + ' ' + pln.price">{{ pln.display_name }}
                (&#8358;{{ pln.price | toNumber }})</option>
            </select>
          </div>
        </div>
        <div v-else>
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text">Available Plans</span>
            </div>
            <select class="form-control custom-select" v-model="form.plan" @change="getPlanA()">
              <option value>-- Select Plan --</option>
              <option v-for="pln in plans_b" :key="pln.id" :value="pln.id + ' ' + pln.price">{{ pln.display_name }}
                (&#8358;{{ pln.price | toNumber }})</option>
            </select>
          </div>
        </div>
        <VueElementLoading :active="loading_a" spinner="line-scale" color="var(--primary)" />
        <div class="card-border mb-3 card card-body border-primary" v-show="showPlanA">
          <!-- <h5 class="card-title">{{plan_a.name}} (&#8358;{{plan_a.price | toNumber}})</h5> -->
          <p>{{ plan_a.description }}</p>
          <div class="row">
            <div class="col-sm-6">
              <button class="border-0 btn-transition btn btn-outline-primary" @click="showModuleA()">{{ text_a }}</button>
            </div>
          </div>
          <div class="row" v-if="showTextA == true">
            <div class="col-sm-6" v-for="pk in package_plan_a" :key="pk.id">
              <ul>
                <li>
                  <b>{{ pk.pac_name }}</b>
                  <ul v-for="mod in pk.modules" :key="mod.id">
                    <li>{{ mod.mod_name }}</li>
                  </ul>
                </li>
              </ul>
            </div>
          </div>
          <br />
          <button @click="createMultipleSubscription()"
            class="btn-shadow align-items-center btn btn-primary">Proceed</button>
        </div>
      </div>
    </div>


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
  },
  components: {
    VueElementLoading,
  },
  data() {
    return {
      loading_a: false,
      createSubscriptionLoading: false,
      planActionLoading_a: false,
      planAction_a: true,
      termLoading: false,
      session: {},
      term: {},
      plans_a: {},
      showTextA: false,
      text_a: "View Modules",
      showPlanA: false,
      plan_a: {},
      plans_b: {},
      package_plan_a: {},
      subschool: {},
      form: new Form({
        student_limit: "",
        id: "",
        sub_school_id: "",
        session_id: "",
        term_id: "",
        tenant_id: "",
        price: "",
        plan: "",
        createSubscription: 'per_term'
      }),
      session_for_combined_subscription: ""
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
        .post(this.$route("app.agent_plans"), { data: this.form.student_limit })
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
    getAllPlansB() {
      // this.planActionLoading_a = true;
      // this.planAction_a = false;
      this.loading_a = true;
      axios
        .post(this.$route("app.agent_plans.per_user"))
        .then((result) => {
          this.plans_b = result.data;
          this.loading_a = false;
        })
        .catch((err) => {
          this.loading_a = false;
          swal("Error", "Unable to fetch Plans", "error");
        });
    },

    getPlanA() {
      this.loading_a = true;
      axios
        .get(this.$route("app.agent.plan_details", this.form.plan.split(/\s+/)[0]))
        .then((res) => {
          this.loading_a = false;
          this.plan_a = res.data;
          this.plan_b = res.data;
          this.showPlanA = true;
          this.showTextA = false;
          this.text_a = "View Modules";
        })
        .catch((err) => {
          this.loading_a = false;
          swal("Error", "Unable to fetch Plan Detail", "error");
        });
    },

    getSubSchoolDetails() {

      this.createSubscriptionLoading = true;
      axios
        .get(this.$route('app.current.sub-school'))
        .then((res) => {
          this.subschool = res.data;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch subschool details", "error");
        })
        .finally(() => {
          this.createSubscriptionLoading = false;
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

    getActiveSessions() {

      this.createSubscriptionLoading = true;
      axios
        .get("/session/get/")
        .then((st) => {
          this.session = st.data;
          //   console.log(this.st_active.terms[0].pivot.id)
        })
        .catch((err) => {
          swal("Error", "Unable to fetch active session", "error");
        })
        .finally(() => {
          this.createSubscriptionLoading = false;
        });
    },


    getActiveSessionsForCombinedSubscription() {

      this.createSubscriptionLoading = true;
      axios
        .get("/session_for_combined_subscription/get/")
        .then((st) => {
          this.session_for_combined_subscription = st.data;
          //   console.log(this.st_active.terms[0].pivot.id)
        })
        .catch((err) => {
          swal("Error", "Unable to fetch active session", "error");
        })
        .finally(() => {
          this.createSubscriptionLoading = false;
        });
    },

    getTerm(sesid) {

      this.termLoading = true;
      axios
        .get(this.$route("sessionterm.get_term", sesid))
        .then((res) => {
          this.termLoading = false;
          this.term = res.data;
        })
        .catch((err) => {
          this.termLoading = false;
          swal("Error", "Unable to fetch terms", "error");
        });
    },
    createSubscription() {
      this.createSubscriptionLoading = true;
      let arr = this.form.plan.split(/\s+/);
      this.form.id = arr[0]
      this.form.price = arr[1]
      this.form.sub_school_id = this.subschid;
      this.form.tenant_id = this.$page.tenant.id;

      this.form
        .post("/subscription/create")
        .then(({ data }) => {
          this.createSubscriptionLoading = false;
          toastr["success"](
            this.getMessage("createSuccess", ["Subscription"]),
            "Success"
          );
          this.$emit("subscriptionCreated");
          this.closeMe();
        })
        .catch((err) => {
          this.createSubscriptionLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Subscription"]),
            "error"
          );
        });
    },

    createMultipleSubscription() {
      this.createSubscriptionLoading = true;
      let arr = this.form.plan.split(/\s+/);
      this.form.id = arr[0]
      this.form.price = arr[1]
      this.form.sub_school_id = this.subschid;
      this.form.tenant_id = this.$page.tenant.id;

      this.form
        .post("/subscription/createMultipleSubscription")
        .then(({ data }) => {
          this.createSubscriptionLoading = false;
          toastr["success"](
            this.getMessage("createSuccess", ["Subscription"]),
            "Success"
          );
          this.$emit("subscriptionCreated");
          this.closeMe();
        })
        .catch((err) => {
          this.createSubscriptionLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Subscription"]),
            "error"
          );
        });
    },

    clearField() {
      this.form.session_id = "";
      this.form.term_id = "";
      this.form.student_limit = "";
      this.form.plan = "";

    },

    closeMe() {
      this.my_modal.hide("create-subscription");
    },
  },
  created() {
    this.getSubSchoolDetails();
    this.getActiveSessions();
    this.getActiveSessionsForCombinedSubscription();
    this.getAllPlansB();
  },
};
</script>