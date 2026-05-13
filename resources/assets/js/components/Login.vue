<template>
  <div>
    <form
      class="form-horizontal form-material"
      v-on:submit.prevent="validateBeforeSubmit"
      id="loginform"
      action="/login"
      method="post"
    >
      <div class="text-center">
        <img
          style="width: 250px; height: 70px; margin-top: 30px"
          src="/images/procure_logo.png"
        />
      </div>
      <br />
      <br />
      <h3 class="box-title m-b-20 center-block">
        Enter credentials to sign in.
      </h3>
      <div class="form-group">
        <div class="col-xs-12">
          <input
            v-validate="'required|email'"
            class="form-control"
            type="email"
            id="email"
            name="email"
            v-model="email"
            placeholder="Email Address"
            autocomplete="off"
          />
        </div>
        <span class="label label-danger">{{ errors.first("email") }}</span>
      </div>
      <div class="form-group">
        <div class="col-xs-12">
          <input
            v-validate="'required'"
            class="form-control"
            type="password"
            id="password"
            v-model="password"
            name="password"
            placeholder="Password"
            autocomplete="off"
          />
        </div>
        <span class="label label-danger">{{ errors.first("password") }}</span>
      </div>
      <div class="form-group row">
        <div class="col-md-12">
          <a href="/forgotPassword" id="to-recover" class="text-dark pull-right"
            ><i class="fa fa-lock m-r-5"></i> Forgot password?</a
          >
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <hr />
        </div>
      </div>
      <div class="form-group text-center">
        <div class="col-xs-12">
          <vue-ladda
            :loading="loading"
            data-style="slide-left"
            button-class="btn btn-block  btn-info "
            >Log In</vue-ladda
          >
        </div>
      </div>
    </form>
  </div>
</template>
<script>
import VueLadda from "vue-ladda";
import VeeValidate from "vee-validate";
import Toastr from "vue-toastr";
require("vue-toastr/src/vue-toastr.scss");
Vue.use(Toastr);
Vue.component("vue-ladda", VueLadda);
Vue.use(VeeValidate);
export default {
  name: "create-login-form",
  data: () => ({
    email: "",
    password: "",
    loading: false,
    intended_url: "",
    csrf: document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content"),
  }),
  mounted() {
    this.getIntendedURL();
  },
  methods: {
    getIntendedURL() {
      let self = this;
      axios
        .get("/getIntendedURL")
        .then(function (response) {
          self.intended_url = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    getAccountExpiryDetails() {
      let self = this;
      self.loading = true;
      // self.loginUser();

      console.log("logging")

      axios
        .get("/getAccountExpiryDetails/" + self.email)
        .then(function (response) {
          self.loading = false;
          if (response.data.statusCode == 200) {
            let days = response.data.message;
            if (days > 0) {
              self.loginUser();
            } else {
              self.$toastr.e("Your procure license has expired.");
            }
          } else {
            self.$toastr.e(response.data.message);
          }
        })
        .catch(function (error) {
          self.loading = false;
        });
    },
    loginUser() {

      console.log("Loggin in a user")
      var self = this;
      this.loading = true;
      axios
        .post("/login", {
          email: self.email,
          password: self.password,
        })
        .then(function (response) {
          self.loading = false;
          console.log("is login response",response.data)

          if (response.data.status_code == 200) {
            console.log("is processing login response",response.data)

            let permissions = response.data.permissions;
            localStorage.setItem("permissions", permissions);
            self.$toastr.s("Login successful!");
            if (permissions.length == 1 && permissions.includes("Inventory")) {
              location.replace("/inventory");
            } else {
              if (response.data.user_type == "admin") {
                location.replace("/admin");
              } else {
                location.replace(self.intended_url);
              }
            }
          } else {
            console.log(response)
            self.$toastr.e(response.data.message);
          }
        })
        .catch(function (error) {
          self.loading = false;
          self.$toastr.e("An error occurred. Please try again");
          console.log("is error",error);
        });
    },
    validateBeforeSubmit() {
      var self = this;
      this.$validator.validateAll().then((result) => {
        if (result) {
          self.getAccountExpiryDetails();
        }
        //alert('Correct them errors!');
      });
    },
  },
  components: {
    "vue-ladda": VueLadda,
  },
};
</script>
