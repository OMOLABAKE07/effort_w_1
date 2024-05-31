<template>
  <div class="app-footer">
    <div
      class="app-footer__inner"
      style="background: rgba(255, 255, 255, 0.45)"
    >
      <!-- <div class="app-footer-left">
                <FooterDots/>
            </div> -->
      <div class="app-footer-right">
        <b style="margin: auto">Powered By</b>&nbsp;
        <!-- <img :src="'images/tams@2x.png'" width="100px" alt /> -->
        <img :src="'/webassets2/img/partners/wema-logo-text.png'" width="100px" alt />
        <!-- <FooterMenu/> -->
      </div>
    </div>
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
  props: {
    footerbg: String,
  },
};
</script>
