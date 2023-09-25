<template>
  <div class="main-card mb-4 card shadow-none">
    <div class="card-body">
      <div class="col-md-12">


        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="center" v-if="nomenclature == ''">
          <button class="btn btn-primary btn-lg" @click="syncConfig">Sync Configuration </button>
        </div>
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm" v-if="nomenclature != ''">
            <thead>
                <tr>
                  <th width="3%">#</th>
                  <th>name</th>
                  <th>status</th>
                  <th width="10%">action</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(res, i) in nomenclature" :key="i">
                    <td>{{i + 1}} </td>
                    <td>{{res.position_name}}</td>
                    <td>
                      <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': res.status == 'active',
                                    'badge-danger': res.status == 'inactive' }"> {{res.status}} </div>
                    </td>
                    <td>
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
                                    @click="setCurrent(res); $bvModal.show('edit-nomen') "
                                  >
                                    <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                    <span>Edit</span>
                                  </button>
                                </div>
                                <div v-if="i==0">
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="setCurrent(res); $bvModal.show('preview-signature') "
                                  >
                                    <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                    <span>Preview Signature</span>
                                  </button>
                                </div>
                                <div v-if="i==0">
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="setCurrent(res); $bvModal.show('signature') "
                                  >
                                    <i class="pe-7s-edit icon-gradient bg-primary mr-2"></i>
                                    <span>Change Signature</span>
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                    </td>
                </tr>
            </tbody>
        </table>
      </div>
    </div>
    <!-- edit category modal  -->
        <b-modal id="edit-nomen" hide-footer title="Edit Comment Position name">
          <EditNomenclature :my_modal="this.$bvModal" :nomen="nomen" @nomen-edited="getNomenclature"/>
        </b-modal>

        <!-- preview head of school signature modal  -->
        <b-modal id="preview-signature" hide-footer :title="'Preview ' + nomen.position_name  +'\'s Signature'">
          <div class="card">
            <div class="card-body">
              <div v-if="nomen.signature == null">
                <div class="alert alert-info text-center">
                  <h4>No Signature Uploaded yet</h4>
                </div>
              </div>
              <div v-else>
                <img :src="nomen.signature" alt="Uploaded Sigature" class="img-fluid">
              </div>
            </div>
            <div class="d-block text-right card-footer">
              <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe('preview-signature')">Close</button>
            </div>
          </div>
        </b-modal>

        <!-- change head of school signature modal  -->
        <b-modal id="signature" hide-footer :title="'Change ' + nomen.position_name  +'\'s Signature'">
          <div class="card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
              <change-signature :formTitle="formTitle" :imgType="imgType" v-on:imgData="getImgData($event)"
              :nomen="nomen" @nomen-edited="getNomenclature"/>
            </div>
            <div class="d-block text-right card-footer">
              <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe('signature')">Cancel</button>
              <button type="submit" class="btn btn-primary btn-sm" @click="uploadSignature">SAVE</button>
            </div>
          </div>
        </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import ImageUpload from '@/components/App/Academic/Schools/ImageUpload'
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import EditNomenclature from './EditNomenclature.vue';

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    "change-signature": ImageUpload,
EditNomenclature,
  },
data(){
    return{
      loading:false,
      nomenclature:{},
      nomen:{},
      formTitle: "Upload Signature",
      imgType: "image/x-png,image/gif,image/jpeg",
      fileName: "Select image",
      filetype: "",
      form: new Form({
        signature: '',
        nomenclature: ''
      })
    }
},
methods:{
  getNomenclature(){
    this.loading = true;
    axios
    .post(this.$route("result.get.nomenclature"))
    .then(res => {
      this.nomenclature = res.data;
    this.loading = false;

    })
    .catch(err => {

    this.loading = false;
    })

  },
  syncConfig(){
    this.loading = true;
    axios
    .post(this.$route("result.sync.nomenclature"))
    .then(res => {
      this.getNomenclature();
    this.loading = false;

    })
    .catch(err => {

    this.loading = false;
    })

  },
  setCurrent(cat){
    this.nomen = cat;
  },
  getImgData(data) {
    this.form.signature = data;
  },
  uploadSignature(){
    this.loading = true;
    this.form.nomenclature = this.nomen
    this.form.post(this.$route('result.nomenclature.signature'))
        .then((res) => {
          toastr["success"](
            this.getMessage("createSuccess", ["Head of School Signature"]),
            "success"
          );
          this.closeMe('signature');
          this.getNomenclature();
        })
        .catch((err) => {
          toastr["error"](
            this.getMessage("createFailed", ["Head of School Signature"]),
            "error"
          );
        })
        .finally(() => {
          this.loading = false;
        })
  },
  closeMe(modal_name) {
    this.$bvModal.hide(modal_name);
  },

},
mounted(){
  this.getNomenclature();
}

}
</script>

<style scoped>

</style>
