<template>
    <div class="p-5">

      <loading :active.sync="isLoading"
               :can-cancel="false"
               :is-full-page="fullPage"></loading>

      <form class="form-horizontal form-material" id="loginform" v-on:submit.prevent="validateBeforeSubmit" method="post" action="#">

        <div class="col-12">
          <h3 style="color:#002563;">CREATE A FREE TRIAL ACCOUNT</h3>
          <h6>Sign up in 2 minutes - Try it for Free, No Credit Card required.</h6>
        </div>

        <div v-if="!submitStatus" class="alert alert-danger">
          {{ error_message }}
        </div>

        <div class="row mb-2">

          <div class="col-md-12">
            <label>
              <p :class="'label-txt form__label'+{ 'text-danger': $v.user.full_names.$error }" >Full Names</p>
              <input type="text" class="input form__input" v-model="user.full_names" >
              <div class="line-box">
                <div class="line"></div>
              </div>
              <div class="text-danger" v-if="!$v.user.full_names.required && !submitStatus">Name is required</div>
            </label>

            <label>
              <p :class="'label-txt form__label'+{ 'text-danger': $v.user.company_name.$error }" >Company Name</p>
              <input type="text" class="input form__input" v-model="user.company_name" >
              <div class="line-box">
                <div class="line"></div>
              </div>
              <div class="text-danger" v-if="!$v.user.company_name.required && !submitStatus">Company name is required</div>
            </label>

            <label>
              <p :class="'label-txt form__label'+{ 'text-danger': $v.user.phone_number.$error }">Phone number</p>
              <input type="text" class="input form__input" v-model="user.phone_number" >
              <div class="line-box">
                <div class="line"></div>
              </div>
              <div class="text-danger" v-if="!$v.user.phone_number.required && !submitStatus">Phone number is required</div>
            </label>

            <label>
              <p :class="'label-txt form__label'+{ 'text-danger': $v.user.email_address.$error }">Email Address:</p>
              <input type="text" class="input form__input" v-model="user.email_address" >
              <div class="line-box">
                <div class="line"></div>
              </div>
              <div class="text-danger" v-if="!$v.user.email_address.required && !submitStatus">Email address is required</div>
            </label>

            <label>
              <p :class="'label-txt form__label'+{ 'text-danger': $v.user.password.$error }">Password:</p>
              <input type="password" class="input form__input" v-model="user.password" >
              <div class="line-box">
                <div class="line"></div>
              </div>
              <div class="text-danger" v-if="!$v.user.password.required && !submitStatus">Password is required</div>
            </label>

            <div class="text-center">
              <button style="background-color:#5c2494; color:#fff;width: 100%;border:none;" type="submit" class="btn btn-success btn-block">Create Account</button>
              <div style="margin-top: 10px;">
                               <span>
                                By signing up, you agree to our <a href="#">Terms of Service</a> & <a href="#">Privacy Policy.</a>
                            </span>
              </div>

            </div>


            <div class="form-group m-b-0">
              <div class="col-sm-12 text-center">
                Already have an account? <a href="/login" class="text-info m-l-5"><b>Sign In</b></a>
              </div>
            </div>
          </div>


        </div>
      </form>

      <sweet-modal ref="verification_code" title="Verify Email" width="40%"  >
        <form action="" class="form-horizontal"  v-on:submit.prevent="verifyCode" method="post">

          <div class="form-body">


            <div class="text-center">
              <p class="mb-5 text-14 " style="font-weight: bolder;"> <strong>  Please enter the verification code <br/> we've sent to your email </strong> </p>

              <div class="d-flex justify-content-center mb-5">
                <CodeInput  :fields="4" :loading="false" class="input " v-on:change="onChange" v-on:complete="onComplete" />
              </div>

            </div>

          </div>
          <hr>
          <div class="form-actions">
            <div class="row">
              <div class="col-md-12">
                <div class="text-center">
                  <button   type="submit" class="btn btn-success ">Verify</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </sweet-modal>
    </div>
</template>

