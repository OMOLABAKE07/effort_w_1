<template>
  <div class="main-card card">
    <VueElementLoading
      :active="Loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="setResumption">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">This Term Ends On</span>
                  </div>
                <input type="date" class="form-control" v-model="resumptions.closing_date">
              </div>
          </div> 
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Next Term Begins On</span>
              </div>
              <input type="date" class="form-control" v-model="resumptions.resumption_date">
            </div>
          </div>

          <div class="col-sm-12 mt-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Boarding Students Returns On</span>
              </div>
              <input type="date" class="form-control" v-model="resumptions.boarding_resumption_date">
            </div>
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
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  props: {
    my_modal: Object,    
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Set Grade",
    };
  },
  data() {
    return {
      form: new Form({
         end_date : '',
         begin_date: ''
      }),
      Loading: false,
      resumptions:{},
      sesterms: [],
      subschid: this.$cookies.get("current_sub_school"),
      
    };
  },
  methods: {
    setResumption() {
      this.Loading = true;
      this.form.begin_date = this.resumptions.resumption_date
      this.form.end_date = this.resumptions.closing_date
      this.form.boarding_begin_date = this.resumptions.boarding_resumption_date
      this.form
        .post("/sessionterm/set_resumption_and_closing_date")
        .then(({ data }) => {
          this.setGradeLoading = false;
          toastr["success"](
            this.getMessage("SuccessMessage"),
            "Success"
          );
        //   this.$emit("gradeCreated");
          this.closeMe();
        })
        .catch((err) => {
          this.Loading = false;
          this.$swal(
            "Error",
            this.getMessage("failedMessage"),
            "error"
          );
          // console.log(err)
        });
    },
    getResumption() {
        this.Loading = true;
        axios
          .get(this.$route("app.sessionterm.get_resumption_closing_date"))
          .then((res) => {
            this.resumptions = res.data;
          })
          .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
          this.Loading = false;
          });
      },
    closeMe() {
      this.my_modal.hide("set-resumption");
    },
  },
  mounted: function () {
    this.getResumption();
  },
};
</script>
<style scoped>
</style>