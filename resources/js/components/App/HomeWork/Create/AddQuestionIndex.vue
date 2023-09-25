<template>
  <div>
    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <div class="mb-3">
        <center>
            <b-row class="my-1">
              <b-col sm="5">
              </b-col>
              <b-col sm="2">
                <b-form-input id="input-small" size="sm" v-model="mark" placeholder="Enter Homework Mark"></b-form-input>
                <i> Obtainable Mark</i>
              </b-col>
              <b-col sm="5">
              </b-col>
            </b-row>
        </center>
    </div>
        <addQuestionListTile  @sendDataToIndexComponentEvent="getData($event)" :currentQuestion="currentQuestion"/>
    <div>
        <button type="button" class="btn btn-primary float-right" @click="updateQuestion" v-if="currentQuestion.question">Update</button> 
        <button type="button" class="btn btn-primary float-right" @click="submitQuestion" v-else>Submit</button> 
        <button type="button" class="btn btn-focus float-right mr-3" @click="closeComponent">Cancel</button> 
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import addQuestionListTile from './AddQuestionListTile'
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import swal from "sweetalert";
import Trend from "vuetrend";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    components: {
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    addQuestionListTile,
    VueElementLoading,
    },
    props:{
      homework: Object,
      currentQuestion: Object,
    },
    data() {
      return {
        styles: [],
        Loading: false,
        selectedStyle: '',
        selectedStyleID: '',
        options: [],
        questionData: {},
        mark: 1,
      }
    },
    watch:{
    },
    methods:{
        closeComponent(){
            this.$emit('CloseAddQuestionComponent')
        },
        getData(event){
          this.questionData = event
        },
        submitQuestion(){
          this.Loading = true;
          var formData = new Form ({
            question: this.questionData.question,
            homework: this.homework.id,
            mark: this.mark,
          })
           formData.post('/homework/admin/create-question')
            .then((res) => {
              toastr["success"](this.getMessage("SuccessMessage"),"Success");
              this.closeComponent()              
            })
            .catch((err) => {
              swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
              this.Loading = false;
            });
        },
        updateQuestion(){
            this.Loading = true;
            var formData = new Form ({
              question: this.questionData.question,
              mark: this.mark,
              homework: this.homework.id,
              id: this.currentQuestion.id
            })
            formData.post('/homework/admin/updateHomeworkQuestion')
              .then((res) => {
                toastr["success"](this.getMessage("SuccessMessage"),"Success");
                this.closeComponent()              
              })
              .catch((err) => {
                swal("Error", this.getMessage("failedMessage"), "error");
              })
              .finally(() => {
                this.Loading = false;
              });
        }
    },
    mounted(){
    }
}
</script>

<style scoped>

</style>