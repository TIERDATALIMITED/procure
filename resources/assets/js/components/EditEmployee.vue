<template>
  <div>
    <loading
      :active.sync="isLoading"
      :can-cancel="false"
      :is-full-page="fullPage"
    ></loading>
    <form
      action="#"
      class="form-horizontal"
      method="post"
      v-on:submit.prevent="validateBeforeSubmit"
    >
      <input type="hidden" name="_token" :value="csrf" />
      <div class="form-body">
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>First Name:</b></label
              >
              <div class="col-md-4">
                <input
                  v-validate="'required'"
                  v-model="employee.first_name"
                  type="text"
                  class="form-control"
                  placeholder=""
                  name="first_name"
                  id="first_name"
                  autocomplete="off"
                />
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
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Last Name:</b></label
              >
              <div class="col-md-4">
                <input
                  v-validate="'required'"
                  v-model="employee.last_name"
                  type="text"
                  class="form-control"
                  placeholder=""
                  name="last_name"
                  id="last_name"
                  autocomplete="off"
                />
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
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Email Address:</b></label
              >
              <div class="col-md-4">
                <input
                  v-validate="'required|email'"
                  v-model="employee.email_address"
                  type="email"
                  class="form-control"
                  placeholder=""
                  name="email_address"
                  id="email_address"
                  autocomplete="off"
                />
                <span class="label label-danger">{{
                  errors.first("email_address")
                }}</span>
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Phone number:</b></label
              >
              <div class="col-md-4">
                <input
                  v-model="employee.phone_number"
                  type="text"
                  class="form-control"
                  placeholder=""
                  name="phone_number"
                  id="phone_number"
                  autocomplete="off"
                />
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Job Title:</b></label
              >
              <div class="col-md-4">
                <input
                  v-model="employee.job_title"
                  type="text"
                  class="form-control"
                  placeholder=""
                  name="job_title"
                  id="job_title"
                  autocomplete="off"
                />
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"><b>Roles:</b></label>
              <div class="col-md-4">
                <!-- BEGIN: ed8c6549bwf9 -->
                <template v-if="roles.length === 0">
                  <p>No roles created for this company</p>
                </template>
                <template v-else>
                  <v-checkbox v-for="role in roles" class="ma-0 pa-0" v-model="employee.roles" :value="role" :label="role"
                    :key="role"></v-checkbox>
                </template>
                <!-- END: ed8c6549bwf9 -->
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Landing page:</b></label
              >
              <div class="col-md-4">
                <select
                  class="form-control"
                  name="department_type"
                  v-model="employee.landing_page"
                >
                  <option value="Purchase Requests">Purchase Requests</option>
                  <option value="Dashboard">Dashboard</option>
                </select>
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Approval Limit:</b>
              </label>
              <div class="col-md-4">
                <input
                  v-validate="'required'"
                  v-model="employee.approval_limit"
                  style="width: 100%"
                  type="number"
                  class="form-control"
                  placeholder=""
                  name="approval_limit"
                  id="approval_limit"
                  autocomplete="off"
                />
                <span class="label label-danger">{{
                  errors.first("approval_limit")
                }}</span>
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Sign in method:</b>
              </label>
              <div class="col-md-4">
                <label>
                  <input
                    type="radio"
                    name="sign_in_method"
                    value="active directory"
                    v-model="employee.sign_in_method"
                  />
                  &nbsp;&nbsp;&nbsp; Active Directory / Office 365
                </label>
                <br />
                <label>
                  <input
                    type="radio"
                    name="sign_in_method"
                    value="username password"
                    v-model="employee.sign_in_method"
                  />
                  &nbsp;&nbsp;&nbsp; Username / Password
                </label>
              </div>
              <div class="col-md-3"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3 col-md-offset-3"
                ><b>Department: </b></label
              >
              <div class="col-md-4">
                <select
                  class="form-control"
                  name="department_type"
                  v-model="employee.department_type"
                >
                  <option value="all">All</option>
                  <option value="specific">Specific</option>
                </select>
                <br />
                <div
                  v-show="employee.department_type == 'specific'"
                  class="list-group"
                  style="margin-top: 20px"
                >
                  <a
                    style="margin-bottom: 0px; padding-bottom: 0px"
                    v-for="department in departments"
                    class="list-group-item list-group-item-action flex-column align-items-start"
                    :key="department.department_id"
                  >
                    <div class="d-flex w-100 justify-content-between">
                      <v-checkbox
                        class="ma-0 pa-0"
                        :value="department.department_id"
                        v-model="employee.departments"
                        :label="department.department_name"
                      ></v-checkbox>
                    </div>
                  </a>
                </div>
              </div>
              <div class="col-md-2"></div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4"></div>
          <div class="col-md-4">
            <div
              v-if="employee.e_signature != '' && employee.e_signature != null"
            >
              <a @click="openDeleteSignatureModal" class="btn btn-danger"
                ><i class="fa fa-trash-o"></i>
              </a>
              <label><strong>E-signature</strong></label> <br />
              <br />
              <img
                :src="employee.e_signature"
                class="img img-responsive img-thumbnail"
              />
            </div>
            <div v-else>
              <label><strong>E-signature:</strong></label>
              <input
                name="e_signature"
                class="dropify"
                type="file"
                ref="e_signature"
                @change="handleSignatureUpload"
              />
            </div>
          </div>
          <div class="col-md-4"></div>
        </div>
      </div>
      <hr />
      <div class="form-actions">
        <div class="row">
          <div class="col-md-12">
            <button type="submit" class="btn btn-success pull-right">
              Save
            </button>
          </div>
        </div>
      </div>
    </form>
    <sweet-modal ref="deleteESignature" icon="warning">
      Delete {{ employee.first_name }}'s signature ?
      <hr />
      <div class="row">
        <div class="col-md-12">
          <div style="text-align: center">
            <button
              @click="confirmDeleteSignature()"
              type="button"
              style="border: none; background-color: #00c4f6"
              class="btn btn-success"
            >
              Confirm
            </button>
          </div>
        </div>
      </div>
    </sweet-modal>
  </div>
