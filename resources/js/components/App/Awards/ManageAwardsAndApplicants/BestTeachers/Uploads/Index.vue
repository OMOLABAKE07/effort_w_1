<template>
  <div class="row">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="col-md-12">
      <div class="card shadow">
        <div class="card-body">
          <div class="alert alert-info" role="alert">
            <h3>
              Kindly scan and attach the following documents to your
              application.
            </h3>
            <ul>
              <li>
                <span class="text-danger">
                  Scanned documents should be in "pdf", "jpg", "jpeg" or "png"
                  format</span
                >
              </li>
              <li>
                <span class="text-danger">
                  CV documents should be in "pdf", "docs" format</span
                >
              </li>
              <li>
                <span class="text-danger">
                  For Credentials uploads, please scan all your credentials into
                  <strong>one</strong> pdf document before upload</span
                >
              </li>
              <li>
                <span class="text-danger">
                  For Publications/Journals uploads, please scan the front and
                  back views of all your Publications/Journals into before
                  upload <strong>one</strong> pdf document</span
                >
              </li>
            </ul>
          </div>
          <div class="row">
            <form @submit.prevent="cvUpload" enctype="multipart/form-data">
              <div class="card ml-4 mb-5">
                <div class="card-body">
                  <h5 for="formFileLg" class="form-label">Upload CV</h5>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange"
                        id="formFileLg"
                        type="file"
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <button class="btn btn-outline-success" type="submit">
                          Submit
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>

            <form @submit.prevent="uploadTRCC" enctype="multipart/form-data">
              <div class="card ml-5 mb-5">
                <div class="card-body">
                  <h5 for="formFileLg" class="form-label">
                    Upload TRCN Certification
                  </h5>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange2"
                        id="formFileLg"
                        type="file"
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <input
                          class="btn btn-outline-success"
                          type="submit"
                          value="Submit"
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="row">
            <form
              @submit.prevent="uploadCredentials"
              enctype="multipart/form-data"
            >
              <div class="card ml-3 mb-5">
                <div class="card-body">
                  <h5 for="formFileLg" class="form-label">Credentials</h5>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange3"
                        id="formFileLg"
                        type="file"
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <input
                          class="btn btn-outline-success"
                          type="submit"
                          value="Submit"
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
            <form
              @submit.prevent="uploadCommendations"
              enctype="multipart/form-data"
            >
              <div class="card ml-3 mb-5 ml-5">
                <div class="card-body">
                  <h5 for="formFileLg" class="form-label">
                    Picture of Awards/Commendation Letter and Community Service
                  </h5>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange4"
                        id="formFileLg"
                        type="file"
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <input
                          class="btn btn-outline-success"
                          type="submit"
                          value="Submit"
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="row m-3">
            <div class="col-md-3"></div>
            <div class="col-md-6">
              <form
                @submit.prevent="uploadPublication"
                enctype="multipart/form-data"
              >
                <div class="card ml-3 mb-5 ml-5">
                  <div class="card-body">
                    <h5 for="formFileLg" class="form-label">
                      Publications/Journals (Front/Back views)
                    </h5>
                    <div class="row">
                      <div class="col-md-9">
                        <input
                          class="form-control form-control-lg"
                          v-on:change="onFileChange5"
                          id="formFileLg"
                          type="file"
                        />
                      </div>
                      <div class="col-md-2 mt-1">
                        <div>
                          <input
                            class="btn btn-outline-success"
                            type="submit"
                            value="Submit"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>

            <div class="col-md-3"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
// import CreateRole from "./Partials/Create";
// import EditRole from "./Partials/Edit";
// import AttachPermission from "./Partials/AttachPermission";
// import ViewPermission from "./Partials/ViewPermissions";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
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
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    // CreateRole,
    // EditRole,
    // ViewPermission,
    // AttachPermission,
  },

  data() {
    return {
      loading: false,
      APloading: false,
      selected_role: Object,
      permissions: [],
      attachPermissions: [],
      roles: [],
    };
  },

  methods: {
    onFileChange(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange2(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange3(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange4(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange5(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    cvUpload(e) {
      this.loading = true;
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(this.route("awards.admin.best_teachers.uploadCV"), formData, {
          headers: {
            "content-type": "multipart/form-data",
          },
        })
        .then((res) => {
          toastr.success("CV Uploaded Successfully");
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload CV");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadTRCC(e) {
      this.loading = true;
      // alert('Working');
      // let currentObj = this;
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(
          this.route("awards.admin.best_teachers.upload_trc_certificate"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("TRC Certificate Uploaded Successfully");
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload TRC Certificate");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadCredentials(e) {
      this.loading = true;
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(
          this.route("awards.admin.best_teachers.upload_credential"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("Credentials Uploaded Successfully");
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload Credentials");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadCommendations(e) {
      this.loading = true;
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(
          this.route("awards.admin.best_teachers.upload_awards"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("file Uploaded Successfully");
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload file");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadPublication(e) {
      this.loading = true;
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(
          this.route("awards.admin.best_teachers.upload_publication"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("Publication Uploaded Successfully");
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload Publication");
          }
        })
        .finally(() => (this.loading = false));
    },
  },

  mounted() {},
};
</script>

<style scoped>
</style>
