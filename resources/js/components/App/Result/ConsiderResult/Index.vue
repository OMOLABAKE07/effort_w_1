<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Consider Result </li>
            </ol>
        </nav>
        <div v-if="$page.auth.user.staff || $page.auth.user.is_admin != null">
            <considerResult/>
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
import considerResult from "./ConsiderResult";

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
    considerResult,
},

layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Result"
    };
  },
data () {
return {
    heading: "Consider Result",
    subheading:"Consider Student Results",
    icon: "pe-7s-news-paper icon-gradient bg-mean-fruit",   
}},

mounted(){
    // console.log(this.$page.auth.user);
    
},

}
</script>

<style scoped>

</style>