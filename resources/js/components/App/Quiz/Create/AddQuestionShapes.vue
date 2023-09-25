<template>
  <div style="padding: 10px;">
    <div class="col-12 col-md-12">
        <div class="row mb-3">
        <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12"> 
                        <div id="editor1"  name="editor1" contenteditable="true" class="optionInputField">
                            <div v-html="question"></div>
                        </div> 
                        <br><br>
                    </div>             
                </div>
                <div class="alert alert-info" style="padding-top: .5rem!important; padding-bottom: .5rem !important">
                    Click on an Option from below to set as Correct Answer
                </div>                
                <draggable tag="div" :list="optionCount" class="row" handle=".handle">
                <div class="col-md-6 mb-3" v-for="(c, index) in optionCount" :key="index">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <h3 v-if="c.status == true" class="mt-2 mr-2"><b-badge pill  variant="success"><i class="pe-7s-check"></i></b-badge></h3>
                            <span class="mt-2 badge badge-dot badge-dot-xl badge-danger mr-2"  @click="setAnswer(index)" style="cursor: pointer;" v-if="c.status == false"></span>
                        </div>
                        <div :id="'optioneditor'+index" contenteditable="true" class="optionInputField">
                            <div v-html="c.text"></div>
                        </div> 
                        <div class="input-group-append handle" style="cursor: move;">
                            <h3 class="mt-2 mr-2 ml-2"> {{ c.shape }}</h3>
                        </div>                           
                    </div>
                </div> 
                </draggable>                  
        </div>
        <!-- <div class="col-12 col-md-6">
            <div class="body">
                <div class="container">
                    <div class="holder">
                        <div class="cont-holder" >
                            <div class="content1">
                                <div class="items" style="overflow:hidden">
                                    <div v-html="form.question11"></div>                                 
                                </div>    
                            </div>
                            <div class="content2" style="width:100%">
                                <a href="#">{{form.answer1}} </a>
                            </div>
                            <div class="content3">
                                <a href="#">{{form.answer2}}</a>
                            </div>
                            <div class="content4">
                                <a href="#">{{form.answer3}}</a>
                            </div>
                            <div class="content5">
                                <a href="#">{{form.answer4}}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div> -->
    </div>     
  </div>

  </div>
</template>

<script>

