<template>
    <div>
          <div class="card-hover-shadow-2x mb-3 card">
            <!-- <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Subject Bank/ Class Subject Manager for {{sub_school_name}}
              </div>
            </div> -->
            <!-- <div class="card-body"> -->
              <div class="row">
                  <div class="col-md-6">
                      <SubjectBank  :sub_school_id="sub_school_id" />
                  </div>
                  <div class="col-md-6">
                      <ClassSubject :sub_school_id="sub_school_id" />
                  </div>
                  <div class="col-md-6">
                      <GroupSubject :sub_school_id="sub_school_id" />
                  </div> 
              <!-- </div> -->
              </div>


          </div>
    </div>
</template>
<script>
import SubjectBank from "./SubjectBank/Index";
import ClassSubject from "./ClassSubject/Index";
import GroupSubject from "./GroupSubject/Index";


export default {
  components: {
    SubjectBank,
    ClassSubject,
    GroupSubject
  },
  props:{
      sub_school_id: Number,
      sub_school_name: String
  },
  
  data() {
    return {
      
    }
  }
}
</script>



<style scoped>

</style>