<script>

    import VueLadda from 'vue-ladda';
    import Vuelidate from 'vuelidate'
    Vue.use(Vuelidate);

    import { required, minLength, between } from 'vuelidate/lib/validators'


    import Toastr from 'vue-toastr';

    import {SweetModal} from 'sweet-modal-vue';
    import CodeInput from "vue-verification-code-input";

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    Vue.component('vue-ladda', VueLadda);


    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'create-login-form',
        data: () => ({
            submitStatus: true,
            error_message:"",
            user:{
              user_type:"supplier",
              full_names:"",
              phone_number:"",
              email_address:"",
              company_name:"",
              password:"",
              company_id:""
            },
            v_code_val:"",
            v_code:"",
            isLoading: false,
            fullPage: false,
            intended_url:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
          var url_arr = location.href.split("/");
          this.user.company_id = url_arr[4];

          console.log( this.user);
        },
        methods:{
          verifyCode(){
            var self = this;

            if(this.v_code_val == this.v_code){

              this.$refs.verification_code.close();

              this.isLoading = true;

              axios.post('/register', this.user)
                  .then(function (response) {

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                      self.$toastr.s("Registration successful!");

                      location.replace("/login");

                    }
                    else{

                      self.$refs.verification_code.open();

                      self.$toastr.e(response.data.message);
                    }

                  })
                  .catch(function (error) {
                    self.isLoading = false;

                    console.log(error);
                  });
            }
            else{
              this.$toastr.e("Verification code does not match");
            }


          },
          onChange(v) {

          },

          onComplete(v) {
            this.v_code = v;
          },
            getIntendedURL(){
                //getIntendedURL

                let self = this;

                axios.get("/getIntendedURL")
                    .then(function (response) {
                        self.intended_url = response.data;
                    })
                    .catch(function (error) {
                        console.log(error);
                    })
            },



            getAccountExpiryDetails(){

                let self = this;

                self.loading = true;

                axios.get('/getAccountExpiryDetails/'+self.email)
                    .then(function (response){

                        self.loading = false;

                        if(response.data.statusCode == 200){
                            let days = response.data.message;

                            //console.log(days);

                            if(days > 0){

                                self.loginUser();
                            }
                            else{
                                self.$toastr.e("Your procure license has expired.");
                            }
                        }
                        else{
                            self.$toastr.e(response.data.message);
                        }



                    })
                    .catch(function (error) {
                        self.loading = false;

                    });
            },

            checkIfEmailExists(){
                var self = this;

                this.isLoading = true;

                axios.post('/checkIfEmailExists', this.user)
                    .then(function (response){

                      self.isLoading = false;

                      if(response.data.status_code == 200){
                        self.registerUser();
                      }
                      else{
                        self.$toastr.e(response.data.message);
                      }
                    })
                    .catch(function (error) {
                      self.isLoading = false;
                      self.$toastr.e("An error occurred. Please try again");
                      console.log(error);
                    });
          },

            registerUser(){
                var self = this;

                this.isLoading = true;

                axios.post('/sendVerificationCode', this.user)
                    .then(function (response){

                      console.log(response.data);

                        self.isLoading = false;

                       if(response.data.statusCode == 200){

                            self.v_code_val = response.data.message;

                            self.$refs.verification_code.open();
                        }
                        else{
                            self.$toastr.e(response.data.message);
                        }
                    })
                    .catch(function (error) {
                        self.isLoading = false;
                        self.$toastr.e("An error occurred. Please try again");
                        console.log(error);
                    });
            },
            validateBeforeSubmit(){
              this.$v.$touch();
              if (this.$v.$invalid) {
                this.error_message = "Please fill in the required fields";
                this.submitStatus = false;

              } else {
                this.submitStatus = true;
                this.checkIfEmailExists();
              }

            }
        },
        validations: {
          user:{
            full_names:{
              required
            },
            phone_number:{
              required
            },
            email_address:{
              required
            },
            company_name:{
              required
            },
            password:{
              required
            }
          }
        },
        components:{
            'vue-ladda': VueLadda,
          SweetModal,
          CodeInput,
          Loading
        }
    }
</script>

<style>
.login-box {
  width: 500px !important;
  margin: 0 auto;
}
.form-material .form-control{
  border: 1px solid #ccc !important;
  background-color: #fff !important;
}
.input, .react-code-input-container{
  width: 269px !important;
}
</style>
