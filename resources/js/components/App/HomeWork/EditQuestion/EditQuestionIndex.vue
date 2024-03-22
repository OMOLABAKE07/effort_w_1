<template>
  <div>
    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <div class="mb-3">
        <center>
            <b-row class="my-1">
              <b-col sm="5">
              </b-col>
              <b-col sm="2">
                <b-form-input id="input-small" size="sm" v-model="mark" placeholder="Enter Homework Mark" v-mask="'##'"></b-form-input>
                <i>question obtainable mark</i>
              </b-col>
              <b-col sm="5">
              </b-col>
            </b-row>
        </center>
    </div>
        <editQuestionListTile  @sendDataToIndexComponentEvent="getData($event)" :currentQuestion="currentQuestion"/>
    <div>
        <button type="button" class="btn btn-primary float-right" @click="updateQuestion" v-if="currentQuestion.question">Update</button> 
        <button type="button" class="btn btn-focus float-right mr-3" @click="closeComponent">Cancel</button> 
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import editQuestionListTile from './EditQuestionListTile'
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
    editQuestionListTile,
    VueElementLoading,
    },
    props:{
      homework: Object,
      currentQuestion: Object,
    },
    data() {
      return {
        Loading: false,
        questionData: {} ,
        mark: '',
      }
    },
    watch:{
    },
    methods:{
        closeComponent(){
            this.$emit('CloseEditQuestionComponent')
        },
        getData(event){
          this.questionData = event
        },
        submitQuestion(){
          this.Loading = true;
          var formData = new Form ({
            question: this.questionData.question,
            options: this.questionData.options,
            mark: this.mark,
            homework_style: this.selectedStyleID,
            homework: this.homework.id,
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
              homework: this.homework.id,
              mark: this.mark,
              id: this.currentQuestion.id
            })
            formData.post('/homework/admin/update-question')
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
      this.mark = this.currentQuestion.mark
    }
}
</script>

<style scoped>

</style>