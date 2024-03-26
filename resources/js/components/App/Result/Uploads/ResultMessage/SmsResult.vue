<template>
  <div>
    <div class="main-card mb-3">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="mb-3 card p-3">
          <div class="row">
            <div class="col-sm-6 col-md-4 col-xl-4">
              <div
                class="card mt-3 widget-content bg-pink"
                style="height: 130px"
              >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">
                      <h5 class="text-dark font-weight-bold">
                        <strong>Total</strong>
                      </h5>
                    </div>
                    <div class="widget-subheading">
                      <h6 class="text-dark">
                        <strong class="text-dark">Result sent by SMS</strong>
                      </h6>
                    </div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers">
                      <h1 class="font-size-xxl"><strong>300</strong></h1>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-md-4 col-xl-4">
              <div
                class="card mt-3 widget-content bg-pink"
                style="height: 130px"
              >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left">
                    <div class="widget-heading">
                      <h5 class="text-dark font-weight-bold">
                        <strong>Total</strong>
                      </h5>
                    </div>
                    <div class="widget-subheading">
                      <h6 class="text-dark">
                        <strong class="text-dark"
                          >Result sent in active term</strong
                        >
                      </h6>
                    </div>
                  </div>
                  <div class="widget-content-right">
                    <div class="widget-numbers">
                      <h1 class="font-size-xxl"><strong>300</strong></h1>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-4 col-xl-4">
              <div
                class="card no-shadow rm-border bg-transparent widget-chart text-left d-block pt-4"
              >
                <div
                  class="card mb-2 widget-content lightblue"
                  style="height: 70px"
                >
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left">
                      <div class="widget-heading">
                        <h5 class="text-dark font-weight-bold">
                          <strong>Total</strong>
                        </h5>
                      </div>
                      <div class="widget-subheading">
                        <h6 class="text-dark">
                          <strong>Remaining Units</strong>
                        </h6>
                      </div>
                    </div>
                    <div class="widget-content-right">
                      <div class="widget-numbers">
                        <h1 class="font-size-xxl bg-blue p-1">
                          <strong>300</strong>
                        </h1>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="p-2 btn-alternate text-center text-white br">
                  <h5>Buy More Units</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card mb-3">
          <div class="card-body">
            <div class="row mb-3">
              <div data-v-d1e39166="" class="col-md-4 mb-3">
                <div data-v-d1e39166="" class="input-group">
                  <div data-v-d1e39166="" class="input-group-prepend">
                    <span data-v-d1e39166="" class="input-group-text"
                      >Session-Term</span
                    >
                  </div>
                  <select data-v-d1e39166="" class="form-control custom-select">
                    <option data-v-d1e39166="" value="">
                      -- Select Term --
                    </option>
                    <option data-v-d1e39166="" value="6">
                      2022/2023 - First Term
                    </option>
                    <option data-v-d1e39166="" value="7">
                      2021/2022 - Third Term
                    </option>
                    <option data-v-d1e39166="" value="5">
                      2021/2022 - Second Term
                    </option>
                    <option data-v-d1e39166="" value="4">
                      2021/2022 - First Term
                    </option>
                    <option data-v-d1e39166="" value="3">
                      2020/2021 - Third Term
                    </option>
                    <option data-v-d1e39166="" value="2">
                      2020/2021 - Second Term
                    </option>
                    <option data-v-d1e39166="" value="1">
                      2020/2021 - First Term
                    </option>
                  </select>
                </div>
              </div>

              <div data-v-d1e39166="" class="col-md-4 mb-3">
                <div data-v-d1e39166="" class="input-group">
                  <div data-v-d1e39166="" class="input-group-prepend">
                    <span data-v-d1e39166="" class="input-group-text"
                      >School Division</span
                    >
                  </div>
                  <select data-v-d1e39166="" class="form-control custom-select">
                    <option data-v-d1e39166="" value="">
                      -- Select Programme --
                    </option>
                    <option data-v-d1e39166="" value="1">
                      Junior Secondary
                    </option>
                    <option data-v-d1e39166="" value="2">
                      Senior Secondary Science
                    </option>
                    <option data-v-d1e39166="" value="3">
                      Senior Secondary Humanities
                    </option>
                    <option data-v-d1e39166="" value="4">
                      Senior Secondary Business
                    </option>
                    <option data-v-d1e39166="" value="5">
                      Senior Secondary Technology
                    </option>
                  </select>
                </div>
              </div>

              <div data-v-d1e39166="" class="col-md-4 mb-2">
                <div data-v-d1e39166="" class="input-group">
                  <div data-v-d1e39166="" class="input-group-prepend">
                    <span data-v-d1e39166="" class="input-group-text"
                      >Class</span
                    >
                  </div>
                  <select data-v-d1e39166="" class="form-control custom-select">
                    <option data-v-d1e39166="" value="">
                      -- Select Class --
                    </option>
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div data-v-d1e39166="" class="col-md-6 mb-3">
                <div data-v-d1e39166="" class="input-group">
                  <div data-v-d1e39166="" class="input-group-append">
                    <span data-v-d1e39166="" class="input-group-text"
                      >Student</span
                    >
                  </div>
                  <input
                    data-v-d1e39166=""
                    type="text"
                    placeholder="Name or User ID"
                    class="form-control"
                  />
                </div>
              </div>
              <div data-v-d1e39166="" class="col-md-6 text-center">
                <button data-v-d1e39166="" class="btn btn-success">
                  Fetch Parent Number
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="row p-3 d-flex justify-content-between">
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6">
              <div class="card-hover-shadow mb-3 card">
                <div class="card-body">
                  <table
                    class="table table-striped table-sm table-bordered table-hover table-responsive-sm"
                  >
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <thead>
                      <tr class="text-left">
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Parent Line</th>
                        <th>status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="font-weight-bolder">
                        <td>1</td>
                        <td class="font-weight-bold">
                          <strong>Akindeyin Isiaka</strong><br />
                          FUNMC/212
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div
                            class="badge badge-pill badge-success text-center"
                          >
                            Sent
                          </div>
                        </td>
                        <td class="text-center">
                          <i class="fa fa-th" aria-hidden="true"></i>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>2</td>
                        <td class="font-weight-bold">
                          <strong>Ademilade Feyi</strong><br />
                          FUNMC/213
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div
                            class="badge badge-pill badge-success text-center"
                          >
                            Sent
                          </div>
                        </td>
                        <td class="text-center">
                          <i class="fa fa-th" aria-hidden="true"></i>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>3</td>
                        <td class="font-weight-bold">
                          <strong>Alabi Joseph</strong><br />
                          FUNMC/214
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div
                            class="badge badge-pill badge-success text-center"
                          >
                            Sent
                          </div>
                        </td>
                        <td class="text-center">
                          <i class="fa fa-th" aria-hidden="true"></i>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>4</td>
                        <td class="font-weight-bold">
                          <strong>lamidi John</strong><br />
                          FUNMC/215
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div class="badge badge-pill badge-warning">
                            Pending
                          </div>
                        </td>
                        <td class="text-center">
                          <i class="fa fa-th" aria-hidden="true"></i>
                        </td>
                      </tr>
                      <tr class="font-weight-bolder">
                        <td>5</td>
                        <td class="font-weight-bold">
                          <strong>Alabi Joseph</strong><br />
                          FUNMC/202
                        </td>
                        <td class="text-center">08144034567</td>
                        <td class="text-center">
                          <div class="badge badge-pill badge-warning">
                            Pending
                          </div>
                        </td>
                        <td class="text-center">
                          <i class="fa fa-th" aria-hidden="true"></i>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-6 col-xl-6 col-lg-6 pb-5">
              <div class="card p-5 fw-bold card-border">
                <h6><b>Dear Parent,</b></h6>
                <p class="mt-3">
                  <b
                    ><span>First Name,</span> Result for 1st Term 2023/2024
                    Session is ready.</b
                  >
                </p>
                <p class="mt-3 font-weight-bold">
                  <b><strong>Click Here:</strong></b>
                </p>
                <a class="text-success text-decoration-underline">
                  https//ademolabadmus-result-jss2.potters-college.net</a
                >
                <p class="mt-3">demo.edutams.net</p>
              </div>
              <div class="mt-3">
                <button type="button" class="mr-2 btn btn-success float-right">
                  Send Result
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {};
</script>

<style scoped>
.brad {
  border-radius: 5px;
}
.bg-blue {
  background: #cbe8fb;
}
.card-border {
  border: 2px solid green;
}
.bg-pink {
  background-color: #fff5f5;
}
.lightblue {
  background-color: rgb(250, 250, 252);
}
</style>