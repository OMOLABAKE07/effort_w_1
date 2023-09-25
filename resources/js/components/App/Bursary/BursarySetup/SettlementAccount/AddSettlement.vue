<template>
  <div>
      <form>
          <div class="row mb-3 mt-3">
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Revenue Name</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="Revenue Name"
                    required
                    />
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Revenue Code</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="Revenue Code"
                    required
                    />
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Bank Name</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="Bank Name"
                    required
                    />
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Status</span>
                    </div>
                    <select class="form-control">
                        <option value="">--Select Status--</option>
                        <option value="">Active</option>
                        <option value="">Inactive</option>
                    </select>
                </div>
            </div>               
            <div class="col-md-12">                
                <button type="submit" class="btn btn-primary btn-sm  float-right" >Save</button>
                <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
            </div>       
        </div>
      </form>
  </div>
</template>

<script>
export default {
    methods:{
        closeMe() {
            this.$bvModal.hide("add-settle");
        },
    }

}
</script>

<style scoped>

</style>