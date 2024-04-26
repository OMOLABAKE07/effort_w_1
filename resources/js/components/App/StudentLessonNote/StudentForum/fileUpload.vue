<template>
    <div>
        <b-row>
            <b-col md="12">

                <!-- HTML block to preview the file -->
                <div id="preview" style="display: flex; justify-content: center; align-items: center;" class="mb-3">
                    <img v-if="filetype == 'image'" :src="url" style="max-width: 100%; max-height: 200px;" />
                    <video v-if="filetype == 'video'" controls style="max-width: 100%; max-height: 200px;">
                        <source :src="url">
                    </video>
                    <audio v-if="filetype == 'audio'" controls style="max-width: 100%; max-height: 200px;">
                        <source :src="url">
                    </audio>
                    <object :data="url" type="" v-if="filetype == 'application' || filetype == 'text'"></object>
                </div>

                <!-- Ipiut field to get the file -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroupFileAddon01"></span>
                    </div>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" id="inputGroupFile01"
                            aria-describedby="inputGroupFileAddon01" @change="onFileChange" :accept="imgType">
                        <label class="custom-file-label" for="inputGroupFile01"></label>
                    </div>
                </div>

            </b-col>
        </b-row>
    </div>
</template>

<script>


export default {
    components: {

    },

    data() {
        return {
            /////component data
            url: null,                      //  variable to hold local path of the file for preview
            fileName: 'Select a File...',   //  default name for the file to be displayed inside the input field      
            filetype: '',                   //  variable to store the file type gotten from splitting the file MIME type (eg. Image, Video)
            fileExt: ''                     //  variable to store the file extension gotten from splitting the file MIME type (eg. Jpeg, Pdf)
        };
    },

    /////component props to be decleared by the parent component
    props: {
        formTitle: String, // title to be used on the form label; gotten from sendChat component      
        imgType: String,
    },

    methods: {
        ////////function to convert file to base64, show file preview and show file name
        onFileChange(e) {
            const file = e.target.files[0];                     //  get the files data array
            const splittedFileType = file.type.split('/')[0];   //  split the file MIME type to get the header type (e.g Image from Image/Jpeg)
            this.filetype = splittedFileType;                   //  store the header type into the file variable  
            const splittedFileExt = file.type.split('/')[1];    //  split the file MIME type to get the header extension (e.g Jpeg from Image/Jpeg)
            this.fileExt = splittedFileExt;                     //  store the header extension into the file variable
            this.$emit('file-type', this.fileExt)               //  emit the file extension to be listened to on the sendchat component

            //////variable to preview file (image local url)
            this.url = URL.createObjectURL(file);

            //////variable to show file name
            this.fileName = file.name;

            /////function to convert to base64
            let reader = new FileReader();
            reader.onloadend = (e) => {
                let photo = e.target;
                this.imgValue = photo.result;
                ////////an event is created and you can listen to this event in any component to get base64 value
                this.$emit('fileInputData', photo.result);
            };
            reader.readAsDataURL(file);
        }
    }
}
</script>