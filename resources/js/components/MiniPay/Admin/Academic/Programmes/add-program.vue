<template>
  <div>
    <VueElementLoading :active="APLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="AddProgram" @keydown="form.onKeydown($event)">
      <div class="row mb-3">
        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Program Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.program_name"
              name="program_name"
              :class="{ 'is-invalid': form.errors.has('program_name') }"
              required
            />
            <has-error :form="form" field="program_name"></has-error>
          </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Division</span>
            </div>
            <select class="form-control custom-select" required v-model="form.division" name="division" :class="{ 'is-invalid': form.errors.has('division') }">
                <option value="">-- choose --</option>
                <option v-for="div in divisions" :key="div.id" :value="div.id">{{div.div_name}}</option>
            </select>
            <has-error :form="form" field="division"></has-error>
            </div>
        </div>

        <div class="col-md-12 mb-3">
          <b-button variant="primary" type="submit" class="float-right">Save</b-button>
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm float-right"
            @click="closeMe"
          >Cancel</button>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    VueElementLoading,
  },
  props: {
    my_modal: Object,
    subschid: '',
  },
  data: function () {
    return {
      form: new Form({
            program_name: '',
            division: '',
      }),
      APLoading: false,
      divisions: {},
    };
  },

  methods: {
    closeMe() {
      this.my_modal.hide("add-program");
    },
    AddProgram() {
      this.APLoading = true;
      this.form
        .post(this.$route("academics.subschool.program.add"))
        .then(({ data }) => {
            this.APLoading = false;
            this.closeMe();
            this.$emit("programUpdated");            
            toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
          this.APLoading = false;
        })        
    },
    getDivision(){
        this.ACLoading = true;
        axios
            .get(this.$route("academics.subschool.divisions", this.subschid))
            .then((res) => {
                this.divisions = res.data;           
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.ACLoading = false;
            });
      },       
  },
  mounted() {
      this.getDivision()
  },
};
</script>

<style scoped>
</style>