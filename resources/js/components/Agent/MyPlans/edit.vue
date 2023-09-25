<template>
  <div class="main-card card">
    <VueElementLoading :active="EditPlanLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updatePlan">
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Display Name</span>
              </div>
              <input type="text" class="form-control" v-model="form.display_name" required /><br>
            </div>
            <p class="text-danger ml-2">{{validationError('name')}}</p>
          </div>
            
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Price</span>
              </div>
              <input type="text" class="form-control" v-model="form.price" required />
            </div>
            <p>{{validationError('price')}}</p>
          </div>
<!-- 

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
                  <select  class="form-control custom-select" v-model="plan_details.status" required>
                  <option value="">-- choose --</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
            </div> 
            <p>{{validationError('status')}}</p>
          </div> -->
          
        </div>


      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
    name: "edit-plan",
  props: {
    plan: {},
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data: () => ({
    form:new Form( {
      display_name: "",
      price:"",
      plan_id:"",
      id: ""
    }),
    EditPlanLoading : false
    // packages:{},
  }),
  methods: {

   updatePlan() {
      this.EditPlanLoading = true;
      // let data = new FormData();
      // data.append("display_name", this.plan_details.display_name);
      // data.append("price", this.plan_details.price);
      // data.append("plan_id", this.plan_details.plan_id);
      // data.append("id", this.plan_details.id);


      axios
        .post("/agent/my_plan/update", this.form)
        .then((data) => {
            this.$swal(
              "Done",
              this.getMessage('editSuccess', ['Plan']),
              "success"
            );
            this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: []
            });
        }).catch((error) => {
          this.$swal("Error", error.response.data.message, "error");
          this.EditPlanLoading  = false;
        });

    },


    closeMe() {
      this.my_modal.hide("edit-plan");
    }
  },

  mounted: function() {
    this.form = {
      display_name: this.plan.display_name,
      price: this.plan.price,
      plan_id: this.plan.plan_id,
      id : this.plan.id
    };
  }
};
</script>

<style scoped>
</style>
