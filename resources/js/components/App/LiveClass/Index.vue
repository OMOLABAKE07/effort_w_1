<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div v-if="$page.auth.user.staff || $page.auth.user.is_admin != null">
            <div v-if="$page.auth.user.meeting_url ==null"> 
                <meetingLink/>
            </div>
            <div v-else>
                <liveClass/>
            </div>
        </div>
        <div v-if="$page.auth.user.student">
            <LiveClassStudent/>
        </div>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import meetingLink from "./CreateMeetingLink"
import liveClass from "./LiveClass" 
import LiveClassStudent from "./LiveClassStudent" 


import { library } from "@fortawesome/fontawesome-svg-core";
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

components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    meetingLink,
    liveClass,
    LiveClassStudent,
},

layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Live Class"
    };
  },
data () {
return {
    heading: "Live Class",
    subheading:"Manage Live Class",
    icon: "pe-7s-video icon-gradient bg-happy-fisher",   
}},

mounted(){
    // console.log(this.$page.auth.user);
    
},

}
</script>

<style scoped>

</style>