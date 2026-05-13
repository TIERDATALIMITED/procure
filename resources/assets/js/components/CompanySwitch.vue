<template>
    <div data-app style="background-color: #fff;padding-left: 10px;padding-right: 10px;">



    </div>
</template>

<script>

    import {SweetModal} from 'sweet-modal-vue';
    import VeeValidate from 'vee-validate';
    import Toastr from 'vue-toastr';
    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.use(Toastr);

    Vue.use(VeeValidate);
    export default {
        name: 'company-switch',
        data: () => ({
            company_name:"",
            company:{},
            companies:[],
            isLoading: false,
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getCompanies();
            this.getCurrentCompany();
        },
        methods:{
            validateBeforeSubmit(){
                let self = this;

                this.$refs.createCompany.close();

                this.isLoading = true;
                axios.post("/createNewCompany",{company_name: this.company_name})
                    .then(function (response) {

                        self.isLoading = false;
                        if(response.data.status_code == 200){

                            self.$toastr.s("Company created");

                            location.replace("/switch/"+response.data.company_id);
                        }
                        else {
                            self.$toastr.e(response.data.message);
                        }
                    })
                    .catch(function (error) {
                        self.isLoading = false;
                        self.$toastr.e("An error occurred. please try again");
                    });
            },

            switchCompany(){

                if(this.company.id > 0){
                    location.replace("/switch/"+this.company.id);
                }
                else{
                    this.$refs.createCompany.open();
                }

            },
            getCurrentCompany(){
                let self = this;
                axios.get("/getCurrentCompany")
                    .then(function (response) {
                        self.company = response.data;
                    })
                    .catch();
            },

            getCompanies() {
                let self = this;
                axios.get("/getUserCompanies")
                    .then(function (response) {
                        self.companies = response.data;
                    })
                    .catch();
            }

        },

        components:{
            SweetModal,
            Loading
        }
    }
</script>
