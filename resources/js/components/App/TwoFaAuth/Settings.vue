<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="row">
        <div class="col-sm-4">
              <center>
                  <img :src="user.image" alt="Avatar 5" style="width:300px; height:300px; border: 4px solid #eee; border-radius: 15px;"/>
              </center>
        </div>
        <div class="col-sm-8">
           <div class="row">
            <div class="col-sm-12">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                  <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                    2FA Settings
                  </div>
                </div>
                <div class="card-body">
                     <div class="row">              
                        <div class="col-md-12">
                            <h4>GOOGLE 2FA PROFILE SETUP</h4>
                            <p>Two factor authentication (2FA) strengthens access security by requiring two methods 
                            (also referred to as factors) to verify your identity. Two factor authentication protects 
                            against phishing, social engineering and password brute force attacks and secures your 
                            logins from attackers exploiting weak or stolen credentials.</p>

                            <ol v-if="user.google2fa_enable == 'no' ">
                                <li>
                                    Download Google Authenticator From either Play store or App store.
                                    <br/>
                                    <a target="_blank" href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=en"> 
                                    <img class="img" width="80" height="30" src="data:image/png;base64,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"></a>
                                    <a target="_blank" href="https://itunes.apple.com/us/app/google-authenticator/id388497605?mt=8"> 
                                    <img class="img" width="80" height="30" src="data:image/png;base64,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"></a>
                                </li>
                                 <li>Hit the button below to Generate Secrete key</li>
                            </ol>
                            <form class="form-horizontal" method="POST" action="" @submit.prevent="generateSecreteKey" v-if="user.google2fa_enable == 'no' ">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        Generate Secret Key to Enable 2FA
                                    </button>
                                </div>
                            </form>
                            <div v-if="user.google2fa_enable == 'yes' && user.google2fa_verified == 'no'">
                                1. Scan this QR code with your Google Authenticator App. <br/>
                                <img :src="user.QRCODE" alt="" height="200px" width="200px" class="img-thumbnail">
                                <br/>
                                2. Enter the pin from Google Authenticator app:<br/><br/>
                                3. Alternatively, If your 2FA mobile app does not support QR barcodes, enter in the following number: <code>{{ user.google2fa_secret }}</code><br/><br/>
                                <form class="form-horizontal" method="POST" action="" @submit.prevent="enable2fa"> 
                                    <div class="form-group">
                                        <input id="secret" type="password" class="form-control col-md-4" name="secret" v-model="form.secrete" required>
                                    
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        Enable 2FA
                                    </button>
                                </form> 
                            </div>
                            <div v-if="user.google2fa_verified == 'yes'">
                                <div class="alert alert-success">
                                    2FA is currently <strong>enabled</strong> on your account.
                                </div>
                                <p>If you are looking to disable Two Factor Authentication. Please confirm your password and Click Disable 2FA Button.</p>
                                <form class="form-horizontal" method="POST" action="" @submit.prevent="disable2fa">
                                    <div class="form-group">
                                        <label for="change-password" class="control-label">Current Password</label>
                                        <input id="current-password" type="password" class="form-control col-md-4" name="current-password" v-model="form.password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Disable 2FA</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-block text-right card-footer"></div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
     <!-- Edit Profile modal  -->
    
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import chart1 from "@/components/Agent/Dashboards/Analytics/chart1";
import chart2 from "@/components/Agent/Dashboards/Analytics/chart2";
import chart3 from "@/components/Agent/Dashboards/Analytics/chart3";
import Tabs from "vue-tabs-with-active-line";
import ChangePassword from "@/components/App/Profile/ChangePassword.vue";
import EditProfile from "@/components/App/Profile/EditProfile.vue";
import VueCircle from "vue2-circle-progress";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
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
props:{
  user:{},
},
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    chart1,
    chart2,
    chart3,
    Tabs,
    VueCircle,
    EditProfile,
    ChangePassword,

  },
  layout: (h, page) => h(Main, [page]),
  data: function () {
    return {
    heading: "Profile ",
    subheading:
      "Manage Profile Information",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
   
    filetype:'',
   
    img: "",
    QRCODE : '',
    my_modal: Object,
    myUser:{},
    form:{},
    picLoading:false,
    // form: new Form({
    //     img: "",
    //     id: "",
    //     // title: "",
    //   }),


  }},

  methods: {
   disable2fa(){
        this.loading = true;
        axios.post('/2fa/disable', this.form)
        .then(res=>{
            this.user = res.data.data
            toastr["success"]("2FA disabled successfully", "Success");
            this.loading = false;
        }).catch(err=>{
            this.loading = false;
             swal("Password Does not Match", "Error", "error");

        }).finally(f=>{
            this.loading = false;
        })
    },
    enable2fa(){
         this.loading = true;
        axios.post('/2fa/enable', this.form)
        .then(res=>{
             this.loading = false;
             this.user = res.data.data
        }).catch(err=>{
            this.loading = false;
              swal("Invalid Token Supplied", "Error", "error");
            
        })
    },
    generateSecreteKey(){
        this.loading = true;
        axios.get('/2fa/generate-key')
        .then(res=>{
            this.loading = false;
            this.user = res.data
        }).catch(err=>{
            this.loading = false;
        })
    },
  },
  mounted : function(){
    this.myUser = this.user
  }
};
</script>

<style >
 .ratingstyle .Rate__star  {
    padding: 0 !important
  }
</style>