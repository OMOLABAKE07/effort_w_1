<template>
  <div class="main-card card">
    <VueElementLoading
      :active="createMessage"
      spinner="line-scale"
      color="var(--primary)"
    />
    
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="input-group mb-2">
              <div class="input-group-prepend">
                <span class="input-group-text">To</span>
              </div>
              <input autocomplete="off" type="text" v-model="form.receiver" 
                    @keyup="searchRecipient" @keyup.enter="searchedRecipient" 
                    class="form-control input-circle-right" 
                    placeholder="Search for Recipients..."
              >
            </div>
            <span v-for="(sel, index) in selectedRecipient" :key="sel.id" class="badge badge-pill badge-secondary mr-2 mb-2">
              {{sel.email}} <button type="button" @click="removeRecipient(index)" class="btn btn-xs py-0"><b>X</b></button>
            </span>
            <div class="panel-footer bg-light" v-if="recipients.length" style="position:absolute; z-index:1000;  cursor:pointer">
                <ul class="list-group">
                    <li v-for="recipient in recipients" :key="recipient.id" class="list-group-item" id="hover" @click="setCurrRecipient(recipient)">
                        {{recipient.fullname + '  '+ ' - '+'  ' + '('+ recipient.userId + ')'}}
                    </li>
                </ul>
            </div>
            <p></p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Subject</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.subject"
              >
                <option value="">-Select Subject-</option>
                <option v-for="pac in packages" :key="pac.id" :value="pac.pac_code">{{pac.pac_name}}</option>
                <option value="general">General</option>
              </select>
            </div>
            <p></p>
          </div>
          <div class="col-sm-12">
            <quill-editor v-model="form.content"
                ref="myQuillEditor"
                :options="editorOption">
            </quill-editor>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="saveSelections"><i class="fa fa-paper-plane mr-2"></i> Send Message</button>
      </div>
    
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import { quillEditor } from 'vue-quill-editor';
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  props: {
    my_modal: Object,
    sessions: {},
    programmes:{},
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    quillEditor,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Add Session/Term",
    };
  },
  data() {
    return {
        createMessage: false,
        form: {
            receiver: '',
            content: '',
            subject: ''                     
        },
        recipients: {},
        selectedRecipient: [],
        editorOption: {
        // some quill options
        },
        editorConfig: {
        // The configuration of the editor.
        },
        packages:{}
    }
  },
  methods: {
    // function to search recipients to be added to class (returns 5 at a time)
    searchRecipient(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("messaging.mail.users");
        axios
            .post(uri, { filters: this.form.receiver})
            .then((res) => {
                this.recipients = res.data;
                this.recipients.forEach(recipient => {
                    if(recipient.mname == null){
                        Object.assign(recipient, { fullname: recipient.lname + '  ' + recipient.fname   });
                    }     else{
                        Object.assign(recipient, { fullname: recipient.lname + '  ' + recipient.fname + '  ' + recipient.mname   });
                    } 
                    if(recipient.user_id == null){
                      Object.assign(recipient, { userId: recipient.phone});
                    } else {
                      Object.assign(recipient, { userId: recipient.user_id});
                    }         
                });    
            })
            .catch((err) => {
                toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
            this.recipients = [];
    },
    // function to search recipients to be added to class on pressing Enter key (returns 1 at a time)
    searchedRecipient(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("messaging.mail.searched_users");
        axios
            .post(uri, { filters: this.form.receiver})
            .then((res) => {
                this.recipients = res.data;
                this.recipients.forEach(recipient => {
                    if(recipient.mname == null){
                        Object.assign(recipient, { fullname: recipient.lname + '  ' + recipient.fname   });
                    }     else{
                        Object.assign(recipient, { fullname: recipient.lname + '  ' + recipient.fname + '  ' + recipient.mname   });
                    } 
                    if(recipient.user_id == null){
                      Object.assign(recipient, { userId: recipient.phone});
                    } else {
                      Object.assign(recipient, { userId: recipient.user_id});
                    }         
                }); 
                
                // checks if the user has been selected already and shows an error alert if true
                if (res.data[0]){
                    if(this.selectedRecipient.length == 0) {
                        this.selectedRecipient.push(res.data[0]);
                    } else {
                        let valObj = this.selectedRecipient.filter(function(elem){
                            if(elem.id == res.data[0].id) return elem.id;
                        });

                        if(valObj.length > 0){
                            toastr['error']('User added already', "error");
                        } else {
                            this.selectedRecipient.push(res.data[0]);
                        }
                    }
                }
                this.form.receiver = '';
                this.recipients = [];
                this.loading = false
            })
            .catch((err) => {
                toastr['error'](this.getMessage("fetchError", ['User']), "error");
            })
    },
    
    //  function to add the selected recipient to the recipients array
    setCurrRecipient(data){
        if(this.selectedRecipient.length == 0) {
            this.selectedRecipient.push(data);
        } else {
            // checks if the user has been selected already and shows an error alert if true
            let valObj = this.selectedRecipient.filter(function(elem){
                if(elem.id == data.id) return elem.id;
            });

            if(valObj.length > 0){
                toastr['error']('User added already', "error");
            } else {
                this.selectedRecipient.push(data);
            }
        }
        this.recipients = [];
        this.form.receiver = '';
    },
    
    //  function to remove a recipient from the recipients array
    removeRecipient(id){
      this.selectedRecipient.splice(id, 1)
    },
    // function to pass selected user / set of users to the server for saving 
    saveSelections(){
        this.createMessage = true;
        axios
            .post(this.$route("messaging.mail.save"),
            {
                subject: this.form.subject,
                message: this.form.content,
                receivers: this.selectedRecipient
            })        
            .then((res) => {
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.recipients = [];
                this.$emit('message-added', res.data);
                this.closeMe()
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
              this.createMessage = false;
            })
    },
    
    //  function to get packages attached to the plan the school sunscribed to
    getPackages(){
      this.createMessage = true;
      axios
          .get(this.$route('messaging.mail.packages'))
          .then(response => {
            this.packages = response.data;
          })
          .catch(err => {

          })
          .finally(() => {
            this.createMessage = false;
          })
    },
    closeMe() {
      this.my_modal.hide("create-message");
    },
  },
  mounted(){
    this.getPackages();
  },
  computed: {
    editor() {
        return this.$refs.myQuillEditor.quill
    }
  }
}
</script>
<style lang="css">
  @import '~quill/dist/quill.core.css';
  @import '~quill/dist/quill.snow.css';
  @import '~quill/dist/quill.bubble.css';

  .ql-editor{
      min-height: 150px !important;
  }
</style>