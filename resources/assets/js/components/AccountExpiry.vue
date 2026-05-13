<template>
        <div >
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-danger" v-if="days < 10">
                        Your account expires in {{ days }} day(s).
                    </div>
                </div>
            </div>

        </div>
</template>

<script>

    export default {
        name: 'account-expire',
        data: () => ({
            days:0,
            isLoading: false,
            fullPage: true,
        }),

        mounted(){
            this.getAccountExpiryDetails();
        },
        methods:{
            getAccountExpiryDetails(){
                let self = this;

                axios.get('/getAccountExpiryDetails')
                    .then(function (response){

                        self.days = response.data.days
                    })
                    .catch(function (error) {

                    });
            }
        }
    }
</script>