<template>
    <div>
     <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
     <form @submit.prevent="UpdateUser">
     <div class="row mb-3 mt-3">

      <div class="col-md-6 mb-4">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">First Name</span>
            </div>
                <input type="text"  class="form-control" v-model="form.fname" name="fname" :class="{ 'is-invalid': form.errors.has('fname') }" required />
                <has-error :form="form" field="fname"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4 ">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Last Name</span>
            </div>
                <input type="text"  class="form-control" v-model="form.lname" name="lname" :class="{ 'is-invalid': form.errors.has('lname') }" required />
                <has-error :form="form" field="lname"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4 ">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Other Name</span>
            </div>
                <input type="text"  class="form-control" v-model="form.mname" name="mname" :class="{ 'is-invalid': form.errors.has('mname') }" required />
                <has-error :form="form" field="mname"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> Phone</span>
            </div>
                <input type="text"  class="form-control"  placeholder="08012345678" v-mask="'###########'" v-model="form.phone" name="phone" :class="{ 'is-invalid': form.errors.has('phone') }" />
                <has-error :form="form" field="phone"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> Email</span>
            </div>
                 <input type="email"  class="form-control" v-model="form.email" name="email" :class="{ 'is-invalid': form.errors.has('email') }" />
                 <has-error :form="form" field="email"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4 ">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Sex</span>
            </div>
                <select 
                      class="custom-select form-control" v-model="form.sex">
                      <option value="male">Male</option>
                      <option value="female">Female</option>
                    </select>
            </div>
        </div>

        <div class="col-md-6 mb-4 ">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">DOB</span>
            </div>
                <input type="date"  class="form-control" v-model="form.dob" required/>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> State</span>
            </div>
                <select
                v-if="form.lgas != null"
                class="form-control custom-select"
                v-model="form.lgas.state_id"
                @change="getLga(form.lgas.state_id)"
              >
                <option value>-- Choose --</option>
                <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
              </select>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> Lga</span>
            </div>
                  <select class="form-control custom-select" v-model="form.lga_id">
                <option>-- Choose --</option>
                <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
              </select>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> Address</span>
            </div>
                <textarea id class="form-control" v-model="form.address" name="address" :class="{ 'is-invalid': form.errors.has('address') }"  ></textarea>
                <has-error :form="form" field="address"></has-error>
            </div>
        </div>

        </div>
        <div class="d-block text-right card-footer">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </div>
      </form>



  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import { text } from '@fortawesome/fontawesome-svg-core';
export default {
  props: {
    my_modal: Object,
    user:Object,
  },
  components: {
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  
  data: function () {
    return {
      filter: {},
      states: {},
      lgas: {},
      PhoneNumber: '',
      form: new Form(
            this.user,
        ),
      instLoading:false,

  }},

  methods: {

    UpdateUser () {
          this.instLoading = true;
          this.form.post('/app/UpdateUser' )
            .then(({ data }) => {
                this.$emit('update-user');
                this.instLoading = false;
                this.closeMe();
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
            })
            .catch((err) => {
                this.instLoading = false;
                console.log(err)
            })
        },

      getAllState() {
      this.instLoading = true;
      axios
        .get(this.$route("app.states"))
        .then(res => {
          this.states = res.data;
        })
        .catch(err => {
          //swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.instloading = false;
        });
    },
     getLga(data) {
       this.instLoading = true;
      axios
        .get(this.$route("app.lgas", data))
        .then(res => {
          this.lgas = res.data;
        })
        .catch(err => {
         // swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => {
            this.instLoading = false;
        });
    },
     closeMe() {
    //   this.$page.errors = {};
      this.my_modal.hide("edit-profile");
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
