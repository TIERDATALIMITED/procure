<template>
    <div >

        <form action="/saveInventoryGroup" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf">

            <div class="form-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Name</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" required name="inventory_group_name" placeholder="">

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
        name: 'create-inventory-group-form',
        data: () => ({
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

        },
        methods:{

        }
    }
</script>
