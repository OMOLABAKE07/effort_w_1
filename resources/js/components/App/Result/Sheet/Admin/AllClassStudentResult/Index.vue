<template>
    <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div v-if="registrations && (registrations[0].div_code == 'KG' || registrations[0].div_code == 'CRE')">
            <div class="card-header">
                <div class="card-title pt-3" style="font-size: 18px !important"><span v-if="registrations">{{registrations[0].class_name}} {{registrations[0].arm_name}}</span> Result Dossier</div>
                <button class="btn-actions-pane-right btn btn-lg btn-alternate px-5" @click="printKgResult"> <span class="fa fa-print mr-3"></span> Print</button>
            </div>
            <vue-easy-print tableShow ref="kgPrint">
                <div>
                    <div class="row mt-md-3" v-if="registrations">
                        <div class="col-md-12" v-if="registrations[0].result_sample">
                                <div v-for="reg in registrations" :key="reg.id">
                                    <div class="col-md-12" v-if="reg.result_sample == 'Sample 11'">
                                        <TemplateEleven :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                        <div style="break-after:page"></div>
                                    </div>
                                </div>
                        </div>
                        <div class="col-md-12" v-else>
                            <div class="alert alert-danger">
                                <p>There is NO define Result Template for the Selected Registration Session. </p>
                            </div>
                        </div>
                    </div>
                </div>
            </vue-easy-print>
        </div>
        <div v-else>
            <div  v-if="registrations && (registrations[0].spa_publish == 'yes' && registrations[0].head_of_school_publish == 'yes')">
                <div class="card-header">
                    <div class="card-title pt-3" style="font-size: 18px !important"><span v-if="registrations">{{registrations[0].class_name}} {{registrations[0].arm_name}}</span> Result Dossier</div>
                    <button class="btn-actions-pane-right btn btn-lg btn-alternate px-5" @click="printBulkResult"> <span class="fa fa-print mr-3"></span> Print</button>
                </div>
                <vue-easy-print tableShow ref="bulkPrint">
                    <div>
                        <div class="row mt-md-3" v-if="registrations">
                            <div class="col-md-12" v-if="registrations[0].result_sample">
                                    <div v-for="reg in registrations" :key="reg.id">
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 1'">
                                            <TemplateOne :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 2'">
                                            <TemplateTwo :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 3'">
                                            <TemplateThree :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 4'">
                                            <TemplateFour :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 5'">
                                            <TemplateFive :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 6'">
                                            <TemplateSix :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 7'">
                                            <TemplateSeven :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 8'">
                                            <TemplateEight :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 9'">
                                            <TemplateNine :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 10'">
                                            <TemplateTen :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 11'">
                                            <TemplateEleven :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 12'">
                                            <TemplateTwelve :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                        <div class="col-md-12" v-if="reg.result_sample == 'Sample 13'">
                                            <TemplateThirteen :registration_id="reg.id" :type="'no-header'"/> <br><br>
                                            <div style="break-after:page"></div>
                                        </div>
                                    </div>
                            </div>
                            <div class="col-md-12" v-else>
                                <div class="alert alert-danger">
                                    <p>There is NO define Result Template for the Selected Registration Session. </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </vue-easy-print>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row" v-if="registrations[0].spa_publish != 'yes' || registrations[0].head_of_school_publish != 'yes'">
                        <div class="col-sm-12" v-if="registrations[0].spa_publish != 'yes'">
                            <div class="alert alert-warning">
                            <h3>SPA Approval Notification</h3>
                            <p>This Student Report Sheet is not available at the moment due to the fact that the SPA have not approved all the scores</p>
                            </div>
                        </div>
                        <div class="col-sm-12" v-if="registrations[0].head_of_school_publish != 'yes'">
                            <div class="alert alert-warning">
                            <h3>HoS Approval Notification</h3>
                            <p>This Student Report Sheet is not available at the moment due to the fact that the School Head have not Published all the scores</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import TemplateConstructor from '@/components/App/Result/Sheet/Templates/TemplateConstructor'
import Main from "@/AppLayouts/Wrappers/baseLayout";
import vueEasyPrint from "vue-easy-print";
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
import TemplateThirteen from '@/components/App/Result/Template/TemplateThirteen'

export default {
  components: {
    VueElementLoading,
    Spinner,
    toastr,
    TemplateConstructor,
    'vue-easy-print' : vueEasyPrint,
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
    TemplateThirteen
  },
  props:['class_description_id', 'session_term_id'],
  data(){
    return {
      my_reg_terms:[],
      refresh_key:0,
      registrations: {},
      loading: false,
      filters:{
        registration: false
      },
    }
  },
  methods:{
    getClassStudentsRegistration(){
        this.loading = true
        axios
            .post(this.$route('result.admin.dossier.all_class_student_reg'),
                {class_description_id: this.class_description_id, session_term_id: this.session_term_id})
            .then((res) => {
                this.registrations = res.data;
            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
                this.loading = false
            });
    },
    printBulkResult(){
        this.refresh_key = 0;
        this.$refs.bulkPrint.print();
    },
    printKgResult(){
        this.refresh_key = 0;
        this.$refs.kgPrint.print();
    },
    total_number_of_days(){
        this.loading = true;
        let payload={
            details:this.current.days,
        }
        axios.post(this.$route("app.attendance.setup.days_school_is_active"), payload)
        .then(({ data }) => {
            this.loading = false;
            this.$emit('score-created');
            toastr.success("Successfully Added!!!");
            this.closeMe();
        })
        .catch((err) => {
            this.loading = false;
            
            if(err.response.data.message.errors) {
                swal("Error", err.response.data.message, "error");
            this.errorMsg = err.response.data

            }
            else {
                // swal("Error", this.getMessage("createFailed", ['Phet']), "error");
            }
        }).finally(() => {
            this.loading = false;
        });
    },
    get_total_number_of_days(){
        this.loading = true;
        axios
        .get(this.$route("app.attendance.setup.get_days_school"))
        .then((res) => {
            this.current.days = res.data.data;
        })
        .catch((err) => {
            this.$swal("Error", "Error", "error");
        })
        .finally(() => {
            this.loading = false;
        });
    }, 
  },
  mounted(){
    this.getClassStudentsRegistration()
    this.total_number_of_days()
    this.get_total_number_of_days()
  },
  layout: (h, page) => h(Main, [page]),

}
</script>

<style>
@media print{
    @page {
        margin: 0 !important;
    }
    .card {
        box-shadow: none !important
    }
    .card-body {
        margin: 10px 0 0 !important;
        padding: 0 !important;
    }
}
</style>
