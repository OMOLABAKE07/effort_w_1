<template>
  <div class="main-card card">
    <VueElementLoading :active="EditPlanLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updatePlan">
      <div class="card-body">
        <div class="row">
          
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Name</span>
              </div>
              <input type="text" class="form-control" v-model="plan_details.name" required /><br>
            </div>
            <p class="text-danger ml-2">{{validationError('name')}}</p>
          </div>
            
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Price</span>
              </div>
              <input type="text" class="form-control" v-model="plan_details.price" required />
            </div>
            <p>{{validationError('price')}}</p>
          </div>

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Description</span>
              </div>
              <textarea class="form-control" v-model="plan_details.description" required />
            </div>
            <p>{{validationError('description')}}</p>
          </div>

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Students Limit</span>
              </div>
                  <select  class="form-control custom-select" v-model="plan_details.students_limit" required>
                    <option value="">-- Choose --</option>
                    <option value="0 - 99">0 - 99</option>
                    <option value="1 - 50">1 - 50</option>
                    <option value="51 - 99">51 - 99</option>
                    <option value="100 - 199">100 - 199</option>
                    <option value="200 and above">200 and above</option>
                </select>
            </div> 
            <p>{{validationError('type')}}</p>
          </div>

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
          </div>
          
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
    plan_details: {
      name: "",
      description: "",
      price:"",
      status:"",
      id: ""
    },
    EditPlanLoading : false
    // packages:{},
  }),
  methods: {

    async updatePlan() {
      this.EditPlanLoading = true;
      let data = new FormData();
      data.append("name", this.plan_details.name);
      data.append("description", this.plan_details.description);
      data.append("price", this.plan_details.price);
      data.append("status", this.plan_details.status);
      data.append("id", this.plan_details.id);
      data.append("students_limit", this.plan_details.students_limit);


      this.$inertia
        .visit(this.$route("agent.plan.update"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Error", this.getMessage('editFailed', ['Plan']), "error");
            this.EditPlanLoading = false;
          } else {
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
          }
        }); 

    },


    closeMe() {
      this.my_modal.hide("edit-plan");
    }
  },

  mounted: function() {
    const limit = JSON.parse(this.plan.data);
    this.plan_details = {
      name: this.plan.name,
      description: this.plan.description,
      price: this.plan.price,
      status: this.plan.status,
      id : this.plan.id,
      students_limit: limit.students_limit
    };
  }
};
</script>

<style scoped>
</style>
