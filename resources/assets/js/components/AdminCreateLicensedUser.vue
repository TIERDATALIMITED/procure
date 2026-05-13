<template>
  <div>
    <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>
    <form action="#" class="form-horizontal" method="post" v-on:submit.prevent="validateBeforeSubmit">
      <input type="hidden" name="_token" :value="csrf" />

      <div class="form-body">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"><b>Email Address:</b></label>
              <div class="col-md-4">
                <select @blur="checkEmailAddress" v-validate="'required|email'" v-model="employee.email_address" class="form-control"
                  name="email_address" id="email_address" autocomplete="off">
                  <option v-for="email in active_employee" :key="email" :value="email">{{ email }}
                  </option>
                </select>
                <span class="label label-danger">{{
                  errors.first("email_address")
                }}</span>
                <br />
                <span v-show="userExists" class="text text-danger">User already exists in our database.</span>
              </div>
              <div class="col-md-3">
                <i v-show="showSpinner" class="fa fa-spinner fa-spin fa-2x"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"><b>First Name:</b></label>
              <div class="col-md-4">
                <input v-validate="'required'" v-model="employee.first_name" type="text" class="form-control"
                  placeholder="" name="first_name" id="first_name" autocomplete="off" />
                <span class="label label-danger">{{
                  errors.first("first_name")
                }}</span>
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <!--/span-->
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"><b>Last Name:</b></label>
              <div class="col-md-4">
                <input v-validate="'required'" v-model="employee.last_name" type="text" class="form-control"
                  placeholder="" name="last_name" id="last_name" autocomplete="off" />
                <span class="label label-danger">{{
                  errors.first("last_name")
                }}</span>
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
          <!--/span-->
        </div>
        <!--/row-->

        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Phone number:</b></label>
                <div class="col-md-4">
                  <input v-model="employee.phone_number" type="text" class="form-control" placeholder="" name="phone_number"
                    id="phone_number" autocomplete="off" />
                </div>
                <div class="col-md-3"></div>
              </div>
            </div>
          </div> -->

        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Job Title:</b></label>
                <div class="col-md-4">
                  <input v-model="employee.job_title" type="text" class="form-control" placeholder="" name="job_title"
                    id="job_title" autocomplete="off" />
                </div>
                <div class="col-md-3"></div>
              </div>
            </div>
          </div> -->

        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Authentication Method: </b></label>
                <div class="col-md-4">
                  <select class="form-control" name="authentication_method" v-model="employee.authentication_method" v-validate="'required'">
                    <option value="active directory">Active Directory</option>
                    <option value="username password">Username and Password</option>
                  </select>
                </div>
                <div class="col-md-2"></div>
              </div>
            </div>
          </div> -->

        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Password:</b></label>
                <div class="col-md-4">
                  <input v-validate="'required'" v-model="employee.password" type="password" class="form-control"
                    placeholder="" name="password" id="password" autocomplete="off" />
                  <span class="label label-danger">{{
                    errors.first("password")
                  }}</span>
                </div>
                <div class="col-md-3"></div>
              </div>
            </div>
          </div> -->
        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Roles:</b></label>
                <div class="col-md-4">
                  <v-checkbox v-for="role in roles" class="ma-0 pa-0" v-model="employee.roles" :value="role" :label="role"
                    :key="role"></v-checkbox>
                </div>
                <div class="col-md-3"></div>
              </div>
            </div>
          </div> -->
        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Landing page:</b></label>
                <div class="col-md-4">
                  <select class="form-control" name="department_type" v-model="employee.landing_page">
                    <option value="Purchase Requests">Purchase Requests</option>
                    <option value="Dashboard">Dashboard</option>
                  </select>
                </div>
                <div class="col-md-3"></div>
              </div>
            </div>
          </div> -->
        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Approval Limit:</b>
                </label>
                <div class="col-md-4">
                  <input v-validate="'required'" v-model="employee.approval_limit" style="width: 100%" type="number"
                    class="form-control" placeholder="" name="approval_limit" id="approval_limit" autocomplete="off" />
                  <span class="label label-danger">{{
                    errors.first("approval_limit")
                  }}</span>
                </div>
                <div class="col-md-3"></div>
              </div>
            </div>
          </div> -->
        <!-- <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3 col-md-offset-3"><b>Department: </b></label>
                <div class="col-md-4">
                  <select class="form-control" name="department_type" v-model="employee.department_type">
                    <option value="all">All</option>
                    <option value="specific">Specific</option>
                  </select>
  
                  <br />
  
                  <div v-show="employee.department_type == 'specific'" class="list-group" style="margin-top: 20px">
                    <a style="margin-bottom: 0px; padding-bottom: 0px" v-for="department in departments" :key="department"
                      class="list-group-item list-group-item-action flex-column align-items-start">
                      <div class="d-flex w-100 justify-content-between">
                        <v-checkbox class="ma-0 pa-0" :value="department.department_id" v-model="employee.departments"
                          :label="department.department_name"></v-checkbox>
                      </div>
                    </a>
                  </div>
                </div>
                <div class="col-md-2"></div>
              </div>
            </div>
          </div> -->
      </div>
      <hr />
      <div class="form-actions">
        <div class="row">
          <div class="col-md-12">
            <button type="submit" class="btn btn-success pull-right">
              Submit
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>
  
