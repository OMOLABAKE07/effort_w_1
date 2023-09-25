<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        
        <!-- Buy More Units Modal  -->
        <b-modal size="md" id="admin-login" hide-footer hide-title>
            
        </b-modal>
    </div>
</template>

<script>
import Main from "@/AModularLayouts/Wrappers/baseLayout";
import PageTitle from "@/AModularLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTh);

const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i>  Mail.',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Chats.',
    value: 'tab2',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">3</i>  SMS.',
    value: 'tab3',
    disabled: false,
  }];

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  layout: (h, page) => h(Main, [page]),
  data (){
    return {
        loading: false,
        heading: "Dashboard",
        subheading: "",
        icon: "pe-7s-cash icon-gradient bg-tempting-azure",
    }
  },

  methods: {
    
  },
  mounted() {
    this.$inertia.visit(this.$route('minipay.academics.school'));
  },
  watch:{

  }
};
</script>
<style scoped>
</style>
