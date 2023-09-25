<template>
  <div>
    <b-row>
      <b-col md="12">
            <h3> {{currentLesson.topic}} Content</h3>           
            <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
            <!-- Input field to get the file -->
            <!-- <div class="alert alert-info">
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta, dolorem corrupti placeat 
            </div>
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupFileAddon01">Word Document</span>
              </div>
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01" @change="onFileChange($event, 'text')" :accept="'.doc, .docx'">
                <label class="custom-file-label" for="inputGroupFile01">{{fileNameText}}</label>
              </div>
            </div> -->

             <!-- Ipiut field to get the file -->
             <!-- <div class="alert alert-info">
              
            </div> -->
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupFileAddon01">Video Document</span>
              </div>
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01" @change="onFileChange($event, 'video')" :accept="'video/mp4,video/x-m4v,video/*'">
                <label class="custom-file-label" for="inputGroupFile01">{{fileNameVideo}}</label>
              </div>
            </div>
            <center><h3><b>OR</b></h3></center>
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupFileAddon01">Video Link</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="url"
                name="name"
                />
            </div>

            <div class="col-md-12 mb-3">
                <b-button variant="primary" type="submit" class="float-right" @click="addContent">Add</b-button>
                <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>
            </div>
                           
      </b-col>
    </b-row>
  </div>
</template>

<script>

import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";

  export default {
    components: {
      VueElementLoading,
    },
    data() {
      return {
        /////component data       
        videoData: '',
        textData: '',
        fileNameVideo: 'Select a File...',   //  default name for the file to be displayed inside the input field      
        fileNameText: 'Select a File...',   //  default name for the file to be displayed inside the input field 
        Loading: false,  
        url:'',
      };
    },
    
    /////component props to be decleared by the parent component
    props: { 
      my_modal: Object,     
      currentLesson: Object               
    },

    methods: {
        ////////function to convert file to base64, show file preview and show file name
        onFileChange(e, type) {
        const file = e.target.files[0]; 
        if (type == 'video') {
            this.fileNameVideo = file.name;              
        } else {
            this.fileNameText = file.name;
        }
     
        /////function to convert to base64
        let reader = new FileReader();
        reader.onloadend = (e)=>{
            let file = e.target;

            if (type == 'video') {
                this.videoData = file.result;                
            } else {
                this.textData = file.result; 
            }
            
        };
        reader.readAsDataURL(file);        
      },
      addContent(){
          if(this.videoData != '' || this.url != ''){
              this.Loading = true;
              let formData = new Form({
                  videoData: this.videoData,
                  textData: this.textData,
                  ssi : this.currentLesson.ssid,
                  sowi : this.currentLesson.sowid,
                  url: this.url,
              })
                formData
                    .post("/recorded/add/content")
                    .then(({ data }) => {
                    this.Loading = false;
                    toastr["success"](this.getMessage("SuccessMessage"),"Success");
                    this.$emit("contentAdded");
                    this.closeMe();
                    })
                    .catch((err) => {
                    this.Loading = false;
                    this.$swal("Error",err.response.data.message,"error");
                    });
          } else {
            this.$swal("Info", 'Add a Video document or Video Link', "info");
          }
           
      },      
      closeMe() {
        this.my_modal.hide("add-content");
      },
    }
  }
</script>
