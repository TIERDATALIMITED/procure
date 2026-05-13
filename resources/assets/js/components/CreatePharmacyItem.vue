<template>
    <div >

        <form action="/createNewPharmacyItem" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Item Name</label>
                            <div class="col-md-9">
                                <input required type="text" class="form-control" placeholder="" name="inventory_item" id="inventory_item">

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Inventory group</label>
                            <div class="col-md-9">
                                <select required class="form-control custom-select" name="inventory_group" id="inventory_group">
                                    <option value="">-- Select Inventory group --</option>
                                    <option v-for="inventory_group in inventory_groups" :value="inventory_group.id"> {{ inventory_group.name }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
                <!--/row-->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Opening Stock</label>
                            <div class="col-md-9">
                                <input required type="text" class="form-control" placeholder="" name="opening_stock" id="opening_stock">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Reorder Level</label>
                            <div class="col-md-9">
                                <input required type="text" class="form-control" placeholder="" name="reorder_level" id="reorder_level">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Warehouse</label>
                            <div class="col-md-9">
                                <select required class="form-control custom-select" name="warehouse" id="warehouse">
                                    <option value="">-- Select Warehouse --</option>
                                    <option v-for="warehouse in warehouses" :value="warehouse.id"> {{ warehouse.name }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"> SKU:</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" placeholder="" name="sku" id="sku" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Expiration Date:</label>
                            <div class="col-md-9">
                                <input type="text" autocomplete="off" class="form-control mydatepicker" placeholder="" name="expiration_date" id="expiration_date" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Description</label>
                            <div class="col-md-9">
                                <textarea class="form-control" rows="5" name="description" id="description"></textarea>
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

    </div>
</template>

<script>
    export default {
        name: 'create-inventory-item-form',
        data: () => ({
            warehouses:[],
            inventory_groups:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getWarehouses();
            this.getInventoryGroups();
        },
        methods:{
            getWarehouses(){
                var self = this;

                axios.get('/getWarehouses')
                    .then(
                        function(response){

                            self.warehouses = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            getInventoryGroups(){
                var self = this;

                axios.get('/getInventoryGroups')
                    .then(
                        function(response){
                            self.inventory_groups = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            }
        }
    }
</script>
