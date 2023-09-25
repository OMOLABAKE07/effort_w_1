<template>
  <div>
    <div class="row justify-content-center" v-show="show">
      <div class="col-md-12">
        <VueElementLoading
          :active="SSLoading"
          spinner="line-scale"
          color="var(--primary)"
        />

        <div class="input-group">
          <select
            class="form-control custom-select"
            v-model="subschid"
            @change="selectSch()"
          >
            <option v-for="ss in subschools" :key="ss.id" :value="ss.id">
              {{ ss.sub_sch_title }}
            </option>
          </select>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

import manageClasses from "@/components/App/Academic/Classes/manage-classes.vue";
import classOrder from "@/components/App/Academic/Classes/class-order.vue";
import VueElementLoading from "vue-element-loading";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    manageClasses,
    classOrder,
    VueElementLoading,
  },
  data() {
    return {
      SSLoading: false,
      selected: [],
      options: ["Nursery & Primary ", "Secondary"],
      selectedValue: [],
      subschools: {},
      disabled: false,
      show: false,
      subschName: "",
      selectsubsch: "",
      subschool: [],
      subschid: this.$cookies.get("current_sub_school"),
    };
  },
  methods: {
    selectSch() {
      this.SSLoading = true;

      this.$inertia
        .post(
          this.$route("app.user.set.subschool"),
          { subschid: this.subschid },
          {
            replace: false,
            preserveState: false,
            preserveScroll: true,
            only: [],
            headers: {},
          }
        )
        .finally(() => {
          eventBus.$emit("subSchoolSelected", { id: this.subschid });
          this.SSLoading = false;
        });
      // axios
      //     .post(this.$route("app.user.set.subschool"), {subschid: this.subschid})
      // .then((res) => {
      //     eventBus.$emit('subSchoolSelected', {'id' : this.subschid})
      // })
      // .catch((err) => {
      //     swal("Error", this.getMessage('failedMessage'), "error");
      // })
      // .finally(() => {
      //     this.SSLoading = false;
      // });
    },
    getSubSchool() {
      this.SSLoading = true;
      axios
        .get(this.$route("app.user.subschools"))
        .then((res) => {
          this.subschools = res.data;
          if (this.subschools.length > 0) {
            this.show = true;
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.SSLoading = false;
        });
    },
  },
  mounted: function () {
    this.getSubSchool();
    eventBus.$on("subSchoolFirst", (data) => {
      this.subschid = data.id;
    });
    eventBus.$on("subSchoolCreatedGLobal", (data) => {
      this.getSubSchool();
    });
  },
};
</script>

<style scoped>
</style>