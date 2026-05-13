import  create_inventory_item from './components/CreateInventoryItem.vue';
import inventory_items from './components/AllInventoryItems.vue';
import low_inventory_items from './components/LowInventoryItems.vue';
import pharmacy_inventory_items from './components/AllPharmacyItems';
import create_pharmacy_item from './components/CreatePharmacyItem';
import edit_inventory_item from './components/EditInventoryItem';
import edit_pharmacy_item from './components/EditPharmacyItem';
import pharmacy_items_issued from './components/AllPharmacyItemsIssued';
import items_request from './components/ItemsRequest';
import inventory_report from './components/InventoryReport';

new Vue({
    el: '#inventory',
    data: {

    },
    methods:{


    },
    components:{
        create_inventory_item,
        inventory_items,
        pharmacy_inventory_items,
        create_pharmacy_item,
        edit_inventory_item,
        edit_pharmacy_item,
        pharmacy_items_issued,
        items_request,
        low_inventory_items,
        inventory_report
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});