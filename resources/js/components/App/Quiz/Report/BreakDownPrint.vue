<template>
  <div class="card">
    <div class="mb-3">
       <div class="card-body">
            <PrintHeaderInfo/>
           <div class="row justify-content-center mt-4" v-if="breakDown.length">
               <h5 class="mb-5">{{currentexamined.fullname}} Quiz Report</h5>
               <div class="col-md-8 mb-4">
                    <div class="row">
                        <div class="col-4">
                            <p>Total Questions: &nbsp; &nbsp; <b>{{questioncount}}</b></p>
                        </div>
                        <div class="col-4">
                            <p>Time Spent: &nbsp; &nbsp; <b>{{currentexamined.timeSpent}}</b> </p>
                        </div>
                        <div class="col-4">
                            <p>Quiz Score: &nbsp; &nbsp; <b>{{totalMark}}</b></p>
                        </div>
                        <div class="col-4">
                            <p>Score: &nbsp; &nbsp; <b>{{correctAnswer}}</b></p>
                        </div>
                        <div class="col-8">
                            <p>Time Started: &nbsp; &nbsp; <b>{{currentexamined.time_started | moment("dddd, Do MMM. YYYY, h:mm a")}}</b></p>
                        </div>
                    </div>
               </div>
               <div class="print-btn">
                    <div class="d-block text-right">
                        <button type="button" class="btn btn-focus btn-lg" @click="printPage">Print Score</button>
                    </div>
               </div>
                <div class="col-md-12">
                   <div class="row">
                        <div class="col-md-12">
                            <div v-for="(c, index) in breakDown" :key="index">
                                <!-- <template #header>
                                    <h6 class="mb-0"><b>Question {{index+1}}</b></h6>  &nbsp;  &nbsp; <b-badge pill variant="info">{{c.mark}} Mark(s)</b-badge>
                                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn mt-1">
                                        <span class="badge badge-pill badge-success" v-if="c.chosen_opton == c.correct_opton">
                                            Correct
                                        </span>
                                        <span class="badge badge-pill badge-danger" v-else>
                                            Wrong
                                        </span>        
                                    </div>
                                </template> -->
                                <span class="mr-3" style="font-size: 14px !important">{{index+1}}.</span><span v-html="c.question" style="font-size: 16px !important"></span>
                                <!-- <div class="separator">answer choices</div> --> 
                                <div class="row mt-2 ml-3">
                                    <div class="col-md-3 col-3 mb-3" v-for="(op, index) in JSON.parse(c.options)" :key="index">
                                        <div tabindex="0" class="center-elem breakdown">
                                            <div class="ml-0 mr-3">({{optionAlphabet[index]}})</div>
                                            <div v-if="op.status == true" class="ml-0 mr-3 badge badge-dot badge-dot-xl badge-success"></div>
                                            <div v-if="op.status == false" class="ml-0 mr-3 badge badge-dot badge-dot-xl" 
                                                :class="{'badge-secondary': op.status == false, 'badge-danger': c.chosen_opton == index && op.status == false}"></div>
                                            <div 
                                                :class="{'correct-answer': op.status == true, 
                                                    'wrong-answer': c.chosen_opton == index && op.status == false, 
                                                    'text-underline': c.chosen_opton == index}" 
                                                v-html="op.text">
                                            </div>
                                            <h3 class="mt-2 mr-2 ml-2" v-if="op.shape"> {{ op.shape }}</h3>
                                            <i class="pe-7s-check ml-2" style="color:   #3ac47d; font-weight: bolder !important" v-if="op.status == true"></i>
                                            <i class="pe-7s-close-circle ml-2" style="color: #d92550; font-weight: bolder !important" v-if="c.chosen_opton == index && op.status == false"></i>
                                        </div>
                                    </div>
                                </div>                          
                            </div>
                        </div>                    
                    </div>
               </div>
           </div>
       </div> 
       <div class="d-block text-right mr-5 print-btn">
            <button type="button" class="btn btn-focus btn-lg" @click="printPage">Print Score</button>
        </div> 
    </div>

  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';
