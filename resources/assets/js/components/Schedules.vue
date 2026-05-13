<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="row" style="margin-bottom: 20px;">
            <div class="col-md-12">
                <a class="btn btn-danger float-right" href="/createSchedule" > <i class="fa fa-plus"></i> Add new </a>
            </div>
        </div>

        <v-card>
            <v-data-table
                    v-model="selected"
                    :headers="headers"
                    :items="schedules"
                    item-key="id"
                    :rows-per-page-items="rowsPerPageItems"
            >
                <template slot="items" slot-scope="props">

                    <td>
                        {{ props.item.name }}
                    </td>
                    <td>
                        {{ props.item.start_date }}
                    </td>
                    <td>
                        {{ props.item.end_date }}
                    </td>
                    <td>
                        <ul>
                            <li v-for="day in props.item.days"> {{ day.day }}</li>
                        </ul>
                    </td>
                    <td>
                        {{ props.item.desk_name }}
                    </td>

                    <td class="center">
                        <a data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success"> <i class="fa fa-edit"></i> </a>
                        <button style="margin-top: 5px;" v-on:click="deleteSchedule(props.item)"  data-toggle="tooltip" data-placement="top"  class="btn btn-info"> <i class="fa fa-trash"></i> </button>
                    </td>
                </template>
            </v-data-table>
        </v-card>


        <sweet-modal ref="addSchedule" title="Add Schedule" >

            <form action="#"  v-on:submit.prevent="saveDesk" class="form-horizontal" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="form-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Employee:</label>
                                <div >
                                    <multiselect   v-model="schedule.user_id" :options="users"  placeholder="Search employee"  label="name" track-by="name"></multiselect>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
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
                    </div>

                    <div class="row">
                        <div class="col-md-12">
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
                            <div class="form-group">
                                <label class="control-label"><strong>Shift Days:</strong></label>

                                <div v-for="day in days">
                                    <label>
                                        <input type="checkbox" v-model="schedule.days" name="shift_days"  :value="day" /> {{ day }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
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
            </form>

        </sweet-modal>

        <sweet-modal ref="deleteSchedule" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Remove "{{ desk.desk_name }}" from the system?
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue </button>
                    </div>
                </div>
            </div>


        </sweet-modal>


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
        name: 'schedules',
        data: () => ({

            days:["Monday","Tuesday","Wednesday","Thursday","Friday"],
            desk:{
                desk_name:""
            },
            isLoading: false,
            fullPage: true,
            schedule:{
                user_id:"",
                start_date:"",
                end_date:"",
                days:[],
                desk_id:""
            },
            selected:[],
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Employee', value: 'name' , sortable: false},
                { text: 'Start date', value: 'start_date' , sortable: false},
                { text: 'End date', value: 'end_date' , sortable: false},
                { text: 'Shift Days', value: 'shift_days' , sortable: false},
                { text: 'Desk', value: 'desk' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],

            desks:[],
            users:[],
            schedules:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDesks();
            this.getAllUsers();
            this.getSchedules();
        },

        methods:{
            confirmDelete(){
                let self = this;

                this.$refs.deleteDesk.close();

                this.isLoading = true;

                axios.post('/deleteDesk', this.desk)
                    .then(function (response) {

                        self.isLoading = false;

                        self.$refs.successdeletedtaxentry.open();


                    })
                    .catch(function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });

            },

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
            getSchedules(){
                let self = this;

                this.isLoading = true;

                axios.get('/getSchedules')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.schedules = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });

            },
            deleteSchedule(schedule){
                this.$refs.deleteSchedule.open();

                this.desk = schedule;
            },

            addScheduleModal(){
                this.$refs.addSchedule.open();

            },

            saveDesk(){
                let self = this;

                this.$refs.addDesk.close();

                this.isLoading = true;

                axios.post('/addDesk', this.desk)
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){

                            self.$toastr.s("Success");

                            self.getDesks();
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

