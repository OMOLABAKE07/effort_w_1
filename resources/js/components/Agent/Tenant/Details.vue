<template>
  <div class="main-card mb-3 card">
    <div class="card-body">
      <div>
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">School Full Name</span>
          </div>
          <input type="text" class="form-control" readonly v-model="tenant_details.tenant_name" />
        </div>
        <br />
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">School Short Name</span>
          </div>
          <input
            type="text"
            class="form-control"
            readonly
            v-model="tenant_details.tenant_short_name"
          />
        </div>
        <br />
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">School Address</span>
          </div>
          <textarea class="form-control"
            readonly v-model="tenant_details.address"></textarea>
          
        </div>
        <br/>
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">Admin Full Name</span>
          </div>
          <input
            type="text"
            class="form-control"
            readonly
            v-model="tenant_details.admin_fname+' '+tenant_details.admin_lname"
          />
        </div>
        <br />
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">Admin Email</span>
          </div>
          <input type="text" class="form-control" readonly v-model="tenant_details.admin_email" />
        </div>
        <br />
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">Admin Phone</span>
          </div>
          <input type="text" class="form-control" readonly v-model="tenant_details.admin_phone" />
        </div>
        <br />
        <div class="alert alert-info">
          <h5>School URL</h5>
          <p>
            <ul>
              <li v-for="domain in tenant_details.domains" :key="domain.id">https://{{domain.domain}}</li>
            </ul>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    tenant: Object,
    my_modal: Object,
  },

  data: () => ({
    tenant_details: Object,
  }),

  mounted: function () {
    axios
      .get("/agent/tenant/" + this.tenant.id)
      .then((response) => {
        this.tenant_details = response.data;
      })
      .catch((error) => {
        console.log(error);
      })
      .finally(() => (this.loading = false));
  },
};
</script>

<style scoped>
</style>