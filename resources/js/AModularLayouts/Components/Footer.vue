<template>
  <div class="app-footer">
    <div
      class="app-footer__inner"
      style="background: rgba(255, 255, 255, 0.45)"
    >
      <div id="WAButton"></div> <br>
      <div class="app-footer-right">
        <p style="margin: auto;">Powered by &nbsp; &nbsp; &nbsp; &nbsp;</p>
        <!-- <img :src="'/images/tams-logo-png.png'"  alt /> -->
        <img :src="tenant.image" alt style="height: 40px" class="rounded-circle" />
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
    bottom: 55px !important;
  }
</style>