</template>
<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import { SweetModal } from "sweet-modal-vue";

export default {
  name: "edit-employee-form",
  data: () => ({
    e_signature: "",
    isLoading: false,
    fullPage: true,
    role: "",
    employee: {
      phone_number: "",
      landing_page: "Purchase Requests",
      first_name: "",
      last_name: "",
      email_address: "",
      roles: [],
      approval_limit: 0,
      departments: [],
      department_type: "all",
      sign_in_method: "",
      e_signature: "",
      job_title: "",
    },
    add_to_all_budgets: false,
    approver: false,
    approver_show: false,
    approve_irf: false,
    approve_po: false,
    roles: [],
    departments: [],
    department_visible: false,
    csrf: document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content"),
  }),
  mounted() {
    var url_arr = location.href.split("/");
    this.getEmployeeDetails(url_arr[4]);
    this.getDepartments();
    this.getRoles();
  },
  methods: {
    openDeleteSignatureModal() {
      this.$refs.deleteESignature.open();
    },
    handleSignatureUpload() {
      this.e_signature = this.$refs.e_signature.files[0];
    },
    confirmDeleteSignature() {
      let self = this;
      this.isLoading = true;
      axios
        .get("/deleteEmployeeEsignature/" + this.employee.user_id)
        .then(function (response) {
          self.isLoading = true;
          if (response.data.statusCode == 200) {
            self.$toastr.s("Success");
            self.getEmployeeDetails(self.employee.user_id);
          } else {
            self.isLoading = false;
            self.$toastr.e("An error occurred. Please try again");
          }
        })
        .catch(function (error) {
          console.log(error);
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
    getEmployeeDetails(user_id) {
      let self = this;
      axios
        .get("/getEmployeeDetails/" + user_id)
        .then(function (response) {
          self.employee = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    uploadSignature() {
      let self = this;
      if (this.e_signature != "") {
        this.isLoading = true;
        let formData = new FormData();
        formData.append("po_file", this.e_signature);
        axios
          .post("/uploadFile", formData, {
            headers: {
              "Content-Type": "multipart/form-data",
            },
          })
          .then((response) => {
            self.isLoading = false;
            if (response.data.statusCode == 200) {
              self.employee.e_signature = response.data.fileUrl;
              self.updateEmployee();
            } else {
              self.isLoading = false;
              self.$toastr.e("An error occurred. Please try again");
            }
          })
          .catch((error) => {
            self.isLoading = false;
            self.$toastr.e("An error occurred. Please try again");
          });
      } else {
        self.updateEmployee();
      }
    },
    updateEmployee() {
      let self = this;
      this.isLoading = true;

      console.log("this.employee");
      console.log(JSON.stringify(this.employee));
    //   return;

      axios
        .post("/updateEmployee", this.employee)
        .then(function (response) {
          self.isLoading = false;
          if (response.data.status_code == 200) {
            self.$toastr.s("Success");
            location.replace("/employees");
          } else {
            self.$toastr.e(response.data.message);
          }
        })
        .catch(function (error) {
          self.isLoading = false;
          self.$toastr.e("An error occurred. please try again");
        });
    },
    getRoles() {
      var self = this;
      axios
        .get("/roles")
        .then(function (response) {
          self.roles = response.data.map(function (role) {
            return role.name;
          });
          console.log(self.roles);
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    validateBeforeSubmit() {
      let self = this;
      this.$validator.validateAll().then((result) => {
        if (result) {
          self.uploadSignature();
        }
      });
    },
  },
  components: {
    Loading,
    SweetModal,
  },
};
</script>