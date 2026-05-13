<template>
  <div>
    <form
      class="form-horizontal form-material"
      v-on:submit.prevent="validateBeforeSubmit"
      id="changePasswordform"
      action="/changePassword"
      method="post"
    >
      <div class="text-center">
        <img
          style="width: 200px; height: 70px; margin-top: 30px"
          src="/logo.jpg"
        />
      </div>
      <br />
      <br />
      <h3 class="box-title m-b-20 center-block">Enter new password</h3>

      <div class="form-group">
        <div class="col-xs-12">
          <input
            ref="password"
            v-validate="'required|min:10'"
            class="form-control"
            type="password"
            id="password"
            v-model="password"
            name="password"
            placeholder="New Password"
            autocomplete="off"
          />
        </div>
        <span class="label label-danger">{{ errors.first("password") }}</span>
      </div>
      <div class="form-group">
        <div class="col-xs-12">
          <input
            v-validate="'confirmed:password|required'"
            class="form-control"
            type="password"
            id="confirm_password"
            name="confirm_password"
            placeholder="Confirm Password"
            autocomplete="off"
          />
        </div>
        <span class="label label-danger">{{
          errors.first("confirm_password")
        }}</span>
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
            >Reset Password</vue-ladda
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
import getErrorsMixin from "../mixins/getErrors";

require("vue-toastr/src/vue-toastr.scss");

Vue.use(Toastr);

Vue.component("vue-ladda", VueLadda);
Vue.use(VeeValidate);

export default {
  name: "change-password-form",
  mixins: [getErrorsMixin],
  data: () => ({
    password: "",
    loading: false,
    csrf: document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content"),
    user_id: document
      .querySelector('meta[name="user-id"]')
      .getAttribute("content"),
  }),
  mounted() {},
  methods: {
    sendEmail() {
      var self = this;

      this.loading = true;

      console.log(self.password);
      console.log(self.user_id);

      axios
        .post("/resetPassword", {
          pswd: self.password,
          user_id: self.user_id,
        })
        .then(function (response) {
          self.loading = false;

          console.log(response.data);

          if (response.data.status_code == 200) {
            self.$toastr.s("Your password has been reset. Please login");
            location.replace("/login");
          } else {
            self.$toastr.e(response.data.message);
          }
        })
        .catch(function (error) {
          console.log("reset password error");
          console.log(error);
          self.getErrors(error, "An error occurred. please try again");
          self.loading = false;
          self.$toastr.e(self.error_message);
          //   console.log(error);
        });
    },
    validateBeforeSubmit() {
      var self = this;

      this.$validator.validateAll().then((result) => {
        if (result) {
          self.sendEmail();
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
