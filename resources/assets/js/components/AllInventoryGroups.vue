<template>
    <div >



        <v-card>
            <fieldset class="custom-border">
                <legend class="custom-border">
                    Inventory groups
                </legend>

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <a href="#" @click="addInventoryGroup" class="btn btn-danger float-right btn-sm">Add New </a>
                    </div>
                </div>

                <br/>

                <v-data-table

                        :headers="headers"
                        :items="inventory_groups"
                        item-key="id"
                        :rows-per-page-items="rowsPerPageItems"
                >
                    <template slot="items" slot-scope="props">

                        <td>
                            {{props.item.id  }}
                        </td>
                        <td>
                            {{ props.item.name }}
                        </td>


                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a href="#"  class="dropdown-item">Edit</a>
                                    <a @click="deleteGroup(props.item)" class="dropdown-item">Archive</a>
                                </div>
                            </div>
                        </td>
                    </template>
                </v-data-table>
            </fieldset>

        </v-card>

        <sweet-modal ref="deleteinventorygroup" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Deleting inventory group {{ inventory_group.name }}, continue?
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
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Delete inventory group </button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="addInventory" title="Add inventory group" >


            <form action="#" class="form-horizontal" v-on:submit.prevent="saveInventoryGroup" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Name</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" v-model="inventory_group.inventory_group_name" required name="inventory_group_name" placeholder="">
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

        <sweet-modal ref="successdeletedinventorygroupentry" icon="success">
            Inventory group deleted from system
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'

    export default {
        name: 'inventory-groupd',
        data: () => ({
            headers: [
                { text: 'Id', value: 'id' , sortable: false},
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Options', value: 'options', sortable: false },
            ],
            inventory_groups: [],
            inventory_group: {
                inventory_group_name:""
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getInventoryGroups();
        },
        methods:{
            saveInventoryGroup(){
                let self = this;

                this.isLoading = true;

                this.$refs.addInventory.close();

                axios.post('/saveInventoryGroup', this.inventory_group).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getInventoryGroups();

                    }
                    else{
                        self.error_message = response.data.message;
                        self.$refs.errorlpo.open();
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });
            },
            addInventoryGroup(){
                this.$refs.addInventory.open();
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteinventorygroup.close();

                axios.post('/deleteInventoryGroup', {
                    inventory_group_id: this.inventory_group.id
                }).then(function (response){
                        console.log(response);

                        self.$refs.successdeletedinventorygroupentry.open();

                        location.replace("/allInventoryGroups");

                    })
                    .catch(function (error) {
                        console.log(error);
                    });

            },
            getInventoryGroups(){
                var self = this;

                axios.get('/getInventoryGroups')
                    .then(
                        function(response){

                            console.log(self.inventory_groups );

                            self.inventory_groups = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteGroup(inventory_group){
                this.$refs.deleteinventorygroup.open();

                this.inventory_group = inventory_group;
            }
        },
        components:{
            SweetModal
        }
    }
</script>
<style scoped>
    fieldset.custom-border {
        border: 1px groove #ddd !important;
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 0 0 1.5em 0 !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 0px 0px 0px 0px #000;
    }

    legend.custom-border {
        width: auto;
        padding: 0 10px;
        border-bottom: none;
    }
</style>
