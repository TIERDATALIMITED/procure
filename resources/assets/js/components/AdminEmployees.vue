<template>
    <div>
        <v-app-bar app color="primary" dark>
            <v-toolbar-title></v-toolbar-title>
        </v-app-bar>

        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>

        <v-app-bar app color="primary" dark dense>
            <v-text-field v-model="filter" label="Filter by email" append-icon="mdi-magnify"></v-text-field>
        </v-app-bar>

        <v-card style="max-height: 400px; overflow-y: scroll;" class="mt-12" sticky>
            <v-data-table v-if="filteredEmployees.length > 0" :headers="headers" :items="filteredEmployees" item-key="id"  :rows-per-page-items="rowsPerPageItems" sticky-header>

                <template slot="items" slot-scope="props">
                    <td>
                        {{ props.item.name }}
                    </td>
                    <td>
                        {{ props.item.email }}
                    </td>
                    <td>
                        {{ props.item.phone_number }}
                    </td>
                    <td>
                        {{ props.item.user_type }}
                    </td>
                    <td>
                        {{ props.item.companies }}
                    </td>
                    <td>
                        {{ props.item.status }}
                    </td>
                    <td>
                        {{ props.item.expiry }}
                    </td>
                    <td>
                        <v-btn color="red" dark @click="showArchiveModal(props.item.id)">Archive</v-btn>
                    </td>
                </template>
            </v-data-table>
            <div v-else>
                No employees found.
            </div>
        </v-card>

        <v-dialog v-model="archiveModal" max-width="500">
            <v-card>
                <v-card-title class="headline">Confirm Archive</v-card-title>
                <v-card-text>
                    Are you sure you want to archive this user?
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="green darken-1" text @click="archiveModal = false">Cancel</v-btn>
                    <v-btn color="red darken-1" text @click="archiveUser(employee_id)">Archive</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import Loading from 'vue-loading-overlay';

export default {
    // name: 'admin-employees',
    data: () => ({
        total_pages: 0,
        current_page: 1,
        rowsPerPageItems: [1000],
        headers: [
            { text: 'Name', value: 'name', sortable: false },
            { text: 'Email', value: 'email', sortable: false },
            { text: 'Phone Number', value: 'phone_number', sortable: false },
            { text: 'User Type', value: 'user_type', sortable: false },
            { text: 'Companies', value: 'companies', sortable: false },
            { text: 'Status', value: 'status', sortable: false },
            { text: 'Expiry Date', value: 'expiry', sortable: false },
            { text: 'Actions', value: 'actions', sortable: false },
        ],

        employees: [],
        employee: {},
        employee_id: "",
        isLoading: false,
        fullPage: true,
        csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        filter: '',
        archiveModal: false
    }),
    mounted() {
        this.getEmployees();
    },

    computed: {
        filteredEmployees() {
            return this.employees.filter(employee => employee.email.toLowerCase().includes(this.filter.toLowerCase()));
        }
    },

    methods: {
        getEmployees() {
            let self = this;

            this.isLoading = true;

            axios.get("/admin/getAllUsersByAccount").then(function (response) {
                self.isLoading = false;

                console.log(response.data);

                self.employees = response.data;

                if (self.employees.length == 0) {
                    self.$toastr.s("No employees found.");
                }

            }).catch(function (error) {
                self.isLoading = false;

                console.log(error);
            });
        },
        showArchiveModal(id) {
            this.employee_id = id;
            this.archiveModal = true;
        },
        archiveUser(id) {
            let self = this;

            axios.post("/admin/archiveUserFromAllCompanies", {id: id}).then(function (response) {
                self.isLoading = false;

                console.log(response.data);

                self.getEmployees();

                self.$toastr.s("User archived successfully.");

            }).catch(function (error) {
                self.isLoading = false;

                console.log(error);
            });
            this.archiveModal = false;
        }

    },

    components: {
        Loading
    },
}
</script>
