<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission.setup')">Admission Setup</inertia-link></li>
          <li v-show="type=='admission-letter'" class="breadcrumb-item active" aria-current="page">Admission letter editor</li>
          <li v-show="type=='app-instruction'" class="breadcrumb-item active" aria-current="page">Application Instruction Editor</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <VueElementLoading :active="editorLoading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon lnr-cog icon-gradient bg-plum-plate"></i>
            <span v-show="type=='admission-letter'">Admission Letter Editor for {{name}}</span>
            <span v-show="type=='app-instruction'">Application Instruction Editor for {{name}}</span>&nbsp;
          <b-badge href="#" variant="info" id="admEditor" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'admEditor'"
          :placement="'right'"
          title="Edit Admission documents Help"
          triggers="hover focus"
          :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
        ></b-popover>
        <div class="card-body">
            <div class="alert alert-info">
              Please Add `@` sign while creating the Application instruction or Admission letter (for example [@address], [@surname], 
              [@firstname], [@middlename], [@email], [@formnum], [@progoffered], [@entrancescore], [@session], [@schooldivison], 
              [@institution], [@date_treated], [@classname])
              <button @click="$bvModal.show('sample-letter')" class="btn btn-dark ml-3 mt-2">View Snapshot</button>
            </div>
            <quill-editor v-model="content"
                ref="myQuillEditor"
                :options="editorOption">
            </quill-editor>
        </div>
        <div class="d-block text-right card-footer">
            <inertia-link class="btn btn-light btn-md mr-2" :href="$route('app.admission.setup')"> 
              Go Back
            </inertia-link>
            <button 
              v-show="type=='admission-letter'" type="button" class="btn btn-primary btn-md" @click="saveAdmDocs"
            >Update Admission Letter</button>
            <button 
              v-show="type=='app-instruction'" type="button" class="btn btn-primary btn-md" @click="saveAdmDocs"
            >Update Application Instructions</button>
        </div>
      </div>
    </div>

    <b-modal size="lg" id="sample-letter" hide-footer title="Sample Admission Letter">
      <div class="alert alert-info">
        <strong>Note!</strong> Zoom your browser for better visibility.
      </div>
      <img class="img-fluid" src="/images/adm_letter.png" alt="">
    </b-modal>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { quillEditor } from 'vue-quill-editor';
library.add(faTh);

export default {
    props: {
        id: Number,
        type: String,
        name: String,
        contentField: ''
    },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        quillEditor,
    },
    layout: (h, page) => h(Main, [page]),
    data: () => ({
        heading: "Admission Documents Editor",
        // subheading: "Setup ",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        editorLoading: false,
        content: '',
        my_modal: Object,
        editorOption: {
        // some quill options
        },
        editorConfig: {
        // The configuration of the editor.
        },
        headerName: ''
    }),

    methods: {
        //  function to send admission docs content to server
        saveAdmDocs(){
          this.editorLoading = true;
          if(this.type == 'admission-letter'){
            this.headerName = 'Admission Letter'
          }
          if(this.type == 'app-instruction'){
            this.headerName = 'Application Instruction'
          }
          
          let url = this.$route("app.admission.setup.create_admission_docs");
          axios
            .post(url, { 
              id: this.id, 
              type: this.type,
              data: this.content 
            })
            .then((res) => {
              toastr["success"](
                this.getMessage("createSuccess", [this.headerName]),
                "success"
              );
              this.content ='';
            })
            .catch((err) => {
              this.$swal(
                "Error",
                this.getMessage("createFailed", [this.headerName]),
                "error"
              );
            })
            .finally(() => {
              this.$inertia.visit("/admission/setup", { preserveScroll: true });
              this.editorLoading = false;
            });
        },

        closeMe(param) {
        this.$bvModal.hide(param);
        },
    },
    created () {
        this.content = this.contentField
    },
    computed: {
        editor() {
            return this.$refs.myQuillEditor.quill
        }
    },
};
</script>
<style lang="css">
  @import '~quill/dist/quill.core.css';
  @import '~quill/dist/quill.snow.css';
  @import '~quill/dist/quill.bubble.css';

  .ql-editor{
      min-height: 300px !important;
  }
</style>
