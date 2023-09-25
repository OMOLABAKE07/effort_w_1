<template>
  <input
    class="form-control"
    id="agent-phone"
    type="text"
    placeholder="(+234) 801-2345-678"
    v-mask="'(+###) ###-####-###'"
    v-model="agent_details.phone"
    required
  />
</template>

<script>
import Vue from "vue";
import VueMask from "v-mask";
Vue.use(VueMask);
export default {
  props: {
      
  }
};
</script>

<style scoped>
</style>