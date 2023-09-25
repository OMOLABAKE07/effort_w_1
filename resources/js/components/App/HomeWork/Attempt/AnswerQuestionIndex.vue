<template>
  <div>
    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <div class="mb-3">
        <center>
            <b-row class="my-1">
              <b-col sm="5">
              </b-col>
              <b-col sm="2">
                <span class="badge badge-info badge-pill">{{mark}} Mark(s)</span>
              </b-col>
              <b-col sm="5">
              </b-col>
            </b-row>
        </center>
    </div>
        <AnswerQuestionListTile  @sendDataToIndexComponentEvent="getData($event)" :currentQuestion="currentQuestion"
                                :currentAnswer="currentAnswer" :student_answer="student_answer" :key="student_answer"/>
    <div>
        <button type="button" class="btn btn-primary float-right" @click="saveAnswer" v-if="currentQuestion.question">Save</button> 
        <button type="button" class="btn btn-focus float-right mr-3" @click="closeComponent">Cancel</button> 
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import AnswerQuestionListTile from './AnswerQuestionListTile'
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
    AnswerQuestionListTile,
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
        currentAnswer:{},
        student_answer:'',
        answerData:'',
      }
    },
    watch:{
    },
    methods:{
      getAnswer(){
        this.loading = true;
        axios
            .get("/homework/client/get-answer/"+this.currentQuestion.id)
            .then((res) => {
            this.currentAnswer = res.data;
            if (this.currentAnswer) {
              this.student_answer = this.currentAnswer.answer
            }else{
              this.student_answer = '';
            }
            })
            .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.Loading = false;
            });
      },
      closeComponent(){
          this.$emit('CloseEditQuestionComponent')
      },
      getData(event){
        this.answerData = event.stud_answer;
      },
      saveAnswer(){
        var formData = new Form ({
            question: this.currentQuestion,
            chosen: this.answerData,
        })
        formData.post('/homework/client/saveAnswer')
        .then((res) => {
            toastr["success"](this.getMessage("SuccessMessage"),"Success");
            this.$emit('savedSucessfully')
            this.closeComponent();
        })
        .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
        })
      },

    },
    mounted(){
      this.getAnswer();
      this.mark = this.currentQuestion.mark
    }
}
</script>

<style scoped>

</style>