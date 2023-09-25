<template>
  <div class="main-card card">
    <VueElementLoading
      :active="setGradeLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="UpdateGrade">
      <div class="card-body">
        <div class="row">
          <!-- <div class="col-sm-12 mb-3">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Session</span>
                  </div>
                  <select class="form-control custom-select" v-model="form.session_term_id">
                      <option v-for="st in sesterms" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                  </select>
                  <has-error :form="form" field="sesterm"></has-error>
              </div>
          </div>  -->
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Maximum Mark</span>
              </div>
              <input type="text" class="form-control" v-model="form.max_score">
              <has-error :form="form" field="max"></has-error>
            </div>
            <p style="color:red">{{validationError('max')}}</p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Minimum Mark</span>
              </div>
                <input type="text" class="form-control" v-model="form.min_score">
              <has-error :form="form" field="min"></has-error>
            </div>
            <p style="color:red">{{validationError('min')}}</p>
          </div>
          <div class="col-sm-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Grade</span>
                </div>
                <!-- <select
                    class="custom-select form-control"
                    v-model="form.grade"
                    :class="{ 'is-invalid': form.errors.has('grade') }"
                >
                    <option>-Choose-</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                    <option value="F">F</option>
                </select> -->
                <input type="text" v-model="form.grade" :class="{ 'is-invalid': form.errors.has('grade') }" class="form-control">
                <has-error :form="form" field="grade"></has-error>
                </div>
          </div>
          <div class="col-sm-12 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Grade Point</span>
                </div>
                <input type="number" v-model="form.point" :class="{ 'is-invalid': form.errors.has('point') }" class="form-control">
                <has-error :form="form" field="point"></has-error>
                </div>
          </div>
          
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Remark</span>
              </div>
                <input type="text" class="form-control" v-model="form.remark" :placeholder="'Good'">
              <has-error :form="form" field="remark"></has-error>
            </div>
            <p style="color:red">{{validationError('remark')}}</p>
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
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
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
    grade: Object,    
  },
  components: {
    PageTitle,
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
      form: new Form(this.grade),
      setGradeLoading: false,
      sesterms: [],
      
    };
  },
  methods: {
    UpdateGrade() {
      this.setGradeLoading = true;
      this.form
        .post("/result/admin/grade/update")
        .then(({ data }) => {
          this.setGradeLoading = false;
          toastr["success"](
            this.getMessage("editSuccess", ["Result Grade"]),
            "Success"
          );
          this.$emit("gradeUpdated");
          this.closeMe();
        })
        .catch((err) => {
          this.setGradeLoading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Result Grade"]),
            "error"
          );
          // console.log(err)
        });
    },
     getAllSesTerm(){
            this.setGradeLoading = true;
            axios
            .get(this.$route("sessionterm.get.all-ses-term"))
            .then(res => {            
                this.sesterms = res.data.sesterm;              
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.setGradeLoading = false;
            }); 
        },
    closeMe() {
      this.my_modal.hide("edit-grade");
    },
  },
  mounted: function () {
      this.getAllSesTerm()
  },
};
</script>
<style scoped>
</style>