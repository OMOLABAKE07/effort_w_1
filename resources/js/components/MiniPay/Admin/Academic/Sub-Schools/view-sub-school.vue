<template>
  <div class="row">     
    <VueElementLoading :active="SchLoading" spinner="line-scale" color="var(--primary)" />
    <div class="col-md-12">
        <div class="card-shadow-primary card-border mb-3 card">
            <div class="dropdown-menu-header">
                <div class="dropdown-menu-header-inner bg-secondary">
                    <div class="menu-header-image"></div>
                    <div class="menu-header-content">
                        <div class="avatar-icon-wrapper avatar-icon-lg">
                            <div class="avatar-icon rounded btn-hover-shine"><img
                                :src="currentsubsch.image"
                                alt="Avatar 5"></div>
                        </div>
                        <div><h5 class="menu-header-title">{{currentsubsch.sub_sch_name}}</h5></div>
                        <div class="menu-header-btn-pane">
                           <h6 class="menu-header-subtitle">{{currentsubsch.sub_sch_email}}</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="scroll-area-sm">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left center-elem mr-2"><i class="pe-7s-map-marker text-muted fsize-2"></i></div>
                                <div class="widget-content-left">
                                    <div class="widget-heading">{{currentsubsch.sub_sch_address}}</div>
                                </div>                                   
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left center-elem mr-2"><i class="pe-7s-call text-muted fsize-2"></i></div>
                                <div class="widget-content-left">
                                    <div class="widget-heading">{{currentsubsch.sub_sch_phone}}</div>
                                </div>                                   
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left center-elem mr-2"><i class="pe-7s-ticket text-muted fsize-2"></i></div>
                                <div class="widget-content-left">
                                    <div class="widget-heading">{{currentsubsch.sub_sch_title}}</div>
                                </div>                                   
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-left center-elem mr-2"><i class="pe-7s-culture text-muted fsize-2"></i></div>
                                <div class="widget-content-left">
                                    <div class="widget-heading" v-if="currentsubsch.sub_sch_type == 1">Nursery & Primary School</div>
                                    <div class="widget-heading" v-if="currentsubsch.sub_sch_type == 2">Secondary School</div>
                                </div>                                 
                            </div>
                        </div>
                    </li>                                             
                </ul>
            </div>
            <div class="text-center d-block card-footer">
                <button class="border-0 btn-transition btn btn-outline-success" @click="closeMe">Close</button>
            </div>
        </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
export default {
   components: {
      VueElementLoading, 
      VuePerfectScrollbar, 
    },
     props: {
      my_modal: Object,
      currentsubsch: {},
    },
    data: function () {
      return {     
        SchLoading: false,
        states: {},
        lgas: {},
      };
    },

    methods: {
      closeMe() {
          this.my_modal.hide("view-sub-school");
        },
      },
       


};
</script>

<style scoped>
</style>