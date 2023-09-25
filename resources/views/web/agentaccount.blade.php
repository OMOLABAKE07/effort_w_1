@extends('web.Layout.web3')

@section('title')
    Agents
@endsection

@section('content')
    <section>
                <div class="agentacct">
                    <div class="register">
                      <div class="container">
                        <div class="row">
                          <div class="col-md-6">
                            <div class="content2">
                                <h1><b>Become An Agent</b></h1>
                                <p>There are more than 100,000 schools in Nigeria and more than 200 million schools in the world and this number is growing daily. It presents an excellent opportunity for you to expand your business with trusted school management software.
                                    Kindly request an account now!
                                </p>
                                <h6>Already have an account?   <a href="https://edutams.net/agent/login"> Login</a> </h6>

                            </div>
                          </div>
                          <div class="col-md-6 mt-3">
                            <div class="jumbotron">
                              <div class="container">
                                <h1 class="pt-4 pb-3">
                                    Request Agent Account</h1>

                                <form action="">
                                  <input
                                    type="text"
                                    class="form-control"
                                    name=""
                                    id=""
                                    placeholder="Organization Name"

                                  />

                                  <input
                                    type="text"
                                    class="form-control mt-3"
                                    name=""
                                    id=""
                                    placeholder="Agent Full Name
                                    "

                                  />
                                  <div class="row mt-3">
                                        <div class="col-md-6">
                                            <input
                                            type="email"
                                            class="form-control spec-form"
                                            name=""
                                            id=""
                                            placeholder="Email"

                                          />
                                        </div>
                                        <div class="col-md-6">
                                            <input
                                            type="tel"
                                            class="form-control spec-form2"
                                            name=""
                                            id=""
                                            placeholder="Phone Number"

                                          />
                                        </div>
                                  </div>
                                  <textarea
                                    class="form-control mt-3 special-text"
                                    name=""
                                    id=""
                                    cols="30"
                                    rows="10"
                                    placeholder="Institution Address"

                                  ></textarea>

                                  <div class="row mt-3">
                                    <div class="col-md-6">

                                      <select
                                        name=""
                                        id=""
                                        class="form-control spec-form3 mt-3"

                                      >
                                        <option value="">--Select State--</option>

                                      </select>

                                    </div>
                                    <div class="col-md-6">
                                      <select
                                        name=""
                                        id=""
                                        class="form-control spec-form4 mt-3"

                                      >
                                        <option value="">--Select LGA--</option>

                                      </select>

                                    </div>
                                    <!-- <div class="col-md-12 check mt-3">
                                      <input type="checkbox" name="" id="check" />
                                      <label for="check">
                                        I accept to the terms and conditions
                                      </label>
                                    </div> -->

                                  </div>
                                  <textarea
                                  class="form-control mt-3 special-text"
                                  name=""
                                  id=""
                                  cols="30"
                                  rows="10"
                                  placeholder="Institution Address"

                                ></textarea>
                                <div class="row">
                                    <div class="col-md-12 mt-4">
                                        <button class="register-btn">Submit</button>
                                      </div>
                                </div>
                                </form>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>


        </section>
@endsection
