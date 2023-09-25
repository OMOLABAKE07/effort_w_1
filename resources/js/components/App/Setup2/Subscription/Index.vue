<template>
  <div class="card-body">
    <VueElementLoading :active="false" spinner="line-scale" color="var(--primary)" />
    <b-row>
      <b-col md="6">
        <div class="main-card mb-3 mt-3 card">
          <div class="card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              Select Plan For Nur/Pry School
            </div>
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn"><a id="planInfo" href="#" target="_self" class="badge badge-info badge-pill"><i aria-hidden="true" class="fa fa-question"></i></a> <!----></div>
                <b-popover :target="'planInfo'"
                          :placement="'right'"
                          title="Subscribe"
                          triggers="hover focus"
                          :content="'To subscribe, select any of the available plans below and proceed to payment on your preferred selection.'">
                </b-popover>
          </div>
          <div class="card-body">
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Current Session</span>
              </div>
              <input type="text" value="2019/2020" class="form-control" disabled>
            </div>

            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Current Term</span>
              </div>
              <input type="text" value="First Term" class="form-control" disabled>
            </div>

            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Students Population</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="plan_detail_a.student_limit"
                @change="getAllPlansA()">
                <option value>-- Choose Students Population Range --</option>
                <option value="1 - 50">1 - 50</option>
                <option value="51 - 99">51 - 99</option>
                <option value="100 - 199">100 - 199</option>
                <option value="200 and above">200 and above</option>              
              </select>
            </div>
            
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text" v-show="planAction_a">Available Plans</span>
                <span class="input-group-text" v-show="planActionLoading_a"><i class="fa fa-spinner fa-spin"></i></span>
              </div>
              <select
                class="form-control custom-select"
                v-model="plan_detail_a.id"
                @change="getPlanA()"
              >
                <option value>-- Select Plan --</option>
                <option v-for="pln in plans_a" :key="pln.id" :value="pln.id">{{pln.name}}</option>
              </select>
            </div>
            
            <VueElementLoading :active="loading_a" spinner="line-scale" color="var(--primary)" />
            <div class="card-border mb-3 card card-body border-primary" v-show="showPlanA">
              <h5 class="card-title">{{plan_a.name}} (&#8358;{{plan_a.price | toNumber}})</h5>
              <p>
                {{plan_a.description}}
                <!-- <br />
                <b>Students Limit:</b> 550 -->
              </p>
              <div class="row">
                <div class="col-sm-6">
                  <button class="border-0 btn-transition btn btn-outline-primary" @click="showModuleA();">{{text_a}}</button>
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
              <br/>
              <button
                type="button"
                class="btn-shadow align-items-center btn btn-primary"
              >Generate Invoice</button>
            </div>
          </div>
        </div>
      </b-col>
      <b-col md="6">
        <div class="main-card mb-3 mt-3 card">
          <div class="card-header">
            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
              Select Plan For Secondary School
            </div>
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn"><a id="planBInfo" href="#" target="_self" class="badge badge-info badge-pill"><i aria-hidden="true" class="fa fa-question"></i></a> <!----></div>
                <b-popover :target="'planBInfo'"
                          :placement="'right'"
                          title="Subscribe"
                          triggers="hover focus"
                          :content="'To subscribe, select any of the available plans below and proceed to payment on your preferred selection.'">
                </b-popover>
          </div>
          <div class="card-body">
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Current Session</span>
              </div>
              <input type="text" value="2019/2020" class="form-control" disabled>
            </div>

            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Current Term</span>
              </div>
              <input type="text" value="First Term" class="form-control" disabled>
            </div>

            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text">Students Population</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="plan_detail_b.student_limit"
                @change="getAllPlansB()"
              >
                <option value>-- Choose Student Population Range --</option>
                <option value="1 - 50">1 - 50</option>
                <option value="51 - 99">51 - 99</option>
                <option value="100 - 199">100 - 199</option>
                <option value="200 and above">200 and above</option>              
              </select>
            </div>

            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-show="planAction_b">Available Plans</span>
                <span class="input-group-text" v-show="planActionLoading_b"><i class="fa fa-spinner fa-spin"></i></span>
              </div>
              <select
                class="form-control custom-select"
                v-model="plan_detail_b.id"
                @change="getPlanB()"
              >
                <option value>-- Select Plan --</option>
                <option v-for="pln in plans_b" :key="pln.id" :value="pln.id">{{pln.name}}</option>
              </select>
            </div>
            <br />
            <VueElementLoading :active="loading_b" spinner="line-scale" color="var(--primary)" />
            <div class="card-border mb-3 card card-body border-primary" v-show="showPlanB">
              <h5 class="card-title">{{plan_b.name}} (&#8358;{{plan_b.price | toNumber}})</h5>
              <p>
                {{plan_b.description}}
            
              </p>
              <div class="row">
                <div class="col-sm-6">
                  <button
                    class="border-0 btn-transition btn btn-outline-primary"
                    @click="showModuleB()"
                  >{{text_b}}</button>
                </div>
              </div>
              <div class="row" v-if="showTextB == true">
                 <div class="col-sm-6" v-for="pc in package_plan_b" :key="pc.id">
                  <ul>
                    <li>
                      <b>{{pc.pac_name}}</b>
                        <ul v-for="md in pc.modules" :key="md.id">
                          <li>{{md.mod_name}}</li>
                        </ul>
                    </li>
                  </ul>
                </div>
              </div>
              <br />
              <button
                type="button"
                class="btn-shadow align-items-center btn btn-primary"
              >Generate Invoice</button>
            </div>
          </div>
        </div>
      </b-col>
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