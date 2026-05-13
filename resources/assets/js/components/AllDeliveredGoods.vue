<template>
    <div >

        <table id="example23" class="table color-table primary-table table-hover table-bordered">
            <thead>
            <tr>
                <th style="color: #000;">Date</th>
                <th style="color: #000;">PO #</th>
                <th style="color: #000;">Number of Items Delivered</th>
                <th style="color: #000;">Supplier</th>
            </tr>
            </thead>
            <tbody>
                <tr v-for="purchase_order in purchase_orders"  style="cursor: pointer;" v-on:click="purchaseOrderClicked(purchase_order)" >
                <td>
                    {{ purchase_order.submitted_on }}
                </td>
                <td>
                    {{ purchase_order.po_number }}
                </td>

                <td>
                    {{ purchase_order.from }}
                </td>
                <td>
                    {{ purchase_order.supplier_name }}
                </td>
            </tr>
            </tbody>
        </table>

    </div>
</template>

<script>

    export default {
        name: 'purchase-orders',
        data: () => ({
            purchase_orders: [],
            purchase_order: {},
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getPurchaseOrders();
        },
        methods:{

            purchaseOrderClicked(purchaseOrder){
                location.replace('/poDetails/'+purchaseOrder.po_id)
            },

            getPurchaseOrders(){
                var self = this;

                axios.get('/getDeliveredGoods')
                    .then(
                        function(response){

                            self.purchase_orders = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            }
        },
        components:{

        }
    }
</script>