<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";

export default {
  name: "admin_create_licensed_user",
  data: () => ({
    userExists: false,
    showSpinner: false,
    isLoading: false,
    fullPage: true,
    employee: {
      phone_number: "",
      landing_page: "Purchase Requests",
      first_name: "",
      last_name: "",
      email_address: "",
      password: "",
      roles: [],
      approval_limit: 0,
      departments: [],
      department_type: "all",
      job_title: "",
      authentication_method: "active directory",
    },
    role: "",
    roles: [
      "Finance",
      "company admin",
      "Team Member",
      "Approver",
      "Procurement",
      "Inventory",
      "Inventory Team Member",
    ],
    active_employee: [],
    pages: ["Purchase Requests", "Dashboard"],
    departments: [],
    department_visible: false,
    csrf: document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content"),
  }),
  mounted() {
    this.getDepartments();
    this.getActiveUsersfromCurrentCompany();
  },
  methods: {
    checkEmailAddress() {
      let self = this;

      this.showSpinner = true;
      self.userExists = false;

      axios
        .post("/checkEmployeeEmailAddress", {
          email: this.employee.email_address,
        })
        .then(function (response) {
          self.showSpinner = false;

          if (response.data.status_code == 200) {
            self.userExists = true;
            let employeeNameArr = response.data.userDetails.name.split(" ");

            self.employee.first_name = employeeNameArr[0];
            self.employee.last_name = employeeNameArr[1];
            self.employee.phone_number = response.data.userDetails.phone;
          }
        })
        .catch(function (error) {
          self.isLoading = false;
          self.$toastr.e("An error occurred. please try again");
        });
    },
    validateBeforeSubmit() {
      var self = this;

      this.$validator.validateAll().then((result) => {
        if (result) {
          self.createEmployee();
        }

        //alert('Correct them errors!');
      });
    },
    createEmployee() {
      let self = this;

      this.isLoading = true;

      axios
        .post("/admin/adminSaveLicensedUser", this.employee)
        .then(function (response) {
          self.isLoading = false;

          if (response.data.status_code == 200) {
            self.$toastr.s("Success");

            location.replace("/admin");
          } else {
            self.$toastr.e(response.data.message);
          }
        })
        .catch(function (error) {
          self.isLoading = false;
          if (error.response && error.response.data && error.response.data.message) {
            self.$toastr.e(error.response.data.message);
          } else {
            self.$toastr.e("An error occurred. please try again");
          }
        });
    },
    getDepartments() {
      var self = this;
      axios
        .get("/getAllDepartmentsJson")
        .then(function (response) {
          self.departments = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    getActiveUsersfromCurrentCompany() {
      var self = this;
      axios
        .get("/admin/getActiveUsersfromCurrentCompany")
        .then(function (response) {
          self.active_employee = response.data.data.map(user => user.email);
          // self.active_employee = response.data;
          console.log(self.active_employee);    
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
  components: {
    Loading,
  },
};
</script>
  