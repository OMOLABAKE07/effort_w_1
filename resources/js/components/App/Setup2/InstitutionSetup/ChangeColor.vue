<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="">
      <div class="card-body">
        <div class="row">
            <div class="col-sm-12">
                <CustomColorPicker :user="user" v-on:selectedTenantColorSide="getSelectedColorSide($event)"  v-on:selectedTenantColorHead="getSelectedColorHead($event)" v-on:selectedTenantColorBody="getSelectedColorBody($event)"/>
            </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import CustomColorPicker from "@/AgentLayouts/Components/CustomColorPicker.vue";


  export default {
   components: {
    VueElementLoading,
    CustomColorPicker
  },
     data() {
            return {
                 loading: false,
                 sidecolor: '',
                 headcolor: '',
                 bodycolor: '',
            }
        },

    /////component props to be decleared by the parent component
    props: {
    my_modal: Object,
    user: Object,
    type: String,
    userPage: String
  },

    methods: {
         /////function to get selected color
        getSelectedColorSide(data) {
        this.sidecolor = data;
        },
        getSelectedColorHead(data) {
        this.headcolor = data;
        },
        getSelectedColorBody(data) {
        this.bodycolor = data;
        },

        
    closeMe() {
      this.my_modal.hide("ChangeColor");
    },
    }
  }
</script>
