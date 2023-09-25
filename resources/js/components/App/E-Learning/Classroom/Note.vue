<template>
  <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <b-card class="mb-3 nav-justified" no-body>
            <b-tabs card>
            <b-tab  v-for="(doc, index) in docs" :key="index">
               <template #title>
                    Note  {{ Number(index+1)}} 	&nbsp; <b-badge size="xs" variant="danger" @click="deleteContent(index)" v-if="teacherID == $page.auth.user.id || userHasPermission('elearning.manage.content')">Delete</b-badge>
                </template>
                <VueDocPreview :value="doc" type="office"/>
            </b-tab>
            <!-- <b-tab title="Note 2">
                <VueDocPreview value="https://res.cloudinary.com/crownbirthltd/raw/upload/v1603205106/pmoa5we5vgmtgnw9kpja.docx" type="office" />
                <img src="\images\logo-inverse.png" >
                <VueDocPreview value="\images\pmoa5we5vgmtgnw9kpja.docx" type="office" />
            </b-tab> -->
            </b-tabs>
        </b-card>      
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import VueDocPreview from 'vue-doc-preview'
import toastr from "toastr";
export default {
  components: {
    VueDocPreview,
    VueElementLoading
  },
  props:{
    docs: Array,
    teacherID: String,
    lsID: Number,
  },
  data(){
    return {
      loading: false,
    }
  },
  methods:{
      deleteContent(index){
          this.$swal({
            icon: "warning",
            title: "Delete Content",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.loading = true;
              axios
                .post("/learning/content/delete", {index: index, lsid: this.lsID, type: 'word'})
                .then((data) => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.$inertia.reload({
                    method: "get",
                    data: {},
                    preserveState: false,
                    preserveScroll: false,
                    only: []
                  });
                })
                .catch((error) => {
                  this.$swal("Error", error.response.data.message, "error");
                  this.loading = false;
                });
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }
          });
      }
  },
  mounted(){
    
  }
}
</script>