export default {
    components:{
        VueElementLoading,
        PrintHeaderInfo,
    },

    props: {
        my_modal: Object,
        currentexamined: Object,
        questioncount: Number,
        totalMark: Number,
        breakDown: Array,
        correctAnswer: Number,
        wrongAnswer: Number
    },
    data() {
        return {
            optionAlphabet: ['A', 'B', 'C', 'D']
        }
    },

    methods:{
        printPage(){
            window.print();
        },
        closeMe() {
            this.my_modal.hide("createName");
        },
    },
    mounted() {
        function removeCSSFallback()
        {
            var ua = navigator.userAgent;
            var isGecko = ua.indexOf('Gecko') > -1 && ua.indexOf('KHTML') === -1 && ua.indexOf('Trident') === -1;
            var isWebKit = ua.indexOf('AppleWebKit') > -1 && ua.indexOf('Chrome') === -1;
            if (isGecko || isWebKit) {
                document.head.removeChild(document.querySelector("style"));
            } else {
                alert("MathML Not Supported!");
            }
        }

        window.addEventListener("DOMContentLoaded", removeCSSFallback, false);
    },
}
</script>

<style scoped>
    .separator {
        display: flex;
        align-items: center;
        text-align: center;
        background-color:  #666666;
        color: #ffffff;
        border-radius: 10px;
    }
    .separator::before, .separator::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #d2d2d2;
        background-color: #ffffff !important;
    }
    .separator::before {
        margin-right: .25em;
    }
    .separator::after {
        margin-left: .25em;
    }
    .scroll-area-xl {
        height: 600px;
        overflow-x: hidden;
    }
    .text-underline{
        text-decoration: underline !important;
    }
    .wrong-answer{
        color: #d92550 !important;
        font-weight: 600 !important;
        font-size: 14px;
    }
    .correct-answer{
        color: #3ac47d !important;
        font-weight: 600 !important;
        font-size: 14px;
    }
    .breakdown p{
        margin: 0 !important;
    }
    p{
        display: inline !important  
    }
    @media print {
        .print-btn, .badge-dot-xl{
            display: none !important;
        }
    }

    /* This Source Code Form is subject to the terms of the Mozilla Public
 * License, v. 2.0. If a copy of the MPL was not distributed with this
 * file, You can obtain one at http://mozilla.org/MPL/2.0/. */

/*
  https://github.com/fred-wang/mathml.css

  This CSS stylesheet is a simplified version of the "MathML for CSS Profile"
  (http://www.w3.org/TR/mathml-for-css/) without CSS table rules that had only
  been implemented in Presto and using new CSS3 selectors and flexboxes.

  We know from Opera's experience that relying exclusively on a fixed set of
  CSS rules to do math layout is not reasonable. This stylesheet is only
  intended to provide some fallback to browsers without MathML support in order
  to make basic mathematical constructions readable, without claim of rendering
  quality.

  This stylesheet must not be loaded in browsers that have MathML support or
  it will mess up the native rendering. You can load this mathml.css file
  conditionally by doing some UA string sniffing:
  https://developer.mozilla.org/en-US/docs/Web/MathML/Authoring#noMathML
*/

@namespace "http://www.w3.org/1998/Math/MathML";

/* math */
math {
    display: inline;
    text-indent: 0;
}
math[display="block"] {
    display: block;
    text-align: center;
}

/* fraction */
mfrac {
    display: inline-table;
    vertical-align: middle;
    border-collapse: collapse;
}
mfrac > * {
    display: table-row;
}
mfrac:not([linethickness="0"]) > *:first-child {
    border-bottom: solid thin;
}

