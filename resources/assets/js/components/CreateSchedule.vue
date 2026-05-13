<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <form action="#"  v-on:submit.prevent="saveSchedule" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf">

            <div class="container">
                <div class="form-body">



                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Employee:</label>
                                <div >
                                    <multiselect   v-model="schedule.user" :options="users"  placeholder="Search employee"  label="name" track-by="name"></multiselect>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <hr/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label"><strong>Start Date:</strong></label>

                                <div>

                                    <date-picker
                                            style="width: 100%;"
                                            v-model="schedule.start_date"
                                            format="YYYY-MM-DD"
                                            type="date"
                                            placeholder="Select date"
                                    ></date-picker>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label"><strong>End Date:</strong></label>

                                <div>

                                    <date-picker
                                            style="width: 100%;"
                                            v-model="schedule.end_date"
                                            format="YYYY-MM-DD"
                                            type="date"
                                            placeholder="Select date"
                                    ></date-picker>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <hr/>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label"><strong>Shift Days:</strong></label>

                                <div v-for="day in days">
                                    <label>
                                        <input type="checkbox" v-model="schedule.days" name="shift_days"  :value="day" /> {{ day.name }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label"><strong>Desk:</strong></label>

                                <div v-for="desk in desks">
                                    <label :for="desk.id">
                                        <input type="radio" :id="desk.id" name="desk" v-model="schedule.desk_id"  :value="desk.id" /> {{ desk.desk_name }}
                                    </label>

                                </div>
                            </div>
                        </div>
                    </div>



                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success pull-right">Submit</button>

                        </div>
                    </div>
                </div>
            </div>


        </form>


    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Toastr from 'vue-toastr';
    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';
    import Multiselect from 'vue-multiselect';


    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    export default {
        name: 'create-schedule',
        data: () => ({


            days:[
                {id:1, name:"Monday"},
                {id: 2, name:"Tuesday"},
                {id: 3, name:"Wednesday"},
                {id: 4, name:"Thursday"},
                {id: 5, name:"Friday"}
                ],
            desk:{
                desk_name:""
            },
            isLoading: false,
            fullPage: true,
            schedule:{
                user:"",
                start_date:"",
                end_date:"",
                days:[],
                desk_id:""
            },


            desks:[],
            users:[],
            schedules:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDesks();
            this.getAllUsers();
        },

        methods:{


            getDesks(){
                let self = this;

                this.isLoading = true;

                axios.get('/desks')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.desks = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            getAllUsers(){
                let self = this;

                this.isLoading = true;

                axios.get('/getAllUsers')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.users = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },



            saveSchedule(){
                let self = this;

                this.isLoading = true;

                this.schedule.user_id = this.schedule.user.id;

                axios.post('/saveSchedule', this.schedule)
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){

                            self.$toastr.s("Success");

                            location.replace("/humanResource");
                        }
                        else{
                            self.$toastr.e(response.data.message);

                        }


                    })
                    .catch(function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });
            }
        },
        components:{
            Loading,
            SweetModal,
            Multiselect,
            DatePicker
        }
    }
</script>
<style type="text/css">
    .v-datatable__actions{
        display:none;
    }
    .v-datatable thead{
        background-color: #663399;
    }

    table.v-table thead th{
        color:#fff;
        font-weight: 700;
        font-size: 1em;
    }

    .nav-pills .nav-link.active, .nav-pills .show>.nav-link{
        background-color:#663399;
        color:#fff;
    }

    .nav-pills .nav-link{
        border-radius: 0px;
    }

    .nav-pills ul li a{
        color:#fff;
    }

    .theme--light.v-table thead th{
        color:#fff;
    }

</style>

