<template>
  <div>
    <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="EditSubject">
      
      <div class="row mb-3 mt-3">
        <div class="col-md-12 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"> Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.subject_name"
              name="subject_name"
              :class="{ 'is-invalid': form.errors.has('subject_name') }"
              required
            />
            <has-error :form="form" field="subject_name"></has-error>
          </div>
        </div>

        <div class="col-md-12 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Subject Code</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.subject_code"
              name="subject_code"
              :class="{ 'is-invalid': form.errors.has('subject_code') }"
              required
            />
            <has-error :form="form" field="subject_code"></has-error>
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
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import { text } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";

export default {
  props: {
    my_modal: Object,
    subject:{},
    
  },
  components: {
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  
  data: function() {
    return {
        form: new Form( 
            this.subject,     
    ),      
        instLoading: false,
        
    }
  },

  methods: {


      //function to edit subject
      EditSubject() {
      this.instLoading = true;
      this.form
        .post("/curriculum/subject/editSubject")
        .then(({ data }) => {
          this.$emit("EditSubject");
          this.instLoading = false;
          this.closeMe();
          toastr["success"]("Updated Successfully", "Update Successful");
        })
        .catch((err) => {
          this.instLoading = false;
          swal("Error", this.getMessage("failedMessage"), "error");
        });
    },
    closeMe() {
      this.$bvModal.hide("editSubject");
    },
  },

  mounted() {
      // console.log(this.subject);
  },
};
</script>
