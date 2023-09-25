<template>
  <div class="main-card card">
    <VueElementLoading
      :active="CreateFAQLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createFAQ">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Question</span>
              </div>
              <textarea class="form-control" v-model="faq.question" required />
            </div>
            <p>{{ validationError("question") }}</p>
          </div>

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Answer</span>
              </div>
              <textarea class="form-control" v-model="faq.answer" required />
            </div>
            <p>{{ validationError("answer") }}</p>
          </div>

          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Link</span>
              </div>
              <textarea class="form-control" v-model="faq.link" required />
            </div>
          </div>

          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="faq.status"
                required
              >
                <option value="">-- choose --</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="inactive">Pending</option>
              </select>
            </div>
            <p>{{ validationError("status") }}</p>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data: () => ({
    faq: {
      name: "",
      description: "",
      price: "",
      status: "",
      students_limit: "",
    },
    CreateFAQLoading: false,
  }),
  methods: {
    async createFAQ() {
      this.CreateFAQLoading = true;
      let data = new FormData();
      data.append("question", this.faq.question);
      data.append("answer", this.faq.answer);
      data.append("link", this.faq.link);
      data.append("status", this.faq.status);

      this.$inertia
        .visit(this.$route("agent.frequently_asked_questions.create"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: [],
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal(
              "Error",
              this.getMessage("createFailed", ["Plan"]),
              "error"
            );
            this.CreateFAQLoading = false;
          } else {
            this.$swal(
              "Done",
              this.getMessage("createSuccess", ["Plan"]),
              "success"
            );
            this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: [],
            });
          }
        });
    },
    closeMe() {
      this.my_modal.hide("create-plan");
    },
  },

  mounted: function () {
    //this.get_referer();
  },
};
</script>

<style scoped>
</style>
