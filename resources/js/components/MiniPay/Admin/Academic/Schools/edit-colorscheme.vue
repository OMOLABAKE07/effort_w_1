<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="changeColor">
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <CustomColorPicker
              :user="user"
              v-on:selectedTenantColorSide="getSelectedColorSide($event)"
              v-on:selectedTenantColorHead="getSelectedColorHead($event)"
              v-on:selectedTenantColorBody="getSelectedColorBody($event)"
            />
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn btn-primary btn-lg float-right">Save</button>
        <button
          v-if="show !='setup'"
          type="button"
          class="mr-2 btn btn-link btn-sm float-right"
          @click="closeMe"
        >Cancel</button>
      </div>
    </form>
  </div>
</template>

<script>
import Vue from "vue";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import CustomColorPicker from "@/AgentLayouts/Components/CustomColorPicker.vue";

export default {
  props: {
    user: Object,
    my_modal: Object,
    show: String,
    type: String,
  },
  components: {
    CustomColorPicker,
    VueElementLoading,
  },
  data: function () {
    return {
      loading: false,
      sidecolor: "",
      headcolor: "",
      bodycolor: "",
      institution: {},
    };
  },
  methods: {
    closeMe() {
      this.$bvModal.hide("school-color");
    },
    getInstitution() {
      axios
        .get(this.$route("app.school"))
        .then((res) => {
          this.institution = res.data;
          // console.log(this.institution);
        })
        .catch((err) => {
          //   swal("Error", "unable to get data", "error");
          // console.log("error");
        });
    },
    //function to get selected color
    getSelectedColorSide(data) {
      this.sidecolor = data;
    },
    getSelectedColorHead(data) {
      this.headcolor = data;
    },
    getSelectedColorBody(data) {
      this.bodycolor = data;
    },
    changeColor() {
      this.loading = true;
      let formData = new FormData();
      formData.append("headcolor", this.headcolor);
      formData.append("sidecolor", this.sidecolor);
      formData.append("bodycolor", this.bodycolor);
      formData.append("type", this.type);
      formData.append("id", this.institution.sch_title);

      ///use axios to send post request
      axios({
        method: "post",
        url: this.$route("app.school.updatecolor", this.institution.sch_title),
        data: formData,
      })
        .then((response) => {
          //handle success
          this.loading = false;
          toastr["success"]("Updated Successfully", "Update Successful"); 
          this.closeMe()
          eventBus.$emit('colourChanged');

        })
        .catch((response) => {
          //handle error
          this.loading = false;
          this.$swal("Error", "No change happened", "error");
        });
    },
  },
  mounted: function () {
    this.getInstitution();
  },
};
</script>

<style scoped>
</style>
