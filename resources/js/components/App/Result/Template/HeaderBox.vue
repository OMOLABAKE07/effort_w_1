<template>
    <div class="box-div mb-2">
        <div class="box1">
            <table class="table table-sm table-responsive-sm">
                <tr class="stdAvg">
                    <td>Name</td>
                    <th class="align-right">{{userData.users.lname}} {{userData.users.fname}} {{userData.users.mname}} </th>
                </tr>
                <tr class="stdAvg">
                    <td>Gender</td>
                    <th class="align-right text-uppercase">{{userData.users.sex}}</th>
                </tr>
            </table>
        </div>

        <div class="midbox">
            <table class="table table-sm table-responsive-sm">
                <tr>
                    <td>Class</td>
                    <th class="align-right" v-if="type !='noClassDesc' ">{{userData.class_name}} {{userData.arm_name}}</th>
                    <th class="align-right" v-else>{{userData.class_name}}</th>
                </tr>
                <tr>
                    <td>Class Population</td>
                    <th class="align-right">{{population}}</th>
                </tr>
            </table>
        </div>
        <div class="box2">
            <table class="table table-sm table-responsive-sm">
                <tr class="stdAvg" v-if="avg !='noAvg'">
                    <td>Student's Avg</td>
                    <th class="align-right">{{userData.session_term.term_id == 3 ? userData.all_term_average : userData.student_average}}</th>
                </tr>
                <tr class="stdAvg">
                    <td>Session/Term</td>
                    <th class="align-right">{{userData.session_term.session.sesname}} {{userData.session_term.term.term_name}}</th>
                </tr>
            </table>
        </div>
    </div>
</template>

<script>
export default {
  props: {
    userData:Object,
    population:Number,
    type:String,
    avg: String
  },
}
</script>

<style scoped>
.box-div{
    margin: 4px;
}
.box-div > div{
      width: 33.3%;
      min-height: 70px;
      float: left;
      border:2px solid black;
    }
  .table, tr, th,td {
      border: none;
  }
  .box1{
      border:2px solid black;
      margin-bottom:10px;
      border-radius: 8px 0px 0px 8px !important;
  }
  .midbox{
      border:2px solid black;
  }
  .box2{
        border:2px solid black;
        border-radius: 0px 8px 8px 0px  !important;
  }
  .align-right {
      text-align: right;
  }
  @media print{
    .promo{
      display: none;
    }
    .stdAvg{
        font-size: 15px;
    }
  }
</style>
