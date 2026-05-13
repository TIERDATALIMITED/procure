import po_report from './components/PurchaseOrdersReports';
import department_requests from './components/DepartmentRequestReports';
import payments from './components/PaymentsReports';

new Vue({
    el: '#purchase_orders',
    data: {

    },
    methods:{


    },

    components:{
        po_report,
        department_requests,
        payments
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});