import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import swal from "sweetalert";
import Trend from "vuetrend";
import draggable from 'vuedraggable';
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
    draggable
},
props:{
    currentQuestion: Object,
},
data () {
    return {
        question:"",            
        singleOption: {
                        status: false,
                        text: '' 
                    },
        optionCount: [{
                        status: true,
                        text: '',
                        shape: '🟨'
                    },
                    {
                        status: false,
                        text: '',
                        shape: '🟢' 
                    },
                    {
                        status: false,
                        text: '',
                        shape: '🔺'
                    },
                    {
                        status: false,
                        text: '',
                        shape: '🔷' 
                    }]     
    }
  }, 
  computed: {
      editor() {
        return this.$refs.myQuillEditor.quill
      }
    },
    methods:{
        closeComponent(){
            this.$emit('CloseAddQuestionComponent')
        },
         sendDataToIndexComponent(){
            this.$emit('sendDataToIndexComponentEvent', {question: this.question, options: this.optionCount})
        },
        inlineEditor(){
            if (this.optionCount[0]) {
                var option = CKEDITOR.inline('optioneditor0'); 
                option.on( 'change', function( evt ) {  
                    eventBus.$emit("QuizOption0", evt.editor.getData());          
                });
            }  
            if (this.optionCount[1]) {
                var option = CKEDITOR.inline('optioneditor1'); 
                option.on( 'change', function( evt ) {  
                    eventBus.$emit("QuizOption1", evt.editor.getData());          
                });
            }                 
            if (this.optionCount[2]) {
                var option = CKEDITOR.inline('optioneditor2'); 
                option.on( 'change', function( evt ) {  
                    eventBus.$emit("QuizOption2", evt.editor.getData());          
                });
            }
            if (this.optionCount[3]) {
                var option = CKEDITOR.inline('optioneditor3'); 
                option.on( 'change', function( evt ) {  
                    eventBus.$emit("QuizOption3", evt.editor.getData());          
                });
            }
            if (this.optionCount[4]) {
                var option = CKEDITOR.inline('optioneditor4'); 
                option.on( 'change', function( evt ) {  
                    eventBus.$emit("QuizOption4", evt.editor.getData());          
                });
            }
        },
        AddMoreOption(){
            if(this.optionCount.length < 5){

                this.optionCount.push(this.singleOption)  
                this.inlineEditor() 

            } else {
                swal("Info", "You cannot have more than 5 (Five) Options", "info");
            }
        },
        deleteOption(index){
            if(this.optionCount.length > 2){
                
                this.optionCount.splice(index,1);
                // return console.log(this.optionCount)
                this.inlineEditor() 

            } else {
                swal("Info", "You cannot have less than 2 (Two) Options", "info");
            }
        },
        setAnswer(index){
            this.optionCount.forEach((e) => {
                e.status = false 
            }); 
            this.optionCount[index].status = true
            this.sendDataToIndexComponent()
        }
    },
  mounted(){
        var editor = CKEDITOR.replace( 'editor1' ); 
        this.inlineEditor() 
        
        editor.on( 'change', function( evt ) {  
            eventBus.$emit("QuizQuestion", evt.editor.getData());          
        });

        eventBus.$on('QuizQuestion', (data)=>{      
            this.question = data
            this.sendDataToIndexComponent()
        })
        eventBus.$on('QuizOption0', (data)=>{      
            this.optionCount[0].text = data
            this.sendDataToIndexComponent()
        })
        eventBus.$on('QuizOption1', (data)=>{      
            this.optionCount[1].text = data
            this.sendDataToIndexComponent()
        })
        eventBus.$on('QuizOption2', (data)=>{      
            this.optionCount[2].text = data
            this.sendDataToIndexComponent()
        })
        eventBus.$on('QuizOption3', (data)=>{      
            this.optionCount[3].text = data
            this.sendDataToIndexComponent()
        })
        eventBus.$on('QuizOption4', (data)=>{      
            this.optionCount[4].text = data
            this.sendDataToIndexComponent()
        })

        // if (this.currentQuestion.question) {
        //     this.optionCount = JSON.parse(this.currentQuestion.options)
        //     this.question = this.currentQuestion.question
        //     this.sendDataToIndexComponent()
        // } else {
        //     this.optionCount = []
        // }
   
  }
}
</script>

<style scoped>

.modal-backdrop {
    background-color: #00000057 !important;
}

.optionInputField{
    position: relative;
    border: 1px solid #101000b3;
    border-radius: 10px;
    padding: 10px 20px 0px;
}

.container {
    padding-top: 6px;
    /* text-align: center; */
}

.holder {
    border-radius: 10px;
    width: 100%;
    height: 100%;
    background-color: rgba(228, 219, 219, 0.721);
    margin: auto;
    padding: 43px 18px 49px 18px;
}

.holder .cont-holder {
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.836);
    border-radius: 3px;
    display: grid;
    grid-template-columns: 1fr;
    grid-template-rows: 2fr 1fr 1fr 1fr 1fr;
}

.content1 {
    /* background-color: red; */
    box-sizing: border-box;
}

.content1 .items {
    padding: 50px;
    word-break: break-all;
}

.content1 .items h6 {
    color: white;
    font-family: Arial, Helvetica, sans-serif;
    text-align: center;
}

.items {
    box-sizing: border-box;
}

.icon {
    box-sizing: border-box;
    text-align: right;
}

a {
    text-decoration: none;
}

.icon i {
    padding-right: 10px;
    padding-bottom: 10px;
    color: white;
}

.content2 {
    background-color: mediumslateblue;
    box-sizing: border-box;
    text-align: center;
    padding-top: 20px;
    border-bottom: 4px solid;
    width: 200px;
    word-break: break-all;
}

.content2  a {
    padding: 60px;
    color: white;
    word-break: break-all;
    /* background-color: blue; */
}

.content3 {
    background-color: rgba(0, 255, 255, 0.582);
    box-sizing: border-box;
    text-align: center;
    padding-top: 20px;
    border-bottom: 4px solid;
    word-break: break-all;
}

.content3 a {
    padding: 60px;
    color: white;
    word-break: break-all;
}

.content4 {
    background-color: rgba(255, 217, 0, 0.829);
    box-sizing: border-box;
    text-align: center;
    padding-top: 20px;
    border-bottom: 4px solid;
    word-break: break-all;
}

