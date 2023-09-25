<template>
    <div class="row">
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 1'">
        <TemplateOne :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 2'">
        <TemplateTwo  :registration_id="registration[0].id"  :sub_school_id ="registration[0].sub_school_id"  :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 3'">
        <TemplateThree  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 4'">
        <TemplateFour  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 5'">
        <TemplateFive  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 6'">
        <TemplateSix  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 7'">
        <TemplateSeven  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 8'">
        <TemplateEight  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 9'">
        <TemplateNine  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 10'">
        <TemplateTen  :registration_id="registration[0].id"  :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 11'">
        <TemplateEleven  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 12'">
        <TemplateTwelve  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
      <div class="col-md-12" v-if="registration[0].result_sample == 'Sample 13'">
        <TemplateThirteen  :registration_id="registration[0].id" :sub_school_id ="registration[0].sub_school_id" :isVerification="'yes'"/>
      </div>
    </div>
  </template>
  
  <script>
  import TemplateOne from '@/components/App/Result/Template/TemplateOne'
  import TemplateTwo from '@/components/App/Result/Template/TemplateTwo'
  import TemplateThree from '@/components/App/Result/Template/TemplateThree'
  import TemplateFour from '@/components/App/Result/Template/TemplateFour'
  import TemplateFive from '@/components/App/Result/Template/TemplateFive'
  import TemplateSix from '@/components/App/Result/Template/TemplateSix'
  import TemplateSeven from '@/components/App/Result/Template/TemplateSeven'
  import TemplateEight from '@/components/App/Result/Template/TemplateEight'
  import TemplateNine from '@/components/App/Result/Template/TemplateNine'
  import TemplateTen from '@/components/App/Result/Template/TemplateTen'
  import TemplateEleven from '@/components/App/Result/Template/TemplateEleven'
  import TemplateTwelve from '@/components/App/Result/Template/TemplateTwelve'
  import TemplateThirteen from '@/components/App/Result/Template/TemplateThirteen';
  
  export default {
    props:{
      registration: Array
    },
    components:{
      TemplateOne,
      TemplateTwo,
      TemplateThree,
      TemplateFour,
      TemplateFive,
      TemplateSix,
      TemplateSeven,
      TemplateEight,
      TemplateNine,
      TemplateTen,
      TemplateEleven,
      TemplateTwelve,
      TemplateThirteen,
    },
    methods:{
  
    },
    mounted(){
  
    }
  }
  </script>
  
  <style>
  
  </style>
  