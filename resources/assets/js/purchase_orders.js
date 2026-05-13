import create_po from './components/CreatePO.vue';
import all_purchase_orders from './components/AllPurchaseOrders.vue';
import create_po_irf from './components/CreatePOIRF.vue';
import all_purchase_orders_irf from './components/AllPurchaseOrdersIRFs.vue';
import purchase_order_download from './components/PurchaseOrderDownload.vue';


new Vue({
    el: '#purchase_orders1',
    data: {

    },
    methods:{


    },
    components:{
        create_po,
        all_purchase_orders,
        create_po_irf,
        purchase_order_download,
        all_purchase_orders_irf
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});