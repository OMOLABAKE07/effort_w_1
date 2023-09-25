<template>
  <div class="main-card card">
    <form @submit.prevent="updateTerm">
      <VueElementLoading :active="EditLoading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">

          <div class="row">
            <div class="col-md-12">
                <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Term Name</span>
                </div>
                <input type="text" class="form-control" v-model="current_term.term_name" required /><br>
              </div>
              <p class="text-danger ml-2">{{validationError('term_name')}}</p>  
            </div>

            <div class="col-md-12">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Status</span>
                </div>
                    <select  class="form-control custom-select" v-model="current_term.status" required>
                    <option value="">-- Choose --</option>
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
    name: "edit-term",
  props: {
    current_term: {},
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data: () => ({
    EditLoading : false,
  }),
  methods: {
    async updateTerm() {
      this.EditLoading = true
      let data = new FormData();
      data.append("term_name", this.current_term.term_name);
      data.append("status", this.current_term.status);
      data.append("id", this.current_term.id);

       ///use axios to send post request
        this.$inertia
        .visit(this.$route("agent.term.update"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          this.EditLoading = false;
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Validation Error", this.getMessage('createFailed', ['Term']), "error");
          } else {
            this.$swal(
              "Done",
              this.getMessage("termUpdateSuccess"),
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
      this.my_modal.hide("edit-term");
    }
  },

  mounted: function() {

  }
};
</script>

<style scoped>
</style>
