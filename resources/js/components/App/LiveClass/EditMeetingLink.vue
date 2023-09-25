<template>
  <div>
      <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <div class="col-md-12">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-content">
                            <h6 style="line-height: 1.6;">The Live Class module makes use of the Google Meet Plugin. 
                                This therefore will require you <b> generate a one-time link from google meet</b> to organize a live class. 
                                    Kindly follow the simple steps below to do that 👇:
                            </h6><br>
                            <ol style="font-size:14px;">
                                <li>Click <a href="https://meet.google.com" onclick="window.open('https://meet.google.com','popup','width=600,height=600'); return false;">
                                    <strong><u>Here</u></strong></a> to visit google meet.
                                </li><br>
                                <li>On the window that appears , click <b>Start Meeting</b>. You will be redirected to the 'Sign In' page 
                                    to login to google meet. <i>(You can skip this step if you aleady have a google meet account)</i>
                                </li><br>
                                <li>Once you are logged in successfully, click <b>New Meeting</b></li><br>
                                <li>Then select <b>Get Meeting Link</b> from the options that pops up</li><br>
                                <li>Copy the generated link and paste it in the input field below: </li><br><br>
                                <form class="ng-pristine ng-valid" @submit.prevent="createMeetingLink">
                                    <li>
                                    <div class="form-group col-md-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    Meeting Link
                                                </span>
                                            </div>
                                            <input type="url" class="form-control" placeholder="Enter link here" name="link" 
                                                required v-model="form.link">
                                            <!-- @keyup="isDisable" -->
                                        </div>
                                    </div>
                                    </li>
                                    <li>Click 
                                        <button type="submit" class="btn btn-alternate"  ><i class="pe-7s-video"></i> Save </button>
                                        <!-- :disabled="disable" -->
                                    </li>
                                </form>
                                
                            </ol>
                        </div>
                    </div>
                </div>
      </div>
      <div class="d-block text-right card-footer">                
        <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
      </div> 
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";


export default {
components:{
    VueElementLoading,
},

data () {
return {  
    loading: false,
    subschid: this.$cookies.get("current_sub_school"),
    disable:true,
    form: new Form({
            link: "",
            id: this.$page.auth.user.id 
      }),
}},
methods: {
    createMeetingLink() {
            this.loading = true;
            this.form
                .post("/live_class/create")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("createSuccess", ["Meeting Link"]),
                    "Success"
                );
                this.$emit("link-Created");
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    "meeting Link not saved",
                    "error"
                );
                // console.log(err)
                });
    },
    isDisable() {
        if (this.form.link.length > 0) {
            this.disable = false;   
        } else{
            this.disable = true; 
        } 
    },
    closeMe() {
            this.$bvModal.hide("edit-link");
        },   
},

}
</script>

<style scoped>

</style>