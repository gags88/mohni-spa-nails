<header id="mh-header" class="mh-header mh-haslayout">
    <div class="mh-topbar">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="mh-info-area">
                        <ul class="list-unstyled mh-info">
                            <li><a href="mailto:mohnispa.info@gmail.com"><i class="fa fa-envelope"></i>mohnispa.info@gmail.com</a>
                            </li>
                            <li><a href="tel:+12042194071"><i class="fa fa-phone"></i>+1 204 219 4071</a></li>
                            <li><a href="https://www.google.com/maps/place/250+Marion+St+Unit+102,+Winnipeg,+MB+R2H+0T7/@49.8815522,-97.1190446,705m/data=!3m2!1e3!4b1!4m6!3m5!1s0x52ea76cadfeaa893:0xb42faa4bcbf4d46!8m2!3d49.8815522!4d-97.1164697!16s%2Fg%2F11rc9mn49q?entry=ttu&g_ep=EgoyMDI2MDUwNi4wIKXMDSoASAFQAw%3D%3D" target="_blank"><i class="fa fa-map"></i>250 Marion St #102, Winnipeg,
                                    MB R2H 0T7</a></li>
                        </ul>
                    </div>
                    <div class="mh-socialicons-area hidden-xs">
                        <span class="mh-timeandday">Business hours: 10:00AM-07:00PM Tue-Sat</span>
                        <ul class="mh-socialicons mh-withoutbackground list-unstyled hide">
                            <li><a href="https://www.facebook.com/pages/category/Spa/Mohni-Spa-Nails-2082874411980198/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="javascript:void(0);"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="javascript:void(0);"><i class="fab fa-google-plus-g"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mh-navigationarea">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <strong class="mh-logo"><a href="/">
                            <h1>{{app_name()}}</h1>
                        </a></strong>
                    <nav id="mh-nav" class="mh-nav">
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mh-navigation" aria-expanded="false">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>
                        <div id="mh-navigation" class="collapse navbar-collapse mh-navigation">
                            <ul>
                                <li>
                                    <a href="/">Home</a>
                                </li>
                                <li>
                                    <a href="/about">About Us</a>
                                </li>
                                <li class="menu-item-has-children">
                                    <a href="javascript:void(0);">Services</a>
                                    <ul class="list-unstyled sub-menu">
                                        <li><a href="/services/laser-hair-removal">Laser Hair Removal</a></li>
                                        <li><a href="/services/micro-needling">Microneedling</a></li>
                                        <li><a href="/services/dermaplaning">Dermaplaning</a></li>
                                        <li><a href="/services/microdermabrasion">Microdermabrasion</a></li>
                                        <li><a href="/services/facials">Facials</a></li>
                                        <li><a href="/services/body-treatments">Body Treatments</a></li>
                                        <li><a href="/services/massage">Massage</a></li>
                                        <li><a href="/services/japanese-head-spa">Japanese Head Spa</a></li>
                                        <li><a href="/services/makeup">Makeup</a></li>
                                        <li><a href="/services/threading">Threading</a></li>
                                        <li><a href="/services/tinting">Tinting</a></li>
                                        <li><a href="/services/waxing">Waxing</a></li>
                                        <li><a href="/services/manicure-pedicure">Manicure/Pedicure</a></li>
                                        <li><a href="/services/nail-recovery">Nail Recovery</a></li>
                                    </ul>
                                </li>
                                <li class="mohni-nav-book"><a href="{{ config('services.booking.url') }}">Book now</a></li>
                                <li><a href="/contact">Contact</a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
@php
$winnipegDate = now('America/Winnipeg')->toDateString();
$showGiftCardOffer = request()->routeIs('home.show')
&& $winnipegDate >= '2026-12-02'
&& $winnipegDate <= '2026-12-20' ;
    @endphp
    <div class="mh-sliderbar{{ $showGiftCardOffer ? ' mohni-gift-offer' : '' }}">
    <div class="container">
        <div class="note_slider1">
            <div>
                @if ($showGiftCardOffer)
                <div class="mohni-gift-offer__content">
                    <span class="mohni-gift-offer__title">A little extra for the holidays</span>
                    <span>Buy a $100 gift certificate and get a <strong>free $20 coupon</strong>.</span>
                </div>
                @else
                Gift certificates available.
                @endif
            </div>
        </div>
    </div>
    </div>
