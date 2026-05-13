<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>




        <FullCalendar defaultView="dayGridMonth" :plugins="calendarPlugins"  :events="calendar_events" />

    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import Toastr from 'vue-toastr';
    import FullCalendar from '@fullcalendar/vue'
    import dayGridPlugin from '@fullcalendar/daygrid'
    import 'vue-loading-overlay/dist/vue-loading.css';


    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    export default {
        name: 'files',
        data: () => ({
            calendar_events:[
            ],
            calendarPlugins: [ dayGridPlugin ],
            isLoading: false,
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getMyEvents();
        },
        methods:{
            getMyEvents(){
                var self = this;

                axios.get('/getCalendarSchedules')
                    .then(
                        function(response){

                            self.calendar_events = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
        },
        components:{
            FullCalendar,
            Loading
        }
    }
</script>
<style lang='scss'>

    @import '~@fullcalendar/core/main.css';
    @import '~@fullcalendar/daygrid/main.css';

</style>

<style type="text/css">
    .fc-title{
        color: #fff;
    }
</style>