.content4 a {
    padding: 60px;
    color: white;
    word-break: break-all;
}

.content5 {
    background-color: lightcoral;
    box-sizing: border-box;
    text-align: center;
    padding-top: 20px;
    border-bottom: 4px solid;
    word-break: break-all;
}
.content2:hover {
    opacity: 0.6;
}
.content3:hover {
    opacity: 0.6;
}
.content4:hover {
    opacity: 0.6;
}
.content5:hover {
    opacity: 0.6;
}

.content5 a {
    padding: 60px;
    color: white;
    word-break: break-all;
}

.ba {
    box-sizing: border-box;
    padding-top: 10px;
    text-align: center;
    display: grid;
    grid-template-columns: 0.1fr 0.1fr;
    grid-template-rows: 1fr 1fr;
    padding-left: 120px;
    grid-column-gap: 10px;
}


.ba .fr button {
    box-sizing: border-box;
    background-color: black;
    padding-top: 7px;
    padding-bottom: 7px;
    border: none;
    border-radius: 3px;
    
}

.ba .fr button a {
    padding: 2px 10px 2px 10px;
    color:white;
}

.ba .fr1 button {
    box-sizing: border-box;
    background-color:gray;
    padding-top: 7px;
    padding-bottom: 7px;
    border: none;
    border-radius: 3px;
    
}

.ba button:hover {
    opacity: 0.3;
}

.ba .fr1 button a {
    padding: 2px 10px 2px 10px;
    color: white;
}

/* MEDIA  */

@media only screen and (max-width: 360px) {
    .holder {
        width: 80%;
    }
    .ba {
        padding-left: 60px;
    }
}

@media only screen and (max-width: 411px) {
    .holder {
        width: 60%;
    }

    .ba {
        padding-left: 30px;
    }
}

@media only screen and (max-width: 320px) {
    .ba {
        padding-left: 0px;
    }
}

@media only screen and (max-width: 375px) {
    .ba {
        padding-left: 10px;
    }
}

@media only screen and (max-width: 414px) {
    .holder {
        width: 70%;
    }
    .ba {
        padding-left: 40px;
    }
}

@media only screen and (max-width: 768px) {
    .ba {
        padding-left: 36px;
    }
}

@media only screen and (max-width: 1024px) {
    .ba {
        padding-left: 80px;
    }
}

@media only screen and (max-width: 540px) {
    .holder {
        width: 50%;
        
    }
    .ba {
        padding-left: 40px;
    }
}

@media only screen and (max-width: 280px) {
    .holder {
        width: 70%;
    }
    .ba {
        padding-left: 0;
    }
    .dowell {
        width: 100%;
    }
    .hey {
        width: 92%;
    }
    .content1 {
        width: 100%;
    }
}

@media only screen and (max-width: 654px) {
    .ba {
        padding-left: 20px;
    }
}

@media only screen and (max-width: 750px) {
    .ba {
        padding-left: 30px;
    }
}

@media only screen and (max-width: 793px) {
    .ba {
        padding-left: 30px;
    }
}

@media only screen and (max-width: 814px) {
    .ba {
        padding-left: 40px;
    }
}

@media only screen and (max-width: 450px) {
    .ba {
        padding-left:20px;
    }
}

@media only screen and (max-width: 343px) {
    .holder {
        width: 80%;
    }
}

@media only screen and (max-width: 268px) {
    .ba {padding-left: 10px;
    }
}

@media only screen and (max-width: 215px) {
    .holder {
        width: 90%;
    }
    .ba {
        padding-left: 2px;
    }
}

@media only screen and (max-width: 354px) {
    .holder {
        width: 80%;
    }
}

@media only screen and (max-width: 568px) {
    .holder {
        width: 50%;
    }
}

@media only screen and (max-width: 611px) {
    .holder {
        width: 60%;
    }
}

@media screen and (max-width: 700px) {
  .body {
    visibility: hidden;
    clear: both;
    float: left;
    margin: 10px auto 5px 20px;
    width: 28%;
    display: none;
  }
}

::-webkit-scrollbar {
  width: 10px;
  border-radius: 10px;
}
/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1; 
}
/* Handle */
::-webkit-scrollbar-thumb {
  background: #888; 
}
/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #555; 
}
.ML__mathlive{
    font-size: 20px;
}
</style>