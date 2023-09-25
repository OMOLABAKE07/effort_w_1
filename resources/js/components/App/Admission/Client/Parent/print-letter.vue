<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 mt-3 card" style="margin-top:35px !important;" id="printSection" ref="clickR">
        <VueElementLoading :active="appFormLoading" spinner="line-scale" color="var(--primary)"/>
            <div class="card-body">
                <vue-easy-print tableShow ref="easyPrint">
                    <PrintHeaderInfo/>
                    <div v-html="admission_letter">
                    </div> 
                </vue-easy-print>
                <button @click="printPage()" class="btn btn-lg btn-success px-lg-5 btn-shadow" v-if="printBtn == true"><span class="fa fa-print"></span> Print Admission Letter</button>
            </div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import admitToClass from '@/components/App/Admission/Admin/AdmissionProcessing/Partials/admit-to-class';
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';
import vueEasyPrint from "vue-easy-print";


library.add(faTh);

export default {
    props: {
        admission_letter: String,
        parent: {}
    },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        PrintHeaderInfo,
        "font-awesome-icon": FontAwesomeIcon,
        'vue-easy-print' : vueEasyPrint,
    },
    layout: (h, page) => h(Main, [page]),
    data(){
        return {
            subheading: "Process application form for set batches",
            icon: "pe-7s-user icon-gradient bg-tempting-azure",
            appFormLoading: false,
            my_modal: Object,
            prospDetails:'',
            states:{},
            getLgaLoading: false,
            lgas: {},
            classes: {},
            headerName: '',
            studyModes: {},
            printBtn:true
        }
    },

    methods: {
        

        //  function to get all LGAs for a selected state
        getLga(data) {
            this.getLgaLoading = true;
            axios
                .get(this.$route("app.lgas", data))
                .then((res) => {
                    this.lgas = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Local Govt Data ", "error");
                })
                .finally(() => {
                    this.getLgaLoading = false;
                });
        },
        printPage() {
            this.$refs.easyPrint.print();
        //   this.$htmlToPaper("printSection");
         },
    },
    created(){

    },
    
};
</script>
<style scoped>
</style>
