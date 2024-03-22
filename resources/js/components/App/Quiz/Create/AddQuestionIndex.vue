<template>
  <div>
    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <div class="mb-3">
        <center>
            <b-form-group label="Question Style" v-slot="{ ariaDescribedby }">
            <b-form-radio-group
                v-model="selectedStyle"
                :options="options"
                :aria-describedby="ariaDescribedby"
                name="radio-inline"
            ></b-form-radio-group>
            </b-form-group>
            <b-row class="my-1">
              <b-col sm="5">
              </b-col>
              <b-col sm="2">
                <b-form-input id="input-small" size="sm" v-model="mark" placeholder="Enter Quiz Mark" v-mask="'##'"></b-form-input>
                <i>question obtainable mark</i>
              </b-col>
              <b-col sm="5">
              </b-col>
            </b-row>
        </center>
    </div>

        <addQuestionListTile v-if="selectedStyle == 'Multiple Choice (Tiles)' || selectedStyle == 'Multiple Choice (List)'"  @sendDataToIndexComponentEvent="getData($event)" :currentQuestion="currentQuestion"/>
        <addQuestionShapes v-if="selectedStyle == 'Multiple Choice (Shapes)'" @sendDataToIndexComponentEvent="getData($event)" :currentQuestion="currentQuestion"/>
        <addQuestionTrueFalse v-if="selectedStyle == 'True or False'" @sendDataToIndexComponentEvent="getData($event)" :currentQuestion="currentQuestion"/>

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
import addQuestionShapes from './AddQuestionShapes'
import addQuestionTrueFalse from './AddQuestionTrueFalse'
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
    addQuestionTrueFalse,
    addQuestionShapes,
    VueElementLoading,
    },
    props:{
      quiz: Object,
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
      'selectedStyle':function(){
          this.styles.forEach(s => {
              if (s.name == this.selectedStyle) {
                  this.selectedStyleID = s.id  
              }
          });
      }
    },
    methods:{
        closeComponent(){
            this.$emit('CloseAddQuestionComponent')
        },
        getData(event){
          this.questionData = event
        },
        QuizStyles(){
          this.Loading = true;
          let url = this.$route("quiz.admin.settings.get.style")
          axios
          .get(url)
          .then((res) => {
            res.data.forEach(s => {
                this.styles = res.data
                var style = {text: s.name, value: s.name}
                this.options.push(style)
            }); 
            if (this.currentQuestion.style) {
                this.selectedStyle = this.currentQuestion.style.name
            }  else {
                this.selectedStyle = this.options[0].value    
            }                  
            this.Loading = false;
          })
          .catch((err) => {
            swal("Error", "unable to get categories", "error");
            this.Loading = false;
          })
        },
        submitQuestion(){
          this.Loading = true;
          var formData = new Form ({
            question: this.questionData.question,
            options: this.questionData.options,
            quiz_style: this.selectedStyleID,
            quiz: this.quiz.id,
            mark: this.mark,
          })
           formData.post('/quiz/admin/createQuizQuestion')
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
              options: this.questionData.options,
              mark: this.mark,
              quiz_style: this.selectedStyleID,
              quiz: this.quiz.id,
              id: this.currentQuestion.id
            })
            formData.post('/quiz/admin/updateQuizQuestion')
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
      this.QuizStyles();
    }
}
</script>

<style scoped>

</style>