<template>
  <div>
    <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="addSubject">
      
      <div class="row mb-3 mt-3">
        <div class="col-md-12 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Subject Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.subject_name"
              name="subject_name"
              :class="{ 'is-invalid': form.errors.has('subject_name') }"
              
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
    sub_school_id: Number,
    
  },
  components: {
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  
  data: function() {
    return {
        form: new Form({
        subject_name: '',
        subject_code: '',
        sub_school_id: this.sub_school_id,       
    }),      
        instLoading: false,
        
    }
  },

  methods: {

      addSubject() {
          this.instLoading = true;
          this.form.post(this.$route("app.subschool.subject.add"))
            .then(({ data }) => {
                this.instLoading = false
                this.$emit('subjectAdded');
                this.closeMe();
                toastr["success"](this.getMessage('SuccessMessage'), "Success"); 
                                
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
                this.instLoading = false
            });
        },
    closeMe() {
      this.$bvModal.hide("addSubject");
    },
  },

  mounted() {
      this.sub_school_id;
  },
};
</script>
