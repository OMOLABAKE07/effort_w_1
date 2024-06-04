<template>
  <div class="app-footer">
    <div
      class="app-footer__inner"
      style="background: rgba(255, 255, 255, 0.45)"
    >
        <div class="floating-helpdesk">
            <a href="https://helpdesk.edutams.net" title="helpdesk" target="blank"><div class="floating-helpdesk-button">
                <img src="https://www.freeiconspng.com/thumbs/help-desk-icon/helpdesk-icon-6.png" alt="">
            </div></a>
        </div>
      <div id="WAButton"></div> <br>
      <div class="app-footer-right">
        <b style="margin: auto">Powered By</b>&nbsp;
        <!-- <img :src="'images/tams@2x.png'" width="100px" alt /> -->
        <img :src="'/webassets2/img/partners/wema-logo-text.png'" width="100px" alt />
        <!-- <FooterMenu/> -->
      </div>
    </div>
    <!-- <div class="app-footer__inner">
            <div class="app-footer-left">
                <FooterDots/>
            </div>
            <div class="app-footer-right">
                <FooterMenu/>
            </div>
        </div> -->
  </div>
</template>

<script>
import FooterDots from "./Footer/FooterDots";
import FooterMenu from "./Footer/FooterMenu";

import { library } from "@fortawesome/fontawesome-svg-core";
import { faEllipsisV } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faEllipsisV);
export default {
  name: "Footer",
  components: {
    FooterDots,
    FooterMenu,
  },
  data() {
    return {
      tenant: {}
    }
  },
  methods : {
    TenantRec (data){
      this.tenant = data;
    }
  },
  mounted() {
    eventBus.$on('tenantInfo', this.TenantRec);
    axios.get(this.$route("app.tenant.details")).then((res) => {
      let agentPhone = '';
      let popupTitle = '';

      /** check what type of user logs in **/

      //  if school admin
      if (this.$page.auth.user.is_admin == 2){
        //  remove brackets and dash from phone number for whatsapp readability
        agentPhone = res.data.agent[0].phone.replace(/[()-]/g, "");
        popupTitle = 'Chat with your Technical Support on WhatsApp!';
      }

      //  else if other users
      if (this.$page.auth.user.is_admin == null || this.$page.auth.user.is_admin == 1){
        agentPhone = res.data.tenant.sch_phone.replace(/[()-]/g, "");
        popupTitle = 'Chat with the School Portal Administrator on WhatsApp!';
      }


      //  method to display whatsapp button on page and also connect to whatsapp API
      $(function () {
           $('#WAButton').floatingWhatsApp({
               phone: agentPhone, //WhatsApp Business phone number
               headerTitle: popupTitle, //Popup Title
               popupMessage: 'Hello, how can I help you?', //Popup Message
               showPopup: true, //Enables popup display
               buttonImage: '<img src="https://rawcdn.githack.com/rafaelbotazini/floating-whatsapp/3d18b26d5c7d430a1ab0b664f8ca6b69014aed68/whatsapp.svg" />', //Button Image
               //headerColor: 'crimson', //Custom header color
               //backgroundColor: 'crimson', //Custom background button color
               position: "right" //Position: left | right
           });
       });
    });
  },
};
</script>
<style scoped>
  .floating-wpp{
    bottom: 50px !important;
  }
  .floating-wpp-button {
    width: 50px !important;
    height: 50px !important;
  }
  .floating-helpdesk {
    position: fixed;
    left: auto;
    right: 15px;
    bottom: 110px !important;
    font-size: 14px;
    transition: bottom .2s;
  }

  .floating-helpdesk .floating-helpdesk-button {
    position: relative;
    border-radius: 50%;
    box-shadow: 1px 1px 4px rgb(60 60 60 / 40%);
    transition: box-shadow .2s;
    cursor: pointer;
    overflow: hidden;
    width: 50px;
    height: 50px;
    background-color: #414042;
  }

  .floating-helpdesk .floating-helpdesk-button img {
    position: absolute;
    width: 100%;
    height: auto;
    object-fit: cover;
    top: 50%;
    left: 50%;
    transform: translate3d(-50%,-50%,0);
    border-radius: 50%;
  }
</style>
