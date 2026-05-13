<template>
    <div >
        <form class="form-horizontal form-material" v-on:submit.prevent="validateBeforeSubmit"  id="loginform" action="/resetPassword" method="post">

            <div class="text-center">
                <img style="width: 200px;height: 50px;margin-top: 30px;"  src="/images/procure_logo.png" />
            </div>
            <br/>
            <br/>
            <h3 class="box-title m-b-20 center-block"> Enter your email address to reset password</h3>


            <div class="form-group ">
                <div class="col-xs-12">
                    <input v-validate="'required|email'" class="form-control" type="email" id="email" name="email" v-model="email"  placeholder="Email Address" autocomplete="off" /> </div>

                <span class="label label-danger">{{ errors.first('email') }}</span>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>
            <div class="form-group text-center">
                <div class="col-xs-12 ">
                    <vue-ladda :loading="loading"  data-style="slide-left" button-class="btn btn-block  btn-info ">Reset Password</vue-ladda>
                </div>
            </div>
        </form>

    </div>
</template>

<script>

    import VueLadda from 'vue-ladda';
    import VeeValidate from 'vee-validate';
    import Toastr from 'vue-toastr';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    Vue.component('vue-ladda', VueLadda);
    Vue.use(VeeValidate);

    export default {
        name: 'reset-password-form',
        data: () => ({
            email:"",
            loading:false,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

        },
        methods:{
            sendEmail(){
                var self = this;

                this.loading = true;

                axios.post('/forgotPassword', {
                    email_address: self.email
                })
                    .then(function (response) {

                        self.loading = false;

                        console.log(response.data);

                        if(response.data.status_code == 200){
                            self.$toastr.s("Password reset instructions sent to your email");
                            location.replace("/logout");
                        }
                        else{
                            self.$toastr.e("An error occurred. Please try again later.");
                        }



                    })
                    .catch(function (error) {

                        self.loading = false;

                        self.$toastr.e("An error occurred. please try again");

                        console.log(error);
                    });
            },
            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.sendEmail();
                    }

                    //alert('Correct them errors!');
                });
            }
        },
        components:{
            'vue-ladda': VueLadda
        }
    }
</script>
