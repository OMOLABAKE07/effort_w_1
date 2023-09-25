<template>
  <div>
      <form>
      <div class="row">
        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Transaction ID</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.orderid"
              disabled
            />
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Payment Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.name"
              disabled
            />
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Amount Paid (NGN)</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.amount_paid"
              disabled
            />
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Description</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.description"
              disabled
            />
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Payment Gateway</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.gateway"
              disabled
            />
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Reference</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.reference"
              disabled
            />
          </div>
        </div>
        
        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Status</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.status"
              disabled
            />
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Date</span>
            </div>
            <input type="text" class="form-control" v-model="form.trans_date" disabled/>
          </div>
        </div>      
      </div>

    </form>
  </div>
</template>

<script>
export default {
    props:{
        transaction:Object
    },
    data() {
        return {
        loading:false,
        form: new Form(
            this.transaction,
        ),
        }
    },

}
</script>

<style scoped>

</style>