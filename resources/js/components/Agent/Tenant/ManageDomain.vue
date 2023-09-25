<template>
  <div class="alert alert-info">
    Here we can add other domain for the tenant and also we can do domain masking here
    <br />this current domain for this tenant is
    <code>{{ this.domians }}</code>
  </div>
</template>

<script>
export default {
  props: {
    tenant: Object
  },

  data: () => ({
    domians: Array()
  }),

  mounted: function() {
    axios
      .get("/agent/tenant/domain?id=" + this.tenant.id)
      .then(response => {
        this.domians = response.data;
      })
      .catch(error => {
        console.log(error);
        this.errored = true;
      })
      .finally(() => (this.loading = false));
  }
};
</script>

<style scoped>
</style>