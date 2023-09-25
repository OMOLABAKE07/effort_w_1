<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="attachPlan">
      <div class="card-body">
        <div class="alert alert-info">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Plan</span>
            </div>
            <select class="form-control custom-select">
              <option value>--Choose--</option>
              <option
                v-for="plan in plans"
                :key="plan.id"
                :value="plan.id"
              >{{plan.name}}</option>
            </select>
          </div>
          {{validationError('phone')}}
          <br />
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-warning btn-sm">Attach Plan</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  name: "attach-plan",
  props: {
    my_modal: Object,
    plans:Object,
    loading: false
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
      return {
      }
  },
  methods: {
    closeMe() {
      this.my_modal.hide("attach-plan");
    }
  }
};
</script>

<style scoped>
</style>