/* sub/sup scripts */
msub > *:nth-child(2), msubsup > *:nth-child(2),
mmultiscripts > *:nth-child(2n+2),
mmultiscripts > mprescripts ~ *:nth-child(2n+3) {
    font-size: 0.8em;
    vertical-align: sub;
}
msup > *:nth-child(2), msubsup > *:nth-child(3),
mmultiscripts > *:nth-child(2n+3),
mmultiscripts > mprescripts ~ *:nth-child(2n+2) {
    font-size: 0.8em;
    vertical-align: super;
}
mprescripts:after {
    content: ";";
}

/* under/over scripts */
munder, mover, munderover {
    display: inline-flex;
    flex-direction: column;
}
munder > *:nth-child(2), munderover > *:nth-child(2) {
    font-size: 0.8em;
    order: +1;
}
mover > *:nth-child(2), munderover > *:nth-child(3) {
    font-size: 0.8em;
    order: -1;
}
munder {
    vertical-align: text-top;
}
mover {
    vertical-align: text-bottom;
}
munderover {
    vertical-align: middle;
}

/* roots */
msqrt, mroot {
    display: inline-flex;
    margin-left: .5em;
    vertical-align: middle;
    border-top: solid thin;
}
msqrt:before, mroot:before {
    margin-left: -.5em;
    content: "\221A";
}
mroot > *:nth-child(2) {
    margin-right: .25em;
    margin-left: -.75em;
    font-size: 0.8em;
    order: -1;
}

/* menclose */
menclose {
  display: inline-table;
  border-collapse: separate;
  border-spacing: 0.4ex 0;
}
menclose[notation*="top"], menclose[notation*="actuarial"] {
  border-top: solid thin;
}
menclose[notation*="bottom"], menclose[notation*="madruwb"] {
    border-bottom: solid thin;
}
menclose[notation*="right"], menclose[notation*="actuarial"],
menclose[notation*="madruwb"] {
    border-right: solid thin;
}
menclose[notation*="left"] {
    border-left: solid thin;
}
menclose[notation*="box"], menclose[notation*="roundedbox"],
menclose[notation*="circle"] {
    border: solid thin;
}
menclose[notation*="roundedbox"] {
    border-radius: 15%;
}
menclose[notation*="circle"] {
    border-radius: 50%;
}
menclose[notation*="horizontalstrike"] {
    text-decoration: line-through;
}

/* table */
mtable {
    display: inline-table;
    vertical-align: middle;
}
mtr {
    display: table-row;
}
mtd {
    display: table-cell;
    padding: 0 0.5ex;
}

/* token elements */
mspace {
    margin: .2em;
}
mi {
    font-style: italic;
}
mo {
    margin-right: .2em;
    margin-left: .2em;
}
ms:before, ms:after {
    content:"\0022";
}
ms[lquote]:before {
    content: attr(lquote);
}
ms[rquote]:after {
    content: attr(rquote);
}

/* mathvariants */
[mathvariant="bold"], [mathvariant="bold-italic"],
[mathvariant="bold-sans-serif"], [mathvariant="sans-serif-bold-italic"] {
    font-weight: bold;
    font-style: normal;
}
[mathvariant="monospace"] {
    font-family: monospace;
    font-style: normal;
}
[mathvariant="sans-serif"],
[mathvariant="bold-sans-serif"], [mathvariant="sans-serif-italic"],
[mathvariant="sans-serif-bold-italic"] {
    font-family: sans-serif;
    font-style: normal;
}
[mathvariant="italic"], [mathvariant="bold-italic"],
[mathvariant="sans-serif-italic"], [mathvariant="sans-serif-bold-italic"] {
    font-style: italic;
}
[mathvariant="normal"] {
    font-style: normal;
}

/* mphantom */
mphantom {
    visibility: hidden;
}

/* merror */
merror {
  outline: solid thin red;
}
merror:before {
  content: "Error: ";
}

/* annotations */
annotation, annotation-xml {
    font-family: monospace;
    display: none;
}
math:hover > semantics > *:first-child,
math:hover > semantics > *:first-child {
    display: none;
}
math:hover annotation {
    display: inline;
}
</style>