<template>
  <div>
    <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="UpdateInstitution">
      
      <div class="row mb-3 mt-5">
        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.sch_name"
              name="sch_name"
              :class="{ 'is-invalid': form.errors.has('sch_name') }"
              required
            />
            <has-error :form="form" field="sch_name"></has-error>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Acronym</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.sch_title"
              name="sch_title"
              :class="{ 'is-invalid': form.errors.has('sch_title') }"
              disabled
            />
            <has-error :form="form" field="sch_title"></has-error>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Phone</span>
            </div>
            <input
              type="text"
              class="form-control"
              placeholder="(+234)-801-2345-678"
              v-mask="'(+###)-###-####-###'"
              v-model="form.sch_phone"
              name="sch_phone"
              :class="{ 'is-invalid': form.errors.has('sch_phone') }"
              required
            />
            <has-error :form="form" field="sch_phone"></has-error>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Date of Incoporation</span>
            </div>
            <input type="date" class="form-control" v-model="form.incorp_at" name="incorp_at" required :class="{ 'is-invalid': form.errors.has('incorp_at') }"/>
            <has-error :form="form" field="incorp_at"></has-error>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Address</span>
            </div>
            <textarea
              id
              class="form-control"
              v-model="form.sch_address"
              name="sch_address"
              :class="{ 'is-invalid': form.errors.has('sch_address') }"
              required
            ></textarea>
            <has-error :form="form" field="sch_phone"></has-error>
          </div>
        </div>

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Country</span>
            </div>
            <select class="custom-select form-control" name="country" v-model="form.country" required :class="{ 'is-invalid': form.errors.has('country') }">
              <option selected>-- Choose --</option>
              <option value="Nigeria">Nigeria</option>
            </select>
            <has-error :form="form" field="country"></has-error>
          </div>
        </div>        

        <div class="col-md-6 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">State</span>
            </div>
            <select
              v-if="form.lgas != null"
              class="form-control custom-select"
              v-model="form.lgas.state_id"
              @change="getLga(form.lgas.state_id)"
              required
            >
              <option value>-- Choose --</option>
              <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
            </select>
          </div>
        </div>

          <div class="col-md-6 mb-4">
              <div class="input-group">
                  <div class="input-group-prepend">
                  <span class="input-group-text">Lga</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.lga_id" required :class="{ 'is-invalid': form.errors.has('lga_id') }">
                  <option>-- Choose --</option>
                  <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
                  </select>
                  <has-error :form="form" field="lga_id"></has-error>
              </div>
          </div> 

          <div class="col-md-6 mb-4">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Type</span>
              </div>
              <select class="custom-select form-control" name="sch_type" v-model="form.sch_type" required :class="{ 'is-invalid': form.errors.has('sch_type') }">
                <option selected>-- Choose --</option>
                <option value="public">public</option>
                <option value="private">private</option>
              </select>
              <has-error :form="form" field="sch_type"></has-error>
            </div>
          </div>

            <div class="col-md-12">                
                <button type="submit" class="btn btn-primary btn-lg  float-right">Save</button>
                <button v-if="show !='setup'" type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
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
    user: Object,
    inst: {},
    show: String,
  },
  components: {
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  
  data () {
    return {
        form: new Form(
            this.inst,
        ),
        states: {},
        lgas: {},      
        instLoading: false,
        
    }
  },

  methods: {
    
    //function to update institution
    UpdateInstitution() {
      this.instLoading = true;
      this.form
        .post("/school/update")
        .then(({ data }) => {
          this.$emit("update-school");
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
      this.$bvModal.hide("update-school");
    },

    getAllState() {
      this.instLoading = true;
      axios
        .get(this.$route("app.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {
          //swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.instLoading = false;
        });
    },
    getLga(data) {
      this.instLoading = true;
      axios
        .get(this.$route("app.lgas", data))
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
          this.instLoading = false;
        });
    },
  },

  mounted() {
    this.getAllState();
    if(this.form.lgas != null){
        this.getLga(this.form.lgas.state_id)
    }  
  },
};
</script>
