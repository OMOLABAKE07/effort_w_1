<template>
  <div>
   <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
           {{subheading}}
        </div>
      </div>  
        <div>
            <div class="card-hover-shadow-2x mb-3 card pt-4" style="overflow-x:hidden">
                <div v-if="current.subject_name" class="row mb-4 px-3" style="border-bottom: 1px solid #dddddd !important">
                    <div class="col-md-6" >
                        <div class="card mb-3 widget-content" style="height:80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Subject:</div>
                                    <div class="widget-heading">Topic:</div>
                                    <div class="widget-heading">Sub Topic:</div>
                                </div>
                                <div class="widget-content-left">
                                    <div class="widget-subheading">
                                      <span> {{current.subject_name}} </span>
                                    </div>
                                    <div class="widget-subheading">
                                      <span> {{current.topic}} </span>
                                    </div>
                                     <div class="widget-subheading pl-1">
                                      <span> {{current.sub_topic}} </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" >
                        <div class="card mb-3 widget-content" style="height:80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">No of time's streamed  </div>
                                </div>
                                <div class="widget-content-right">
                                    <div class="widget-numbers text-success">
                                        <span>{{user_streammed.watch_count ? Number(user_streammed.watch_count) :0}}</span>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" >
                        <div class="card mb-3 widget-content" style="height:80px">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left">
                                    <div class="widget-heading">Last time streamed  </div>
                                </div>
                                <div class="widget-content-right">
                                    <div class=" text-success">
                                        <span><strong>{{user_streammed.updated_at | moment("dddd, MMMM Do YYYY, h:mm:ss a")}}</strong></span>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-">
                    <div class="card-body">
                        <iframe :src="current.link"
                        style="width:100%"
                        height="550"
                        allowfullscreen>
                        </iframe>
                    </div>
                </div>    
            </div>
        </div>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle.vue";

import { library } from '@fortawesome/fontawesome-svg-core'
import VueElementLoading from "vue-element-loading";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { bus } from "@/app.js"

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)

export default {
  components: {
    PageTitle,
    'font-awesome-icon': FontAwesomeIcon,
    VueElementLoading,
  },
  data() {
    return {
      heading: 'Phet Simulation',
      subheading: 'Viewing Physics simulation',
      icon: 'pe-7s-keypad icon-gradient bg-tempting-azure',
       loading: false,
       current:{},
       user_streammed:[]
     
    }
  },
  mounted() {
      
    
  },
  methods:{
    countAsWatch(d) {
      let payload ={
        user_id: this.$page.auth.user.id, 
        sim_link: d.id,
      }
      axios.post("/phet/client/simulations/streaming", payload).then(() => {
        this.getUserStreamed(d.id);

      });
    },
    getUserStreamed(id){
      let payload ={
        user_id: this.$page.auth.user.id, 
        sim_link: id,
      }
      axios.post("/phet/client/simulations/streamed/"+this.$page.auth.user.id, payload)
      .then((res) => {
        this.user_streammed = res.data;
      });
    },
    setCurrent(d) {
      this.getUserStreamed(d.id);
      this.current=d;
      setTimeout(() => {
        this.countAsWatch(d);
      }, 10000);
    },
  },
   created (){
      let data = JSON.parse(localStorage.getItem("uxxbxxxi"));
      this.subheading = `Viewing ${data.subject_name} simulation`
      this.setCurrent(data);
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
