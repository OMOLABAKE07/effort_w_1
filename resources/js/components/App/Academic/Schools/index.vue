<template>
  <div v-if="userHasPermission('setup.academics.school.view')">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <div class="main-card mb-3 card">
      <div class="card-header">
        <i class="header-icon lnr-laptop-phone icon-gradient " style="background-color: #981d87;"></i>Registered Information
        <div class="ml-2">
          <b-badge href="#" variant="primary" id="reg" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
          <b-popover
            :target="'reg'"
            :placement="'right'"
            title="REGISTERED INFORMATION"
            triggers="hover focus"
            :content="'Click on the action button to update your school information, upload logo, change color scheme and print reg. certificate. Kindly follow the process as specified.'"
          ></b-popover>
        </div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('update-school')"
                v-if="userHasPermission('setup.academics.school.edit')"
              >
                <i class="pe-7s-edit icon-gradient bg-grow-early mr-2"></i>
                <span>Update Information</span>
              </button>
              <button
                type="button"
                tabindex="3"
                class="dropdown-item"
                @click="$bvModal.show('upload-logo')"
                v-if="userHasPermission('setup.academics.school.edit')"
              >
                <i class="pe-7s-photo icon-gradient bg-warning mr-2"></i>
                <span>Upload Logo</span>
              </button>
              <button
                type="button"
                tabindex="1"
                class="dropdown-item"
                @click="$bvModal.show('school-color')"
                v-if="userHasPermission('setup.academics.school.edit')"
              >
                <i class="pe-7s-paint-bucket icon-gradient bg-primary mr-2"></i>
                <span>Change Color Scheme</span>
              </button>
              <button type="button" tabindex="2" class="dropdown-item">
                <i class="pe-7s-print icon-gradient bg-primary mr-2"></i>
                <span>Print Reg. Certificate</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-sm-3">
            <img
              :src="institution.image"
              alt="Avatar 5"
              style="height: 150px; width:150px; border: 4px solid #eee; border-radius: 15px;"
            />
          </div>

          <div class="col-sm-8">
            <div class="col-sm-12">
              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Acronym :</h6>
                  </div>
                  <h6 class="ml-2 text">{{ institution.sch_title }}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Name :</h6>
                  </div>
                  <h6 class="ml-2 text">{{ institution.sch_name }}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Phone Number :</h6>
                  </div>
                  <h6 class="ml-2 text">{{ institution.sch_phone }}</h6>
                </div>
              </div>

              <div class="col-md-12 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <h6 class="ml-1 font-weight-bold">Email :</h6>
                  </div>
                  <h6 class="ml-2 text">{{ institution.sch_email }}</h6>
                </div>
              </div>
              <div class="col-md-12 mb-2">
                <div class="ml-1 badge badge-pill badge-primary badge-primary">Active</div>
              </div>
            </div>
          </div>
        </div>
        <div class="container-fluid bg-primary text-white mt-3 px-3 py-1">
          <p style="margin-bottom:0.2rem !important;" class="font-weight-bold">
            <i class="fa fa-info-circle mr-2"></i> OTHER INFORMATION
          </p>
        </div>
        <div class="row">
          <div class="col-sm-12 mt-3">
            <div class="col-md-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <h6 class="ml-2 font-weight-bold">Date Of Incorporation :</h6>
                </div>
                <h6 class="ml-2 text">{{ institution.incorp_at }}</h6>
              </div>
            </div>

            <div class="col-md-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <h6 class="ml-2 font-weight-bold">Address :</h6>
                </div>
                <h6 class="ml-2 text">{{ institution.sch_address }}</h6>
              </div>
            </div>

            <div class="col-md-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <h6 class="ml-2 font-weight-bold">Country :</h6>
                </div>
                <h6 class="ml-2 text">{{ institution.country }}</h6>
              </div>
            </div>
            <div class="col-md-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <h6 class="ml-2 font-weight-bold">State :</h6>
                </div>
                <h6
                  class="ml-2 text"
                  v-if="institution.lgas != null"
                >{{ institution.lgas.state.stname }}</h6>
              </div>
            </div>
            <div class="col-md-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <h6 class="ml-2 font-weight-bold">LGA :</h6>
                </div>
                <h6 class="ml-2 text" v-if="institution.lgas != null">{{ institution.lgas.lganame }}  </h6>
              </div>
            </div>

            <div class="col-md-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <h6 class="ml-2 font-weight-bold">Color Scheme :</h6>
                </div>
                <div class="w-3 ml-2">
                  <div
                    id="agentcolor"
                    :class="institution.bodycolor == 'null' ? 'bg-heavy-rain' : institution.bodycolor"
                  >
                    <div
                      id="sidecolor"
                      :class="institution.sidecolor == 'null' ? 'bg-heavy-rain' : institution.sidecolor"
                    ></div>
                    <div
                      id="headcolor"
                      :class="institution.headcolor == 'null' ? 'bg-heavy-rain' : institution.headcolor"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Update school modal  here -->
    <b-modal id="update-school" size="lg" hide-footer v-if="userHasPermission('setup.academics.school.edit')">
      <template v-slot:modal-title>
        Update Registration Info.
        <b-badge href="#" variant="info" id="edit-school" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'edit-school'"
        :placement="'right'"
        title="Update Registration Information"
        triggers="hover focus"
        :content="'Here, you can make changes to your school information and click on save button to effect the change.'"
      ></b-popover>
      <EditSchool :inst="institution" @update-school="getInstitution" />
    </b-modal>

    <!-- Update school logo  here -->
    <b-modal id="upload-logo" hide-footer v-if="userHasPermission('setup.academics.school.edit')">
      <template v-slot:modal-title>
        Upload Logo.
        <b-badge href="#" variant="info" id="logo" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'logo'"
        :placement="'right'"
        title="Upload Logo"
        triggers="hover focus"
        :content="'Kindly select your school logo from your system and click on upload to see the effect.'"
      ></b-popover>
      <VueElementLoading :active="picLoading" spinner="line-scale" color="var(--primary)" />
      <ImageUpload
        :formTitle="formTitle"
        :imgType="imgType"
        v-on:imgData="getImgData($event)"        
      ></ImageUpload>
      <div class="d-block text-right card-footer">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe('upload-logo')"
        >Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" @click="changeImage()">Upload</button>
      </div>
    </b-modal>

    <!-- Update color Scheme modal  here -->
    <b-modal id="school-color" size="lg" hide-footer v-if="userHasPermission('setup.academics.school.edit')">
      <template v-slot:modal-title>
        Change School Color Scheme.
        <b-badge href="#" variant="info" id="color-sc     heme" pill>
          <i class="fa fa-question" aria-hidden="true"></i>
        </b-badge>
      </template>
      <b-popover
        :target="'color-scheme'"
        :placement="'right'"
        title="School Color Scheme"
        triggers="hover focus"
        :content="'Here, you can change your web-page colour layout to your own preference.'"
      ></b-popover>
      <EditSchoolColor :user="institution" />
    </b-modal>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ImageUpload from "./ImageUpload.vue";
