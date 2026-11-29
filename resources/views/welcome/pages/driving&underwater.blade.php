@extends(welcomeTheme().'layouts.app') @section('title')
<title>{{$page->seo_title?:websiteTitle($page->name)}}</title>
@endsection @section('SEO')
<meta name="title" property="og:title" content="{{$page->seo_title?:websiteTitle($page->name)}}" />
        <meta name="description" property="og:description" content="{!!$page->seo_description?:general()->meta_description!!}" />
        <meta name="keywords" content="{{$page->seo_keyword?:general()->meta_keyword}}" />
        <meta name="image" property="og:image" content="{{asset($page->image())}}" />
        <meta name="url" property="og:url" content="{{route('pageView',$page->slug?:'no-title')}}" />
        <link rel="canonical" href="{{route('pageView',$page->slug?:'no-title')}}">
@endsection
 @push('css')
 <style>

.breaOverly {
    background: #104b7c !important;
    padding: 0;
}




/* --- 1. Header Section --- */
.diving-header {
    text-align: center;
    margin-bottom: 50px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.diving-title {
    font-weight: 700;
    font-size: 36px;
    color: #0b2d56;
    margin-bottom: 18px;
    position: relative;
    display: inline-block;
}

.diving-title::after {
    content: '';
    position: absolute;
    width: 60px;
    height: 4px;
    background: #0F8C8C;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 2px;
}

.diving-lead {
    font-size: 16px;
    color: #5a6a7a;
    line-height: 1.8;
    margin-top: 25px;
}

/* --- 2. Service Cards (2x2 Grid) --- */
.diving-services-wrapper {
    margin-top: 40px;
}

.diving-service-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    display: flex;
    align-items: center;
    gap: 25px;
    box-shadow: 0 10px 30px rgba(11, 45, 86, 0.05);
    border: 1px solid rgba(15, 140, 140, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    height: 100%;
}

.diving-service-card::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0;
    height: 4px;
    background: #0F8C8C; /* Teal indicator */
    transition: width 0.4s ease;
}

.diving-service-card:hover::after {
    width: 100%;
}

.diving-service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(11, 45, 86, 0.12);
}

.diving-icon-box {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #e0f2f1, #b2dfdb);
    color: #00796b;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    flex-shrink: 0;
    transition: all 0.4s ease;
}

