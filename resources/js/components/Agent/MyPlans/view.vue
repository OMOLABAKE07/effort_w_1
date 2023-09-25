<template>
  <div class="card-body">
    <VueElementLoading
      :active="changePlanLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
  
      <div class="input-group mb-3">
            <div class="input-group-prepend">
               <span class="input-group-text">Students Limit</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="limit.students_limit"
                disabled
            >
                <option :value="limit.students_limit">{{limit.students_limit}} Students</option>
            </select>
      </div>

       <!-- <div class="input-group mb-3">
            <div class="input-group-prepend">
               <span class="input-group-text">Display Name</span>
            </div>
            <input type="text" v-model="plans.display_name">
      </div> -->

      <VueElementLoading :active="loading_a" spinner="line-scale" color="var(--primary)" />
      <div class="card-border mb-3 card card-body border-primary">
        <h5 class="card-title">{{plans.display_name}} (&#8358;{{plans.price | toNumber}})</h5>
        <!-- <p>{{plan_a.description}}</p> -->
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
    plans: Object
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
      plan_a: {},
      package_plan_a: {},
      limit: '',
    };
  },
  filters: {
    toNumber(value) {
      return Number(value).toLocaleString();
    },
  },
  methods: {
    showModuleA() {

      if (this.text_a == "View Modules") {
        this.text_a = "Hide Modules";
      } else if (this.text_a == "Hide Modules") {
        this.text_a = "View Modules";
      }
      
      this.showTextA = !this.showTextA;

      axios
        .get(this.$route("agent.plan.package_plan", this.plans.plan_id))
        .then((pck) => {
          // this.loading_a = false;
          this.package_plan_a = pck.data;
        })
        .catch((err) => {
          // this.loading_a = false;
          swal("Error", "Unable to fetch plan-package detail", "error");
        });
    },

    getLimit() {
          this.limit = JSON.parse(this.plans.plan.data);
          
    },

    closeMe() {
      this.my_modal.hide("view-plan");
    },
  },
  created() {
    this.getLimit()
  },
  mounted: function() {
   
  }
};
</script>