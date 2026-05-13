<template>
        <div class="main-header" v-on:poapproved="broadCastNotification">
            <div class="logo">
                <img src="/images/procure_logo.png" alt="" style="width: 166px;height: 45px;margin-left: 30px;">
            </div>

            <div style="margin: auto;">
                <a style="font-size: 1.5em;font-weight: 700;" href="#" class="btn  dropdown-toggle mr-3" id="dropdownMegaMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="i-Home-2"></i> {{ company.name }} </a>
                <div class="dropdown-menu text-left" aria-labelledby="dropdownMenuButton" id="company-switch">
                    <ul class="links" style="list-style-type: none;font-size:1em;">
                        <li @click="switchCompany(entity)" v-if="company.name != entity.name" v-for="entity in companies">
                            <a href="#"> <!--<i v-if="entity.name == 'Create new company'" class="fa fa-plus"></i>--> &nbsp;&nbsp; {{ entity.name }} <!--<span class="badge badge-danger" style="color: #fff;" v-if="entity.notification_count"> {{ entity.notification_count }} </span>--> </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="header-part-right">

                <div style="margin: auto;" v-if="!permissions.includes('Supplier') && !permissions.includes('Inventory')">
                    <a v-if="departments.length > 0" style="font-size: 1.5em;border-radius: 0px;font-weight: 700;margin-right: 15px;" href="#" class="btn btn-primary  dropdown-toggle mr-3"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="i-Add"></i> New Purchase Order </a>
                    <a v-else style="font-size: 1.5em;border-radius: 0px;font-weight: 700;margin-right: 15px;" href="/createPurchaseOrder" class="btn btn-primary"  > <i class="i-Add"></i> New Purchase Order </a>
                    <div id="department-switch" class="dropdown-menu text-left" aria-labelledby="dropdownMenuButton" v-if="departments.length > 0" >
                        <ul class="links" style="list-style-type: none;font-size:1em;" >
                            <li  v-for="department in departments"><a :href="'/department/'+department.department_id+'/0/createPurchaseOrder'"> {{ department.department_name }}</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Notificaiton -->
                <div class="dropdown">
                    <div class="badge-top-container" role="button" id="dropdownNotification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="badge badge-primary" v-if="notifications.length > 0"> {{ notifications.length }}</span>
                        <i class="i-Bell text-muted header-icon"></i>
                    </div>
                    <!-- Notification dropdown -->
                    <div  v-if="notifications.length > 0" class="dropdown-menu dropdown-menu-right notification-dropdown rtl-ps-none" aria-labelledby="dropdownNotification" data-perfect-scrollbar data-suppress-scroll-x="true">
                        <div class="dropdown-item d-flex" v-for="notification in notifications">
                            <div class="notification-icon">
                                <i class="i-Speach-Bubble-6 text-primary mr-1"></i>
                            </div>
                            <div class="notification-details flex-grow-1">
                                <p class="m-0 d-flex align-items-center">
                                    <a style="cursor: pointer;" @click="markAsRead(notification)"><span>Purchase request from {{ notification.data.from }}</span></a>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div v-else class="dropdown-menu dropdown-menu-right notification-dropdown rtl-ps-none" aria-labelledby="dropdownNotification" data-perfect-scrollbar data-suppress-scroll-x="true">
                        <p style="padding:10px;">You have no new notifications</p>
                    </div>
                </div>
                <!-- Notificaiton End -->
                <!-- User avatar dropdown -->
                <div class="dropdown">
                    <div class="user col align-self-end">

                        <img src="/procure/images/account.png" id="userDropdown" alt="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <div  class="dropdown-header" style="font-size: 1.2em;margin-bottom: 5px;border-bottom: 1px solid #ccc;display: block;width: 100%;">
                                <i class="i-Lock-User mr-1"></i> {{ loggedInUser }}
                            </div>
                            <a class="dropdown-item" v-if="!permissions.includes('Supplier')"  href="/addSupplier">Add supplier</a>
                            <a class="dropdown-item" v-if="user_type == 'company admin'" href="/admin">Company Dashboard</a>
                            <a class="dropdown-item" v-if="user_type == 'admin'" href="/super">View Companies</a>
                            <a class="dropdown-item" v-if="permissions.includes('company admin')" href="/settings">Company Settings</a>
                            <a class="dropdown-item" v-if="permissions.includes('company admin')" href="/reports">Reports</a>
                            <a class="dropdown-item" v-if="permissions.includes('company admin')" href="/changePassword">Change Password</a>
                            <a class="dropdown-item" href="/logout">Logout</a>
                        </div>
                    </div>
                </div>
            </div>


        </div>

</template>

<script>



    export default {
        name: 'notifications',
        data: () => ({
            notifications:[],
            loggedInUser:"",
            permissions:[],
            user_type:"",
            departments:[],
            company_name:"",
            company:{},
            companies:[],
            isLoading: false,
            fullPage: true,
            view_landing_page: false,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),

        created(){
            let self = this;
            window.events.$on('poapproved', () => {
                self.getUnreadNotifications();
            })
        },
        mounted() {

            this.getUnreadNotifications();
            this.getUserPermissions();
            this.getCompanies();
            this.getCurrentCompany();
            this.getDepartments();

        },
        methods:{

            getDepartments(){

                let self = this;

                axios.get('/getEmployeeDepartments')
                    .then(function (response){

                        self.departments = response.data
                    })
                    .catch(function (error) {

                    });
            },

            validateBeforeSubmit(){
                let self = this;

                this.$refs.createCompany.close();

                this.isLoading = true;
                axios.post("/createNewCompany",{company_name: this.company_name})
                    .then(function (response) {

                        self.isLoading = false;
                        if(response.data.status_code == 200){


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

            switchCompany(entity){

                this.company = entity;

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
            },
            getUserPermissions(){
                let self = this;

                axios.get('/getUserPermissions')
                    .then(function (response){

                        self.loggedInUser = response.data.email;

                        self.user_type = response.data.user_type;

                        self.permissions = response.data.permissions
                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                        console.log(error);
                    });
            },
            getUnreadNotifications(){

                let self = this;

                axios.get('/unreadNotifications')
                    .then(function (response){

                        self.notifications = response.data
                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");

                    });
            },
            markAsRead(notification){
                let self = this;

                axios.post('/markAsRead',{notification_id: notification.id})
                    .then(function (response){

                        location.replace("/poDetails/"+notification.data.po_id);


                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                        console.log(error);
                    });
            },
            broadCastNotification(){
                alert("Broadcast working");
            }
        }
    }
</script>