.diving-service-card:hover .diving-icon-box {
    background: linear-gradient(135deg, #00796b, #004d40);
    color: #ffffff;
    transform: rotate(5deg) scale(1.05);
}

.diving-text-content h5 {
    font-size: 20px;
    font-weight: 700;
    color: #0b2d56;
    margin-bottom: 8px;
}

.diving-text-content p {
    font-size: 15px;
    color: #5a6a7a;
    margin: 0;
    line-height: 1.5;
}

/* --- 3. Conclusion Banner --- */
.diving-conclusion-banner {
    background: linear-gradient(90deg, #0b2d56, #0F8C8C);
    border-radius: 16px;
    padding: 35px 40px;
    display: flex;
    align-items: center;
    gap: 30px;
    color: #ffffff;
    box-shadow: 0 12px 30px rgba(11, 45, 86, 0.2);
}

.conclusion-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
    color: #ffffff;
}

.conclusion-text {
    font-size: 18px;
    line-height: 1.6;
    font-weight: 500;
    margin: 0;
}

/* --- Clickable service cards --- */
a.diving-service-link { display: block; height: 100%; text-decoration: none; color: inherit; }
.diving-text-content { flex: 1; }
.diving-card-more {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 12px;
    font-size: 13px;
    font-weight: 600;
    color: #0F8C8C;
    letter-spacing: .3px;
}
.diving-card-more i { font-size: 11px; transition: transform .3s ease; }
.diving-service-card:hover .diving-card-more i { transform: translateX(4px); }
.diving-services-hint {
    text-align: center;
    font-size: 14px;
    color: #5a6a7a;
    margin-bottom: 10px;
}
.diving-services-hint i { color: #c0392b; margin-right: 6px; }

/* --- Advisor & Company Profile --- */
.diving-advisor {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(15, 140, 140, 0.12);
    box-shadow: 0 10px 30px rgba(11, 45, 86, 0.06);
    padding: 40px;
    margin-bottom: 60px;
}
.diving-advisor-img {
    width: 260px;
    height: 260px;
    max-width: 100%;
    margin: 0 auto;
    border-radius: 50%;
    border: 6px solid #0b2d56;
    box-shadow: 0 0 0 8px rgba(15, 140, 140, 0.15);
    overflow: hidden;
    background: #f4f6f9;
}
.diving-advisor-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.diving-advisor-label {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #0F8C8C;
    margin-bottom: 6px;
}
.diving-advisor-name { font-size: 28px; font-weight: 700; color: #0b2d56; margin-bottom: 4px; }
.diving-advisor-role { font-size: 15px; font-weight: 600; color: #104b7c; margin-bottom: 2px; }
.diving-advisor-sub { font-size: 14px; color: #5a6a7a; margin-bottom: 18px; }
.diving-advisor-text {
    font-size: 15px;
    line-height: 1.8;
    color: #4a5a6a;
    border-left: 4px solid #0b2d56;
    background: #f4f6f9;
    padding: 16px 20px;
    border-radius: 0 10px 10px 0;
    margin-bottom: 24px;
    text-align: justify;
}
.diving-profile-box {
    display: flex;
    align-items: center;
    gap: 18px;
    background: linear-gradient(90deg, #0b2d56, #104b7c);
    border-radius: 14px;
    padding: 18px 22px;
    color: #fff;
}
.diving-profile-icon {
    width: 54px;
    height: 54px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    color: #ff6b6b;
    flex-shrink: 0;
}
.diving-profile-info { flex: 1; }
.diving-profile-info h6 { font-size: 16px; font-weight: 700; margin: 0 0 4px; color: #fff; }
.diving-profile-info span { font-size: 12.5px; color: rgba(255, 255, 255, 0.7); }
.diving-profile-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: #0b2d56 !important;
    font-weight: 700;
    font-size: 14px;
    padding: 11px 20px;
    border-radius: 8px;
    text-decoration: none;
    white-space: nowrap;
    transition: all .3s ease;
}
.diving-profile-btn:hover { background: #0F8C8C; color: #fff !important; }

/* --- 4. Responsive Adjustments --- */
@media (max-width: 991px) {
    .diving-conclusion-banner { flex-direction: column; text-align: center; padding: 30px 20px; }
    .diving-advisor { padding: 30px 20px; }
    .diving-advisor-col { text-align: center; }
    .diving-advisor-text { text-align: left; }
}

@media (max-width: 768px) {
    .diving-title { font-size: 28px; }
    .diving-service-card { flex-direction: column; text-align: center; padding: 25px 20px; gap: 15px; }
    .diving-advisor-img { width: 200px; height: 200px; }
    .diving-advisor-name { font-size: 24px; }
    .diving-profile-box { flex-direction: column; text-align: center; }
}

/* --- Fade In Animation --- */
.ms-fade-in {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 0.7s ease, transform 0.7s ease;
}

.ms-fade-in.visible {
    opacity: 1;
    transform: translateY(0);
}




 </style>
@endpush 

@section('contents')


<div class="breadcrumb-area" @if($page->
    bannerFile) style="background-image:url({{asset($page->banner())}});background-repeat: no-repeat; background-size: cover;" @endif>
    <div class="breaOverly">
    <div class="container">
        <div class="title">
            <h1>{{$page->name}}</h1>
            <ul>
                <li><a href="{{route('index')}}">Home</a></li>
                <li>{{$page->name}}</li>
            </ul>
        </div>
    </div>
    </div>
</div>




        <div class="container py-5">

            <div class="diving-header ms-fade-in">
                <h2 class="diving-title">Diving & Underwater Services</h2>
                <p class="diving-lead">
                    Delivered by experienced naval divers, our underwater services support inspection, maintenance, and recovery operations.
                </p>
            </div>

            @php
                $divingProfilePdf = asset(assetLink().'/files/nishi-salvage-diving-profile.pdf');
                $divingServices = [
                    ['icon' => 'fa-search-location', 'title' => 'Underwater Inspection & Survey', 'text' => 'Class-approved in-water surveys of hull, propeller, rudder and sea chest using CCTV, ROV and sonar.'],
                    ['icon' => 'fa-life-ring', 'title' => 'Salvage & Wreck Removal', 'text' => 'Rapid-response salvage, refloating, towing and wreck removal backed by 3600 & 3200 BHP tugboats.'],
                    ['icon' => 'fa-ship', 'title' => 'Ship Repair & Hull Services', 'text' => 'Blanking, plugging, cofferdam installation, hull cleaning, propeller polishing and entanglement clearing.'],
                    ['icon' => 'fa-fire', 'title' => 'Underwater Welding & Cutting', 'text' => 'Marine construction and repair including underwater welding, cutting and SPSP removal up to 30 m depth.'],
                    ['icon' => 'fa-water', 'title' => 'River Training Works', 'text' => 'Erosion control, flood management and infrastructure protection including flexmat mattress installation.'],
                    ['icon' => 'fa-hard-hat', 'title' => 'Subsea Engineering & Consultancy', 'text' => 'Subsea engineering, project management, risk assessment and compliance-related diving support.'],
                ];
            @endphp

            <!-- Strategic Advisor & Company Profile -->
            <div class="diving-advisor ms-fade-in">
                <div class="row align-items-center g-4">
                    <div class="col-lg-4 diving-advisor-col">
                        <div class="diving-advisor-img">
                            <img src="{{asset(assetLink().'/images/marin/capt-zamshed-ali-v3.webp')}}" alt="Capt. Zamshed Ali (Retd.)">
                        </div>
                    </div>
                    <div class="col-lg-8 diving-advisor-col">
                        <div class="diving-advisor-label">Strategic Advisor</div>
                        <h3 class="diving-advisor-name">Capt. Zamshed Ali (Retd.)</h3>
                        <div class="diving-advisor-role">Strategic Advisor – Marine, Naval &amp; Offshore Operations</div>
                        <div class="diving-advisor-sub">Nishi Salvage &amp; Diving &nbsp;|&nbsp; Former Captain, Bangladesh Navy</div>
                        <p class="diving-advisor-text">
                            Capt. Zamshed Ali brings decades of naval leadership and operational experience in maritime safety, ship operations, marine engineering support, and defense-standard compliance. He advises Nishi Salvage &amp; Diving on strategic development, complex offshore and subsea projects, class and regulatory alignment, and international client engagement.
                        </p>
                        <div class="diving-profile-box">
                            <div class="diving-profile-icon"><i class="fas fa-file-pdf"></i></div>
                            <div class="diving-profile-info">
                                <h6>Nishi Salvage &amp; Diving – Company Profile</h6>
                                <span>Approved by BV, DNV, LR, IRS, KR, ABS, RINA, NKK &amp; ISO certified</span>
                            </div>
                            <a href="{{$divingProfilePdf}}" target="_blank" rel="noopener" class="diving-profile-btn">
                                <i class="fas fa-external-link-alt"></i> View Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services Interlocking Grid -->
            <div class="diving-services-wrapper mt-5">
                <p class="diving-services-hint ms-fade-in"><i class="fas fa-file-pdf"></i>Click any service to view details in the company profile</p>
                <div class="row g-4">
                    @foreach($divingServices as $service)
                    <div class="col-lg-6 ms-fade-in">
                        <a href="{{$divingProfilePdf}}" target="_blank" rel="noopener" class="diving-service-link">
                            <div class="diving-service-card">
                                <div class="diving-icon-box"><i class="fas {{$service['icon']}}"></i></div>
                                <div class="diving-text-content">
                                    <h5>{{$service['title']}}</h5>
                                    <p>{{$service['text']}}</p>
                                    <span class="diving-card-more">View in Profile <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Operational Conclusion Banner -->
            <div class="diving-conclusion-banner ms-fade-in mt-5">
                <div class="conclusion-icon"><i class="fas fa-anchor"></i></div>
                <div class="conclusion-text">
                    This capability supports ports, vessels, and marine infrastructure under operational conditions.
                </div>
            </div>
        </div>








@endsection 

@push('js') 
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    setTimeout(() => e.target.classList.add('visible'), i * 80);
                }
            });
        }, { threshold: 0.12 });
        
        document.querySelectorAll('.ms-fade-in').forEach(el => observer.observe(el));
    });
</script>
@endpush


