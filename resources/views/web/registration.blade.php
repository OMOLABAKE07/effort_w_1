@extends('web.Layout.web3')
@section('title')
    Registeration
@endsection
@section('content')
    <section>
                <div class="mt-5">

                    <div class="register mt-5">
                      <div class="container">
                        <div class="row">
                          <div class="col-md-6">
                            <div class="content1">
                              <h1>
                                EduTAMS School Solution & Payment Solution.
                              </h1>
                              <p class="pt-3">
                                Register your school and experience the administration of
                                teaching and learning activities in the digital space.
                              </p>

                              <h6 class="pt-3">Already Registered?</h6>
                              <form method="get" action="#" class="subscribe-form" id="searchForm">
                              <div class="input-field">
                                <div class="input-group">
                                  <input
                                     name="search" id="name" class="form-control"  placeholder="Enter school name" ng-model="search_school"
                                     ng-keyup = "searchSchool(search_school)"
                                  />
                                  <div class="input-group-append">
                                    <button
                                      class="btn btn-secondary"
                                      type="button"
                                      ng-click = "searchSchool(search_school)"
                                    >
                                      <i class="bi bi-search"></i>
                                    </button>
                                  </div>
                                </div>
                              </div>
                              </form>

                              <br />
                            <div id="result" ng-cloack="true" ng-if="search_result">
                                <strong style="color:white; padding:5px;"> Search Results:</strong>
                                <div style="color:black; border-radius:10px; margin-top:-35px; box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;" class=" py-2">
                                    <ul>
                                        <li ng-repeat="ser in search_result.result" style="font-size: 13px;" class="py-1">
                                            @{{ser.tenant_name}} - <a href="https://@{{ser.domains[0].domain}}" target="_blank" style="font-weight:bold; color:red;"> <i class="fa fa-external-link fa-1x"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                              <p class="pt-5">
                                Explore other plan with school functionalities.
                              </p>
                              <button
                                class="other-plans-btn"

                              >
                                Other Plans
                              </button>

                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="jumbotron ">
                              <div class="container">
                                <h1 class="pt-4 pb-3">Register Your School</h1>

                                <form method="post" action="" class="ftco-animate" id="registerForm">
                                @csrf
                                  <input
                                    type="text"
                                    class="form-control @error('tenant_name') is-invalid @enderror"
                                    name="tenant_name"
                                    id="tenant_name"
                                    placeholder="School Name"
                                  />
                                  @error('tenant_name') <span class="error text-danger">{{ $message }}</span> @enderror
                                  <div class="row mt-3">
                                    <!-- <div class="col-md-6">
                                      <select
                                      name=""
                                      id=""
                                      class="form-control spec-form mt-3"
                                    >
                                      <option value="">School Categories</option>

                                    </select>
                                    </div> -->
                                    <div class="col-md-12" style="margin-top: 1rem">
                                      <input
                                      type="text"
                                      class="form-control  @error('tenant_short_name') is-invalid @enderror"
                                      name=""
                                      id="tenant_short_name" 
                                      value="{{ old('tenant_short_name') }}"
                                      placeholder="School Shortname"
                                      name="tenant_short_name"
                                    />
                                    </div>
                                  </div>
                                 
                                  <p class="special-p pt-2">
                                    Note: This will be used as your school domain name e.g
                                    <b> https://shortname.{{request()->getHost()}}</b>
                                  </p>
                                  <textarea
                                    class="form-control mt-3 special-text @error('address') is-invalid @enderror"
                                    name="address"
                                    id="address"
                                    cols="30"
                                    rows="10"
                                    placeholder="Institution Address"
                                  ></textarea>

                                  <div class="row mt-3">
                                    <div class="col-md-6">
                                      <input
                                        type="text"
                                        class="form-control spec-form @error('admin_fname') is-invalid @enderror"
                                        value="{{ old('admin_fname') }}" name="admin_fname" required
                                        id="admin_fname"
                                        placeholder="Administrator First Name"

                                      />
                                      @error('admin_fname') <span class="error text-danger">{{ $message }}</span> @enderror
                                      <input
                                        type="text"
                                        class="form-control spec-form mt-3 @error('admin_phone') is-invalid @enderror"
                                        id="admin_phone"
                                        placeholder="Administrator Phone" 
                                        value="{{ old('admin_phone') }}" 
                                        name="admin_phone" 
                                        required
                                      />
                                        @error('admin_phone') <span class="error text-danger">{{ $message }}</span> @enderror
                                      <select
                                        name="state" id="state"
                                        ng-model="sta" ng-change="getLga(sta)" required
                                        class="form-control spec-form3 mt-3"

                                      >
                                        <option value="">-- Select State --</option>
                                        @foreach($states as $state)
                                            <option value="{{$state->id}}" style="color:black;">{{$state->stname}}</option>
                                            @endforeach
                                      </select>

                                    </div>
                                    <div class="col-md-6">
                                      <input
                                        type="text"
                                        class="form-control spec-form2"
                                        id="admin_lname" 
                                        placeholder="Administrator Last Name" 
                                        value="{{ old('admin_lname') }}" 
                                        name="admin_lname" 
                                        required

                                      />
                                      @error('admin_lname') <span class="error text-danger">{{ $message }}</span> @enderror
                                      <input
                                        type="email"
                                        class="form-control spec-form2 mt-3 @error('admin_email') is-invalid @enderror"
                                        id="admin_email" 
                                        placeholder="Administrator Email" 
                                        value="{{ old('admin_email') }}" 
                                        name="admin_email" 
                                        required
                                      />
                                      @error('admin_email') <span class="error text-danger">{{ $message }}</span> @enderror
                                      <select
                                        name="lga_id" 
                                        id="lga_id"
                                        class="form-control spec-form4 mt-3"
                                        required
                                      >
                                        <option value="">-- Select LGA --</option>
                                        <option ng-repeat="lga in lgas" value="@{{lga.id}}" style="color:black;">@{{lga.lganame}}</option>
                                      </select>
                                    </div>
                                    <div class="col-md-12">
                                    <select
                                        name="social_link" 
                                        id="social_link"
                                        class="form-control spec-form4 mt-3"
                                      >
                                        <option value="">-- How do you hear about us?--</option>
                                        <option value="Facebook" style="color:black;">Facebook</option>
                                        <option value="LinkedIn" style="color:black;">LinkedIn</option>
                                        <option value="YouTube" style="color:black;">YouTube</option>
                                        <option value="Twitter" style="color:black;">Twitter</option>
                                        <option value="Radio Broadcast" style="color:black;">Radio Broadcast</option>
                                        <option value="Others" style="color:black;">Others</option>
                                      </select>
                                    </div>
                                    <!-- <div class="col-md-12 check mt-3">
                                      <input type="checkbox" name="" id="check" />
                                      <label for="check">
                                        I accept to the terms and conditions
                                      </label>
                                    </div> -->
                                    <div class="col-md-12 mt-4">
                                      <!-- <button class="register-btn">Register School</button> -->
                                      <button type="button" class="register-btn" ng-if="!spinner" ng-click="registerSchool()">
                                        Register School
                                    </button>
                                    <div class="form-group">
                                        <button type="button" class="register-btn test" disabled ng-if="spinner">
                                            <span class="fa fa-spinner fa-spin text-white"></span>
                                            Register School
                                        </button>
                                    </div>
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
