<template>
  <div>
      <form @submit.prevent="editPayHistory">
      <div class="row">

        <!-- <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Payment Name</span>
            </div>
            <select class="form-control custom-select" v-model="form.pnid" 
             required>
                <option value="">-- Select Pay Name -- </option>
                <option :value="payname.id" v-for="(payname,index) in paynames" :key="index"> {{payname.name}} </option>
            </select>
          </div>
        </div> -->
        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Amount Paid (NGN)</span>
            </div>
            <input
              type="number"
              class="form-control"
              v-model="form.amount_paid"
              required
            />
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Status</span>
            </div>
            <select class="form-control custom-select" v-model="form.status" required>
                <option value="">-- Select Status --</option>
                <option value="APPROVED">Approved</option>
                <option value="PENDING">Pending</option>
                <option value="DECLINED">Declined</option>
            </select>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Description</span>
            </div>
            <textarea
              type="text"
              class="form-control"
              v-model="form.description"
              required
            />
          </div>
        </div>
     
      </div>
      <div class="d-block text-right card-footer">                
        <button type="submit" class="btn btn-primary btn-sm  float-right" >Save</button>
        <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";

export default {
    props:{
        transaction:Object,
        paynames:Array,
    },
    data() {
        return {
        loading:false,
        form: new Form(
            this.transaction,
        ),
        }
    },
    methods:{
        //edit pay transaction
        editPayHistory() {
            this.loading = true;
            this.form
                .post("/bursary/transaction/edit")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("editSuccess", ["Payment Transaction"]),
                    "Success"
                );
                this.$emit("transact-Edited");
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    err.response.data.message,
                    "error"
                );
                console.log(err)
                });
        },
        closeMe() {
            this.$bvModal.hide("pay-edit");
        },
    },

}
</script>

<style scoped>

</style>