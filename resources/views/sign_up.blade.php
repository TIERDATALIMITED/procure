@extends('layouts.onboarding')

@section('content')



    <div class="row" id="main-wrapper">
        <div class="onboarding__col-left col-6">
            <header>
                <div >
                    <a href="https://procure.ke"> <img style="width: 170px;height:50px;" src="/images/procure_logo.png" /> </a>
                </div>

            </header>
            <section class="mt-2" id="onboarding-info-graphic">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 text-center">
                            <img  src="/images/procure_illustration.svg" />
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-3" style="margin-top: -30px;">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h4>Delivering  critical procurement functionality on a cloud-based platform streamlining and automating the entire procure2pay lifecycle</h4>

                            <br/>

                            <h6>
                                1000+ users worldwide, from SME to Enterprise
                            </h6>
                        </div>
                    </div>
                </div>
            </section>


            <section class="mt-8" id="portfolio-companies">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 text-center">
                            <div>
                                <img src="https://procure.ke/wp-content/themes/procure/img/partners/be-energy-logo.png" style="width: 120px;height: 40px;" />
                                <img src="https://procure.ke/wp-content/themes/procure/img/maiyan_logo.png" style="width: 120px;height: 40px;" />
                                <img src="https://procure.ke/wp-content/themes/procure/img/partners/centum_logo.png" style="width: 120px;height: 90px;" />
                                <img src="https://procure.ke/wp-content/themes/procure/img/partners/tworivers_mall.png" style="width: 100px;height: 100px;" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>


        </div>
        <div class="col-6">
            <div id="login">
                <Signup></Signup>
            </div>
        </div>

    </div>

@endsection
