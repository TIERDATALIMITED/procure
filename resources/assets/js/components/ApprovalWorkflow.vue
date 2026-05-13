<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>




        <div class="row">
            <div v-for="approval_workflow_step in approval_workflow_steps" class="col-md-3">

                <div class="text-center">
                    <div class="approval-step">{{ approval_workflow_step.step_order }}</div>
                </div>
                <br/>
                <br/>
                <div class="card  mb-4">
                    <div class="card-body" style="width: 100%;">
                        <div style="clear: both;width: 100%;">
                            <div class="card-title" style="width: 100%;clear: both;display: block;">
                                <span class="float-left" style="font-size:1.2em;">{{ approval_workflow_step.step_name }} </span>
                                <span class="float-right">
                                <a @click="addApproverToStep(approval_workflow_step.approval_workflow_step_id)" style="cursor:pointer;"> <i style="color:#142B81;" class="fa fa-user-plus"></i> </a>
                                    <a @click="openEditApprovalStep(approval_workflow_step)" style="cursor:pointer;"> <i style="color:#006622;" class="fa fa-edit"></i> </a>
                                     <a @click="openDeleteApprovalStep(approval_workflow_step)" style="cursor:pointer;"> <i style="color:#b32d00;" class="fa fa-remove"></i> </a>
                            </span>
                            </div>
                        </div>


                        <br/>
                        <br/>

                        <div class="content" >
                            <div class="card pt-4 pb-4" style="width: 100%;clear: both;display: block;" v-for="approver in approval_workflow_step.approvers">
                                <div class="card-body" style="width: 100%;clear: both;display: block;">
                                    <span class="float-left">
                                        {{ approver.name }}
                                    </span>
                                    <span class="float-right">
                                        <a  style="cursor: pointer;color:#006622;" @click="editApprover(approver, approval_workflow_step.approval_workflow_step_id)" ><i style="font-size:14px;" class="fa fa-edit"></i></a>
                                        <a style="cursor: pointer;color:#b32d00;" @click="deleteApprover(approver)"><i style="font-size:14px;" class="fa fa-2x fa-remove"></i></a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <button @click="openAddStepModal" class="btn btn-success btn-lg"><i class="fa fa-plus-circle"></i> Add Step</button>
            </div>
        </div>

        <sweet-modal ref="addStep" title="Add Step" >

            <form action="#" class="form-horizontal" v-on:submit.prevent="saveApprovalStep" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="form-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="control-label text-right col-md-3">Name</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" v-model="step_name" required name="warehouse_name" placeholder="">

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success pull-right">Save</button>

                        </div>
                    </div>
                </div>
            </form>

        </sweet-modal>
        <sweet-modal ref="editStep" title="Edit Step" >

            <form action="#" class="form-horizontal" v-on:submit.prevent="saveEditedApprovalStep" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="form-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="control-label text-right col-md-3">Name</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" v-model="approval_step.step_name" required  placeholder="">

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success pull-right">Save</button>

                        </div>
                    </div>
                </div>
            </form>

        </sweet-modal>



        <sweet-modal ref="deleteStep" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Delete <strong> {{ approval_step.step_name}} </strong> step from approval workflow, confirm?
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
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit </button>
                    </div>
                </div>
            </div>

        </sweet-modal>

        <sweet-modal ref="deleteApprover" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Delete <strong> {{ approver.name}} </strong> step from approval workflow, confirm?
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
                        <button v-on:click="confirmDeleteApproverFromWorkflow" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit </button>
                    </div>
                </div>
            </div>

        </sweet-modal>

        <sweet-modal ref="addApproverToStep"  title="Add approver" width="50%">

            <form method="post" action="#" v-on:submit.prevent="addApprover">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label> <strong>Employee</strong> </label> <br/>
                        <select class="form-control" v-model="approver.user_id">
                            <option :value="user.id" v-for="user in users">{{ user.full_name }} - {{ user.email_address }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label> <strong>Alternate Approver</strong> </label> <br/>
                        <select class="form-control" v-model="approver.alternate_user_id">
                            <option :value="user.id" v-for="user in users">{{ user.full_name }} - {{ user.email_address }}</option>
                        </select>
                        <small class="form-text text-muted">Select an alternate approver in case the primary approver is unavailable.</small>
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
                        <label>
                            <strong>Threshold</strong>
                        </label> <br/>

                        <label for="any">
                            <input id="any" type="radio" value="any" v-model="approver.threshold"> Any
                        </label> <br/>
                        <label for="less">
                            <input id="less" type="radio" value="less" v-model="approver.threshold"> Less than or equal
                        </label> <br/>
                        <label for="greater">
                            <input id="greater" type="radio" value="greater" v-model="approver.threshold"> Greater
                        </label> <br/>
                        <label for="range">
                            <input id="range" type="radio" value="range" v-model="approver.threshold"> Range
                        </label>
                    </div>

                    <div class="form-group" v-if="approver.threshold != 'any'">
                        <div class="row">
                            <div class="col-md-6">
                                <label v-if="approver.threshold == 'range'">From:</label>
                                <label v-else>Amount</label>
                                <input type="number" class="form-control" v-model="approver.threshold_minimum" />
                            </div>
                            <div class="col-md-6" v-if="approver.threshold == 'range'">
                                <label>To:</label>
                                <input type="number" class="form-control" v-model="approver.threshold_maximum" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label><strong>Department(s): </strong></label> <br/>

                        <label for="all_departments_selected">
                            <input id="all_departments_selected" @change="selectedAllDepartments" value="all" type="checkbox" v-model="all_departments_selected"> <strong>All Departments </strong>
                        </label>

                        <br/>

                        <ul style="list-style-type: none;">
                            <li v-for="department in departments">
                                <input v-model="approver.departments" type="checkbox" :value="department" >&nbsp;&nbsp; {{ department.department_name }}
                            </li>
                        </ul>

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <button class="btn btn-success" type="submit">Submit</button>
                </div>
            </div>
        </form>
        </sweet-modal>

        <sweet-modal ref="editAddApprover"  title="Edit approver details" width="50%">

            <form method="post" action="#" v-on:submit.prevent="editWorkflowApprover">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label> <strong>Employee</strong> </label> <br/>
                            <select class="form-control" v-model="approver.user_id">
                                <option :value="user.id" v-for="user in users">{{ user.full_name }} - {{ user.email_address }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label> <strong>Alternate Approver</strong> </label> <br/>
                            <select class="form-control" v-model="approver.alternate_user_id">
                                <option :value="user.id" v-for="user in users">{{ user.full_name }} - {{ user.email_address }}</option>
                            </select>
                            <!-- <small class="form-text text-muted"></small> -->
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
                            <label>
                                <strong>Threshold</strong>
                            </label> <br/>

                            <label for="any_edit">
                                <input id="any_edit" type="radio" value="any" v-model="approver.threshold"> Any
                            </label> <br/>
                            <label for="less_edit">
                                <input id="less_edit" type="radio" value="less" v-model="approver.threshold"> Less than or equal
                            </label> <br/>
                            <label for="greater_edit">
                                <input id="greater_edit" type="radio" value="greater" v-model="approver.threshold"> Greater
                            </label> <br/>
                            <label for="range_edit">
                                <input id="range_edit" type="radio" value="range" v-model="approver.threshold"> Range
                            </label>
                        </div>

                        <div class="form-group" v-if="approver.threshold != 'any'">
                            <div class="row">
                                <div class="col-md-6">
                                    <label v-if="approver.threshold == 'range'">From:</label>
                                    <label v-else>Amount</label>
                                    <input type="number" class="form-control" v-model="approver.threshold_minimum" />
                                </div>
                                <div class="col-md-6" v-if="approver.threshold == 'range'">
                                    <label>To:</label>
                                    <input type="number" class="form-control" v-model="approver.threshold_maximum" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Department(s): </strong></label> <br/>

                            <label for="all_departments_selected_edit">
                                <input id="all_departments_selected_edit" @change="selectedAllDepartments" value="all" type="checkbox" v-model="all_departments_selected"> <strong>All Departments </strong>
                            </label>

                            <br/>

                            <ul style="list-style-type: none;">
                                <li v-for="department in departments">
                                    <input v-model="approver.departments" type="checkbox" :value="department" >&nbsp;&nbsp; {{ department.department_name }}
                                </li>
                            </ul>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Alternate Approvers: </strong></label> <br/>                            

                            <br/>

                            <ul style="list-style-type: none;">
                                <li v-for="altApprover in approver.alternate_approvers" :key="altApprover.id">
                                    {{ altApprover.name }} ({{ altApprover.email }})
                                    <button style="margin-top: 8px;"  v-on:click="removeAlternateApprover(altApprover.id)" type="button" class="btn btn-danger btn-circle btn-sm"><i class="fa fa-times"></i> </button>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 text-center">
                        <button class="btn btn-success" type="submit">Submit</button>
                    </div>
                </div>
            </form>
        </sweet-modal>


    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'employees',
        data: () => ({
            approval_step:{
                step_name:""
            },
            all_departments_selected:false,
            users: [],
            departments:[],
            step_name:"",
            selected:[],
            isLoading: false,
            fullPage: true,
            rowsPerPageItems: [50, 100, 150, 200],
            user: {},
            username: "",
            search_item:"",
            loading:false,
            workflow_name:"",
            approval_workflow_steps:[],
            approver:{
                user_id:"",
                alternate_user_id:"",
                threshold:"",
                threshold_minimum:"",
                threshold_maximum:"",
                departments:[],
                alternate_approvers:[]
            },
            approval_workflow_step_id:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

            let url_arr = location.href.split("/");

            this.workflow_name = url_arr[4];

            this.getApprovalStepByWorkflow(this.workflow_name);
            this.getEmployees();
            this.getAllDepartmentsJson();
        },
        methods:{

            removeAlternateApprover(id){
                this.approver.alternate_approvers = this.approver.alternate_approvers.filter(function(altApprover){
                    return altApprover.id != id;
                });
            },

            openEditApprovalStep(approval_step){

                this.approval_step = approval_step;

                this.$refs.editStep.open();
            },


            openDeleteApprovalStep(approval_step){

                this.approval_step = approval_step;

                this.$refs.deleteStep.open();
            },

            editApprover(approver, approval_workflow_step_id){
                this.approver = approver;

                this.approval_workflow_step_id  = approval_workflow_step_id;

                this.$refs.editAddApprover.open();
            },

            deleteApprover(approver){
                this.approver = approver;

                this.$refs.deleteApprover.open();
            },

            selectedAllDepartments(){
                if(this.all_departments_selected){
                    this.approver.departments = this.departments;
                }
                else{
                    this.approver.departments = [];
                }
            },

            openAddStepModal(){
                this.$refs.addStep.open();
            },
            addApproverToStep(approval_workflow_step_id){
                this.approval_workflow_step_id = approval_workflow_step_id;
                this.$refs.addApproverToStep.open();
            },
            getApprovalStepByWorkflow(){
                var self = this;


                axios.get('/getApprovalStepByWorkflow/'+this.workflow_name).then(function (response){
                    self.approval_workflow_steps = response.data;
                    console.log('Approval Steps', self.approval_workflow_steps);

                })
                    .catch(function (error) {

                    });
            },
            saveApprovalStep(){
                let self = this;

                this.isLoading = true;

                this.$refs.addStep.close();

                axios.post('/createApprovalStep', {
                    workflow_name: this.workflow_name,
                    step_name: this.step_name
                }).then(function (response){

                    self.isLoading = false;


                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getApprovalStepByWorkflow();

                    }
                    else{

                        self.$toastr.e(response.data.message);

                    }



                })
                    .catch(function (error) {
                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again.");
                    });
            },
            saveEditedApprovalStep(){
                let self = this;

                this.isLoading = true;

                this.$refs.editStep.close();

                this.approval_step.workflow_name = this.workflow_name;
                axios.post('/editApprovalStep', this.approval_step ).then(function (response){

                    self.isLoading = false;


                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getApprovalStepByWorkflow();

                    }
                    else{

                        self.$toastr.e(response.data.message);

                    }



                })
                    .catch(function (error) {
                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again.");
                    });
            },

            addApprover(){
                let self = this;

                this.isLoading = true;

                this.$refs.addApproverToStep.close();

                this.approver.workflow_name = this.workflow_name;
                this.approver.approval_workflow_step_id = this.approval_workflow_step_id;
                this.approver.alternate_user_id = this.approver.alternate_user_id == "" ? null : this.approver.alternate_user_id;



                axios.post('/createWorkflowApprover', this.approver).then(function (response){

                    self.isLoading = false;


                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getApprovalStepByWorkflow();

                    }
                    else{

                        self.$toastr.e(response.data.message);

                    }



                })
                    .catch(function (error) {
                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again.");
                    });
            },

            editWorkflowApprover(){
                let self = this;

                this.isLoading = true;

                this.$refs.editAddApprover.close();

                this.approver.workflow_name = this.workflow_name;
                this.approver.approval_workflow_step_id = this.approval_workflow_step_id;
                this.approver.alternate_user_id = this.approver.alternate_user_id == "" ? null : this.approver.alternate_user_id;

                axios.post('/editWorkflowApprover', this.approver).then(function (response){

                    self.isLoading = false;


                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getApprovalStepByWorkflow();

                    }
                    else{

                        self.$toastr.e(response.data.message);

                    }



                })
                    .catch(function (error) {
                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again.");
                    });
            },
            restoreUserModal(user){
                this.user = user;
                this.$refs.restoreUser.open();
            },
            openResetPasswordModal(user){
                this.user = user;
                this.$refs.resetPassword.open();
            },

            confirmDelete(){
                let self = this;

                this.$refs.deleteStep.close();

                this.approval_step.workflow_name = this.workflow_name;

                this.isLoading = true;

                axios.post('/deleteApprovalStep', this.approval_step ).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getApprovalStepByWorkflow();

                    }
                    else{

                        self.$toastr.e(response.data.message);

                    }



                    })
                    .catch(function (error) {

                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again.");
                    });

            },

            confirmDeleteApproverFromWorkflow(){
                let self = this;

                this.$refs.deleteApprover.close();

                this.isLoading = true;

                axios.post('/deleteApproverFromWorkflow', this.approver ).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getApprovalStepByWorkflow();

                    }
                    else{

                        self.$toastr.e(response.data.message);

                    }



                })
                    .catch(function (error) {

                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again.");
                    });

            },


            confirmResetPassword(){

                var self = this;

                this.$refs.resetPassword.close();

                axios.post('/resetEmployeePassword', this.user).then(function (response){


                    if(response.data.status_code == 200){

                        self.$refs.successPasswordReset.open();
                    }
                    else{
                        self.$refs.errordeleteduserentry.open();
                    }



                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });
            },
            confirmRestoreUser(){

                var self = this;

                this.$refs.restoreUser.close();

                axios.post('/restoreUser', this.user).then(function (response){


                    if(response.data.status_code == 200){

                        self.$refs.successRestoreUser.open();

                        location.replace("/employees");

                    }
                    else{
                        self.$refs.errordeleteduserentry.open();
                    }



                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });
            },
            getEmployees(page){
                var self = this;

                axios.get('/getEmployees')
                    .then(
                        function(response){

                            self.users = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getAllDepartmentsJson(){
                let self = this;

                axios.get('/getAllDepartmentsJson')
                    .then(
                        function(response){

                            self.departments = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getArchivedEmployees(page){
                var self = this;

                axios.get('/getArchivedEmployees?page='+page)
                    .then(
                        function(response){

                            self.users_archived = response.data.data;
                            self.paginationArchived =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteUser(user){
                this.$refs.deleteuserentry.open();

                this.user = user;

            }
        },
        computed: {

        },
        components:{
            SweetModal,
            Loading
        }
    }
</script>
<style type="text/css">
   .approval-step{
       background-color:#3F58B0;
       height: 40px;
       line-height: 40px;
       width: 40px;
       color:#fff;
       border-radius: 50%;
       font-size:1em;
       font-weight: bolder;
       margin: 0 auto;
   }


</style>