import EditSchool from "./edit-school";
import EditSchoolColor from "./edit-colorscheme";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

library.add(faTh);
export default {
  props: {
    my_modal: Object,
  },
  components: {
    ImageUpload,
    FontAwesomeIcon,
    EditSchool,
    EditSchoolColor,
    VueElementLoading,
  },
  mounted: function () {
    this.getInstitution();
  },

  data: function () {
    return {
      filter: {},
      states: {},
      lgas: {},
      PhoneNumber: "",
      loading: false,
      picLoading: false,
      Session: "",
      img: "",
      formTitle: "Logo ",
      imgType: "image/x-png,image/gif,image/jpeg",
      fileName: "Select image",
      filetype: "",
      institution: {},
      form: new Form({
        img: "",
        id: "",
        title: "",
      }),
    };
  },

  methods: {
    getImgData(data) {
      this.form.img = data;
      this.form.id = this.institution.id;
      this.form.title = this.institution.sch_title;
    },

    getInstitution() {
      this.loading = true
      axios
        .get(this.$route("app.school"))
        .then((res) => {
          this.institution = res.data;

          //////get school color from agent database
            axios.get("/tenant/" + this.institution.sch_title)
              .then(res => {
                var color = JSON.parse(res.data.color)
                Object.assign(this.institution, {'headcolor': color.headcolor})
                Object.assign(this.institution, {'sidecolor': color.sidecolor})
                Object.assign(this.institution, {'bodycolor': color.bodycolor})

                /////this is just to make the color scheme show (Nothing serious)
                this.institution.sch_address = this.institution.sch_address + ' ' 
                })                
              .catch(err => {
                swal("Error", "No record found ", "error");
              })  
              this.loading = false  

        })
        .catch((err) => {
            swal("Error", err.response.data.message, "error");
            this.loading = false         
        });
    },

    changeImage() {
      this.picLoading = true;
      this.form
        .post("/school/changeimage")
        .then(({ data }) => {
          this.getInstitution()
          this.picLoading = false;
          this.closeMe();
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.picLoading = false;
          swal("Error", "Error", "error");
        });
    },
    closeMe(param) {
      this.$bvModal.hide("upload-logo");
    },
  },
};
</script>
