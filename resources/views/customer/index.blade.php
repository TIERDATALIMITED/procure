
@extends('customer.layouts.master')

@section('content')
    <section class="welcome-area sec-padding p-relative o-hidden bg-fff" data-scroll-index="1" >
        <div class="container">
            <div class="row welcome-text slider-padding flex-center">
                <div class="col-md-6 mb-50px z-index-1">
                    <h1 class="mb-20px">A Fully Automated Cloud-based Procurement Platform</h1>
                    <p>Procure.ke brings all the critical procurement functionality on a single platform to streamline and automate the end-to-end procurement process – from spend analysis and strategic sourcing, to supplier management, all the way to budget tracking.</p>
                    <a class="main-btn btn-3 mt-40px mr-10px before-gray" href="#"> BOOK A DEMO</a>
                </div>
                <div class="col-md-6 text-center">
                    <img id="dashboard" alt="img" src="/web/images/slider_img.jpg">
                </div>
            </div>
        </div>
        <div class="pattern p-absolute">
        </div>
    </section>


    <section class="homepage-summary-section" style="background-color: #FAFAFC;"  data-scroll-index="3">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <a class="homepage-summaries">
                        <div class="inner-summary">
                            <img src="/web/images/sell.svg" alt="Navbar icon for create" class="sc-9v9x6-1 yzhs5s-6 MihOk" width="58" height="58">

                            <div class="inner-summary-text">
                                <h3>Simplify The Way You Buy</h3>
                            </div>

                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a class="homepage-summaries">
                        <div class="inner-summary">
                            <img src="/web/images/decision.svg" alt="Navbar icon for create" class="sc-9v9x6-1 yzhs5s-6 MihOk" width="58" height="58">

                            <div class="inner-summary-text">
                                <h3>Make Smarter Financial Decisions</h3>
                            </div>
                        </div>
                    </a>

                </div>
                <div class="col-md-4">
                    <a class="homepage-summaries">

                        <div class="inner-summary">
                            <img src="/web/images/trend.svg" alt="Navbar icon for create" class="sc-9v9x6-1 yzhs5s-6 MihOk" width="58" height="58">

                            <div class="inner-summary-text">
                                <h3>Uncover  Spending Trends</h3>
                            </div>
                        </div>

                    </a>

                </div>
            </div>

        </div>

    </section>

    <section class="price-area sec-padding  text-center" data-scroll-index="6">
        <div class="container">
            <h1 class="title-h">How it works</h1>
            <p class="title-p">Procure makes it a short, simple and water tight process for your procurement / inventory needs. </p>

            <div class="working-process">
            <ul class="clearfix">
                <li class="arrow wow fadeInDown" data-wow-delay="300ms">
                    <div class="single-item">
                        <div class="icon-holder">
                            <span class="icon-molding-machine"></span>
                            <div class="count-box">
                                <h4>1</h4>
                            </div>
                        </div>
                        <div class="text-holder">
                            <h3>PO Request</h3>

                            <p>Raise a purchase order request.</p>
                        </div>
                    </div>
                </li>
                <li class="arrow top martop50 wow fadeInUp" data-wow-delay="600ms">
                    <div class="single-item">
                        <div class="icon-holder">
                            <span class="icon-conveyor"></span>
                            <div class="count-box">
                                <h4>2</h4>
                            </div>
                        </div>
                        <div class="text-holder">
                            <h3>Purchase Order Approval </h3>
                            <p>PO is approved by approvers on the approval matrix .</p>
                        </div>
                    </div>
                </li>
                <li class="arrow wow fadeInDown" data-wow-delay="900ms">
                    <div class="single-item">
                        <div class="icon-holder">
                            <span class="icon-conveyor-1"></span>
                            <div class="count-box">
                                <h4>3</h4>
                            </div>
                        </div>
                        <div class="text-holder">
                            <h3>Receive Goods </h3>
                            <p>Receive goods from suppliers and add them to your inventory.  </p>
                        </div>
                    </div>
                </li>
                <li class="martop50 wow fadeInUp" data-wow-delay="1200ms">
                    <div class="single-item">
                        <div class="icon-holder">
                            <span class="icon-miscellaneous"></span>
                            <div class="count-box">
                                <h4>4</h4>
                            </div>
                        </div>
                        <div class="text-holder">
                            <h3>Make payments</h3>
                            <p>Match Invoices & make payments against POs on received goods/services.</p>
                        </div>
                    </div>
                </li>

            </ul>
        </div>
        </div>
    </section>


    <section  class="about-area sec-padding bg-gray" data-scroll-index="3">
        <div class="container">
            <div class="row mb-25px">
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInLeft" data-wow-delay="0.45s">
                        <img src="/web/images/yy.png" alt="img">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInRight" data-wow-delay="0.7s">

                        <h3 class="mb-15px">Make smarter financial decisions.</h3>
                        <p class="mb-15px">Get real-time insight into how much you’re spending, with what suppliers and whether or not you’re on target. Procure.ke Analytics gives you the insight and transparency you need to confidently make investment, budgeting and spend decisions..</p>
                       {{-- <p class="mb-15px">Gain complete control of company purchases, and rest assured the right people are approving the right purchases. Moving to Procure.ke can cut approval times by weeks</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Design approvals flows that suit your organization</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Set approvals by dollar thresholds, users, departments, and location</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Notifications on desktop and mobile move things faster</p>
                        <p><i class="fa fa-check color-blue mr-5px"></i>See real-time budget impacts, and approve with confidence</p>
                        <a class="main-btn btn-3 mt-25px" href="#0">Read More</a>--}}
                    </div>
                </div>
            </div>
            <div class="row mb-25px">
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInLeft" data-wow-delay="0.7s">

                        <h3 class="mb-15px">Control business spend without slowing your team</h3>
                        <p class="mb-15px">Give your teams the right tool to streamline approvals, track purchases, and gain valuable purchasing insights with Procure.ke. Procure.ke is both time-saving and efficient. As the electronic handling of tasks supports and simplifies the purchasing process, transaction speed is increased.</p>
                        {{--<p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Core purchase to pay processes: Request, approve, purchase, receive, invoice matching</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Confidently pay for the right thing with 3-way matching</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Purchase Order generation and searchable records.</p>
                        <a class="main-btn btn-3 mt-30px" href="#0">Read More</a>--}}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInRight" data-wow-delay="0.45s">
                        <img src="images/tt.png" alt="img">
                    </div>
                </div>
            </div>
            <div class="row mb-25px">
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInLeft" data-wow-delay="0.45s">
                        <img src="images/te.png" alt="img">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInRight" data-wow-delay="0.7s">
                        <h3 class="mb-15px">See what’s really going on inside your company’s spending</h3>
                        <p class="mb-15px">View real-time budget tracking, exactly when and where you need it. Make informed decisions to approve spending. Seamlessly track, control and confirm what you are buying. Procure.ke helps avoid overpayments and reduces duplicates.</p>
                        {{--<p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Easily set up budget by location, department, projects and more</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>See how items will affect a specific budget, before approving</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Real-time graphics show actual vs. committed spending.</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Never accidentally spend beyond your budgets again.</p>
                        <a class="main-btn btn-3 mt-25px" href="#0">Read More</a>--}}
                    </div>
                </div>
            </div>
            <div class="row mb-25px">
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInLeft" data-wow-delay="0.7s">

                        <h3 class="mb-15px">Realize more savings. </h3>
                        <p class="mb-15px">Typical results range from 25 to 40 percent increase in savings after adopting Procure.ke. Our reports h=give you spend analytics to help you get comprehensive spend visibility and identify additional savings opportunities.</p>
                        {{--<p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Core purchase to pay processes: Request, approve, purchase, receive, invoice matching</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Confidently pay for the right thing with 3-way matching</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Purchase Order generation and searchable records.</p>
                        <a class="main-btn btn-3 mt-30px" href="#0">Read More</a>--}}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInRight" data-wow-delay="0.45s">
                        <img src="images/tt.png" alt="img">
                    </div>
                </div>
            </div>
            <div class="row mb-25px">
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInLeft" data-wow-delay="0.45s">
                        <img src="images/te.png" alt="img">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInRight" data-wow-delay="0.7s">
                        <h3 class="mb-15px">Simplify expense reporting</h3>
                        <p class="mb-15px">Make life easier on you and your employees with Procure.ke. Eliminate reimbursement surprises, centrally track receipts and expense reports, and equip your employees to submit reports anytime, anywhere and on any device.</p>
                        {{--<p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Easily set up budget by location, department, projects and more</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>See how items will affect a specific budget, before approving</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Real-time graphics show actual vs. committed spending.</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Never accidentally spend beyond your budgets again.</p>
                        <a class="main-btn btn-3 mt-25px" href="#0">Read More</a>--}}
                    </div>
                </div>
            </div>
            <div class="row mb-25px">
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInLeft" data-wow-delay="0.7s">

                        <h3 class="mb-15px">Standardize how you buy</h3>
                        <p class="mb-15px">When you have various departments making procurement decisions, there can be differences in what and how they purchase. If your company is decentralized with multiple locations, coordinating paperwork and ordering can get complicated. Procure.ke helps manage satellite locations and ensure everyone has what need when they need it.</p>
                        {{--<p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Core purchase to pay processes: Request, approve, purchase, receive, invoice matching</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Confidently pay for the right thing with 3-way matching</p>
                        <p class="mb-10px"><i class="fa fa-check color-blue mr-5px"></i>Purchase Order generation and searchable records.</p>
                        <a class="main-btn btn-3 mt-30px" href="#0">Read More</a>--}}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mt-25px mb-25px wow fadeInRight" data-wow-delay="0.45s">
                        <img src="images/tt.png" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="services-area sec-padding text-center" data-scroll-index="4" style="background-color: #FAFAFC;">
        <div class="container">
            <h1 class="title-h">Features</h1>
            <div class="row">
                <div class="col-md-4">
                    <div class="services-text mt-25px mb-25px bg-fff bg-blue-hvr transition-3 radius-10px wow fadeInUp" data-wow-delay="0.3s">
                        <i class="im im-certificate-o color-blue fs-50 mb-25px"></i>
                        <h4 class="mb-10px">Customizable Approvals</h4>
                        <p>Easily set up customizable approval flows. There’s a better way to manage approvals than email or spreadsheet .</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services-text mt-25px mb-25px bg-fff bg-blue-hvr transition-3 radius-10px wow fadeInUp" data-wow-delay="0.5s">
                        <i class="im im-check-square-i color-blue fs-50 mb-25px"></i>
                        <h4 class="mb-10px">Purchasing Workflows</h4>
                        <p>Procure.ke streamlines requesting items, purchasing and receiving, then matching invoices to purchase orders for payment .</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services-text mt-25px mb-25px bg-fff bg-blue-hvr transition-3 radius-10px wow fadeInUp" data-wow-delay="0.7s">
                        <i class="im im-calculator color-blue fs-50 mb-25px"></i>
                        <h4 class="mb-10px">Budget Management</h4>
                        <p>See what portion of your budget has already been spent, and what is left, before approving your team’s request .</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="services-text mt-25px mb-25px bg-fff bg-blue-hvr transition-3 radius-10px wow fadeInUp" data-wow-delay="0.3s">
                        <i class="im im-bank color-blue fs-50 mb-25px"></i>
                        <h4 class="mb-10px">Expenses Management</h4>
                        <p>Track and control the messier spending that happens on credit cards, company or personal .</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services-text mt-25px mb-25px bg-fff bg-blue-hvr transition-3 radius-10px wow fadeInUp" data-wow-delay="0.5s">
                        <i class="im im-sun color-blue fs-50 mb-25px"></i>
                        <h4 class="mb-10px">Vendor Management</h4>
                        <p>Monitor thousands of suppliers across your supply chain; use supplier scorecards, surveys, alerts, status and summary report .</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services-text mt-25px mb-25px bg-fff bg-blue-hvr transition-3 radius-10px wow fadeInUp" data-wow-delay="0.7s">
                        <i class="im im-dashboard color-blue fs-50 mb-25px"></i>
                        <h4 class="mb-10px">Spend Analytics & Reporting</h4>
                        <p>See exactly how money flows out of your company. Get comprehensive spend visibility with in-depth insights for effective spend management.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="price-area sec-padding bg-gray text-center" data-scroll-index="6">
        <div class="container">
            <h1 class="title-h">Pricing</h1>
            <p class="title-p">Whether you’re running a start-up or a large enterprise, we are 3x cheaper that the market price. Choose what you pay for: </p>

            <div class="tabs-content">
                <div id="tab1-content">
                    <div class="row">
                        <div class="col-md-2">
                        </div>
                        <div class="col-md-4">
                            <div class="price-table bg-fff mt-25px mb-25px">
                                <h1 class="fw-500 mt-20px mb-20px"><span class="fw-200 bg-gray radius-50px pl-15px pr-15px"><span class="fs-25">$</span> 30  </span>  <span class="fs-20"> / user  / month</span></h1>
                                <p><i class="fa fa-check color-blue"></i>  At least 7 Users</p>
                                <p><i class="fa fa-check color-blue"></i>  Unlimited Vendors</p>
                                <p><i class="fa fa-check color-blue"></i>  Unlimited  Entities</p>
                                <p><i class="fa fa-check color-blue"></i>  Unlimited Budget Additions</p>
                                <p><i class="fa fa-check color-blue"></i>  Reports & Analytics</p>
                                <p><i class="fa fa-check color-blue"></i> Free technical support</p>
                                <p><i class="fa fa-check color-blue"></i> Free Data migration</p>
                                <p><i class="fa fa-check color-blue"></i> Unlimited Document Storage</p>
                                <p><i class="fa fa-check color-blue"></i> Office 365 Single Sign On </p>
                                <p><i class="fa fa-check color-blue"></i> Mobile App </p>
                                <a class="main-btn btn-3 mt-20px" href="#0">Get started</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="price-table bg-fff mt-25px mb-25px">
                                <h1 class="fw-500 bg-fff  mt-20px mb-20px"><span class="fw-200 bg-gray radius-50px pl-15px pr-15px"> <span class="fs-25">$</span> 270  </span>  <span class="fs-20"> / user /  year</span></h1>
                                <p><i class="fa fa-check color-blue"></i>  Unlimited Vendors</p>
                                <p><i class="fa fa-check color-blue"></i>  Unlimited  Entities</p>
                                <p><i class="fa fa-check color-blue"></i>  Unlimited Budget Additions</p>
                                <p><i class="fa fa-check color-blue"></i>  Reports & Analytics</p>
                                <p><i class="fa fa-check color-blue"></i> Free technical support</p>
                                <p><i class="fa fa-check color-blue"></i> Free Data migration</p>
                                <p><i class="fa fa-check color-blue"></i> Unlimited Document Storage</p>
                                <p><i class="fa fa-check color-blue"></i> Office 365 Single Sign On </p>
                                <p><i class="fa fa-check color-blue"></i> Mobile App </p>
                                <a class="main-btn btn-3 mt-20px" href="#0">Get Started</a>
                            </div>

                        </div>
                        <div class="col-md-2">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="brands-area sec-padding text-center">
        <div class="container">
            <h1 class="title-h">Trusted By </h1>
            <div class="row">
                <div class="col-md-2 col-sm-4">
                    <div class="mt-25px mb-25px">
                        <img alt="img" src="/web/images/centum_logo.png">
                    </div>
                </div>
                <div class="col-md-2 col-sm-4">
                    <div class="mt-25px mb-25px">
                        <img  alt="img" src="/web/images/tworivers_mall.png">
                    </div>
                </div>
                <div class="col-md-2 col-sm-4">
                    <div class="mt-25px mb-25px">
                        <img  alt="img" src="/web/images/nabo_capital.png">
                    </div>
                </div>
                <div class="col-md-2 col-sm-4">
                    <div class="mt-25px mb-25px">
                        <img  alt="img" src="/web/images/vdl.png">
                    </div>
                </div>
                <div class="col-md-2 col-sm-4">
                    <div class="mt-25px mb-25px">
                        <img  alt="img" src="/web/images/centum_re.png">
                    </div>
                </div>
            </div>
        </div>
    </section>



@endsection