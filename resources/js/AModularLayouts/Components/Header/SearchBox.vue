<template>
    <div style="width: 90%;">

        <div class="row sch-name-hide">
            <div>
                <img
                :src="subschool.image"
                :alt="subschool.sub_sch_name ? subschool.sub_sch_name : subschool.sch_name"
                style="height: 50px; width:50px; border: 2px solid #eee; border-radius: 50%;"
                />
            </div>
            <div class="col-md-10 sch-name">{{subschool.sub_sch_name ? subschool.sub_sch_name : subschool.sch_name}}</div>
        </div>

        <!-- <div class="search-wrapper" v-bind:class="{ active: searchOpen }">
            <div class="input-holder">
                <input type="text" class="search-input" placeholder="Type to search"/>
                <button class="search-icon" v-on:click="searchOpen = !searchOpen"><span/></button>
            </div>
            <button class="close" v-on:click="searchOpen = !searchOpen"/>
        </div> -->
    </div>
</template>

<script>
    export default {
        data() {
            return {
                searchOpen: false,
                subschool: {},
                subschid: this.$cookies.get("current_sub_school"),
            }
        },
        methods:{
            getSubSchool(){
                if (this.$cookies.get("current_sub_school")) {
                    this.SSLoading = true;
                    axios
                        .get(this.$route("app.sub-school", this.subschid))
                        .then((res) => {                
                            this.subschool = res.data;                
                        })
                        .catch((err) => {
                            swal("Error", this.getMessage('failedMessage'), "error");
                        })     
                        .finally(() => {
                            this.SSLoading = false;
                        });    
                } else {
                    this.getSchool()
                }               
            },
            getSchool(){
                this.SSLoading = true;
                axios
                    .get(this.$route("minipay.app.school"))
                    .then((res) => {                
                        this.subschool = res.data;                
                    })
                    .catch((err) => {
                        swal("Error", this.getMessage('failedMessage'), "error");
                    })     
                    .finally(() => {
                        this.SSLoading = false;
                    });                
            }
        },
        mounted(){
            this.getSubSchool()
            eventBus.$on('subSchoolFirst', (data)=>{
                this.subschid = data.id
            })
        }
    }
</script>

