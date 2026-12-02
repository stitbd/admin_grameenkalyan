@php
    // Active menu helpers (only for highlighting)
    $isDashboard = request()->is('admin/dashboard*');

    // Authentications
    $isUsers = request()->is('admin/user*');
    $isRoles = request()->is('admin/role*');
    $isResources = request()->is('resource*');
    $authOpen = $isUsers || $isRoles || $isResources;

    // Healthcare Package
    $isDCC = request()->is('admin/doctor-consultation-charge*');
    $isCardRegisterCharge = request()->is('admin/card-registration-charge*');
    $isTestName = request()->is('admin/test-name*');
    $isPackageCategory = request()->is('admin/package-category*');
    $isPackage = request()->is('admin/package', 'admin/package/*');
    $isPackageOrder = request()->is('admin/order*');
    $healthOpen = $isDCC || $isCardRegisterCharge || $isTestName || $isPackageCategory || $isPackage || $isPackageOrder;

    // Visitors
    $isVisitors = request()->is('admin/visitors*');
    $visitorOpen = $isVisitors;

    // Gallery
    $isPhotoAlbum = request()->is('admin/photo-album*');
    $isPhotoSubAlbum = request()->is('admin/photo-sub-album*');
    $isPhotoGallery = request()->is('admin/photo-gallery*');
    $isVideoGallery = request()->is('admin/video-gallery*');
    $galleryOpen = $isPhotoAlbum || $isPhotoSubAlbum || $isPhotoGallery || $isVideoGallery;

    // Single menus
    $isCustomer = request()->is('admin/customer*');
    $ishpc = request()->is('admin/health-package-content*');
    $ishec = request()->is('admin/healthcare-contents*');
    $isCorporateContent = request()->is('admin/corporate-contents*');
    $isHealthForceContents = request()->is('admin/health-force-contents*');
    $isPopupImage = request()->is('admin/popup-image*');
    $isPrinciple = request()->is('admin/principle*');
    $isWebsiteBanner = request()->is('admin/website-banner*');
    $isStoryCategory = request()->is('admin/story-category*');
    $isStory = request()->is('admin/story', 'admin/story/*');
    $isStoryComments = request()->is('admin/story-comments*');
    $isMembers = request()->is('admin/members*');
    $isPeople = request()->is('admin/people*');
    $isHealthCenter = request()->is('admin/health-center*');
    $isCultural = request()->is('admin/cultural-priorities*');
    $isDonate = request()->is('admin/donate*');
    $isNewsEvent = request()->is('admin/news-event*');
    $isLocator = request()->is('admin/locator*');
    $isSchedule = request()->is('admin/schedule*');
    $isSummarySettings = request()->is('admin/reports-summary-settings*');
    $isContact = request()->is('admin/contact*');
    $isDesignation = request()->is('admin/designation*');
    $isDepartment = request()->is('admin/department*');
    $isCareer = request()->is('admin/career*');
    $isHomeContents = request()->is('admin/home-contents*');
    $isHomeSlider = request()->is('admin/home-slider*');
    $isAboutUs = request()->is('admin/about-us*');
    $isServiceContents = request()->is('admin/service-contents*');
    $isHealthcareServices = request()->is('admin/healthcare-services*');
    $isDiseaseMedicare = request()->is('admin/disease-specific-medicare*');
    $isTimeline = request()->is('admin/timeline*');
    $isNewsletter = request()->is('admin/newsletter*');
    $isSetting = request()->is('admin/setting*');

    // Contents (Home Contents + About Us Contents + Health Package Content)
    $contentsOpen = $isHomeContents || $isAboutUs || $ishpc || $ishec || $isCorporateContent || $isHealthForceContents;

    // Bucket icon (3 jaygay use hoy)
    $bucketIcon =
        '<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><rect fill="#000000" x="4" y="4" width="7" height="7" rx="1.5"></rect><path d="M5.5,13 L9.5,13 C10.3284271,13 11,13.6715729 11,14.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,14.5 C4,13.6715729 4.67157288,13 5.5,13 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,9.5 C20,10.3284271 19.3284271,11 18.5,11 L14.5,11 C13.6715729,11 13,10.3284271 13,9.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z M14.5,13 L18.5,13 C19.3284271,13 20,13.6715729 20,14.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,14.5 C13,13.6715729 13.6715729,13 14.5,13 Z" fill="#000000" opacity="0.3"></path></g></svg>';
@endphp

{{-- ===== Dashboard ===== --}}
@can('dashboard.view')
    <li class="menu-item {{ $isDashboard ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/dashboard" class="menu-link">
            <span class="svg-icon menu-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <polygon points="0 0 24 0 24 24 0 24"></polygon>
                        <path
                            d="M12.9336061,16.072447 L19.36,10.9564761 L19.5181585,10.8312381 C20.1676248,10.3169571 20.2772143,9.3735535 19.7629333,8.72408713 C19.6917232,8.63415859 19.6104327,8.55269514 19.5206557,8.48129411 L12.9336854,3.24257445 C12.3871201,2.80788259 11.6128799,2.80788259 11.0663146,3.24257445 L4.47482784,8.48488609 C3.82645598,9.00054628 3.71887192,9.94418071 4.23453211,10.5925526 C4.30500305,10.6811601 4.38527899,10.7615046 4.47382636,10.8320511 L4.63,10.9564761 L11.0659024,16.0730648 C11.6126744,16.5077525 12.3871218,16.5074963 12.9336061,16.072447 Z"
                            fill="#000000" fill-rule="nonzero"></path>
                        <path
                            d="M11.0563554,18.6706981 L5.33593024,14.122919 C4.94553994,13.8125559 4.37746707,13.8774308 4.06710397,14.2678211 C3.75257288,14.6738539 3.82516916,15.244888 4.22214834,15.5523151 L11.0872776,20.8031356 C11.6250734,21.2144692 12.371757,21.2145375 12.909628,20.8033023 L19.7677785,15.559828 C20.1693192,15.2528257 20.2459576,14.6784381 19.9389553,14.2768974 C19.6266937,13.8743807 19.0546209,13.8021712 18.6572397,14.1104775 L12.9235044,18.6705218 C12.377022,19.1051477 11.6029199,19.1052208 11.0563554,18.6706981 Z"
                            fill="#000000" opacity="0.3"></path>
                    </g>
                </svg>
            </span>
            <span class="menu-text">Dashboard</span>
        </a>
    </li>
@endcan

{{-- ===== Authentications ===== --}}
@canany(['user.view', 'role.view', 'resource.view'])
    <li class="menu-item menu-item-submenu {{ $authOpen ? 'menu-item-open menu-item-here' : '' }}" aria-haspopup="true"
        data-menu-toggle="hover">
        <a href="#" class="menu-link menu-toggle">
            <span class="svg-icon menu-icon">{!! $bucketIcon !!}</span>
            <span class="menu-text">Authentications</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="menu-submenu" style="{{ $authOpen ? '' : 'display: none; overflow: hidden;' }}">
            <span class="menu-arrow"></span>
            <ul class="menu-subnav">
                <li class="menu-item menu-item-parent" aria-haspopup="true">
                    <span class="menu-link"><span class="menu-text">Authentication</span></span>
                </li>
                @can('user.view')
                    <li class="menu-item {{ $isUsers ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/user') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Users</span>
                        </a>
                    </li>
                @endcan
                @can('role.view')
                    <li class="menu-item {{ $isRoles ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="/admin/role" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Roles</span>
                        </a>
                    </li>
                @endcan

            </ul>
        </div>
    </li>
@endcanany

{{-- ===== Healthcare Package ===== --}}
@canany(['card-registration-charge.view', 'doctor-consultation-charge.view', 'test-name.view', 'package-category.view',
    'package.view', 'package-order.view'])
    <li class="menu-item menu-item-submenu {{ $healthOpen ? 'menu-item-open menu-item-here' : '' }}" aria-haspopup="true"
        data-menu-toggle="hover">
        <a href="#" class="menu-link menu-toggle">
            <span class="svg-icon menu-icon"><i class="fas fa-heartbeat"></i></span>
            <span class="menu-text">Healthcare Package</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="menu-submenu" style="{{ $healthOpen ? '' : 'display: none; overflow: hidden;' }}">
            <span class="menu-arrow"></span>
            <ul class="menu-subnav">
                <li class="menu-item menu-item-parent" aria-haspopup="true">
                    <span class="menu-link"><span class="menu-text">Healthcare Package</span></span>
                </li>
                @can('card-registration-charge.view')
                    <li class="menu-item {{ $isCardRegisterCharge ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('admin/card-registration-charge') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Card Registration Charge</span>
                        </a>
                    </li>
                @endcan
                @can('doctor-consultation-charge.view')
                    <li class="menu-item {{ $isDCC ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('admin/doctor-consultation-charge') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Doctor Consultation Charge</span>
                        </a>
                    </li>
                @endcan
                @can('test-name.view')
                    <li class="menu-item {{ $isTestName ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('admin/test-name') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Test Name</span>
                        </a>
                    </li>
                @endcan
                @can('package-category.view')
                    <li class="menu-item {{ $isPackageCategory ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('admin/package-category') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Package Category</span>
                        </a>
                    </li>
                @endcan
                @can('package.view')
                    <li class="menu-item {{ $isPackage ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('admin/package') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Package</span>
                        </a>
                    </li>
                @endcan
                @can('package-order.view')
                    <li class="menu-item {{ $isPackageOrder ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('admin/order') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Package Order</span>
                        </a>
                    </li>
                @endcan
            </ul>
        </div>
    </li>
@endcanany

{{-- ===== Customer ===== --}}
@can('customer.view')
    <li class="menu-item {{ $isCustomer ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/customer" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Customer</span>
        </a>
    </li>
@endcan

{{-- ===== Visitors ===== --}}
@can('visitor.view')
    <li class="menu-item menu-item-submenu {{ $visitorOpen ? 'menu-item-open menu-item-here' : '' }}"
        aria-haspopup="true" data-menu-toggle="hover">
        <a href="#" class="menu-link menu-toggle">
            <span class="svg-icon menu-icon">{!! $bucketIcon !!}</span>
            <span class="menu-text">Visitors</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="menu-submenu" style="{{ $visitorOpen ? '' : 'display: none; overflow: hidden;' }}">
            <span class="menu-arrow"></span>
            <ul class="menu-subnav">
                <li class="menu-item menu-item-parent" aria-haspopup="true">
                    <span class="menu-link"><span class="menu-text">Visitors</span></span>
                </li>
                <li class="menu-item {{ $isVisitors ? 'menu-item-active' : '' }}" aria-haspopup="true">
                    <a href="/admin/visitors" class="menu-link">
                        <i class="menu-bullet menu-bullet-dot"><span></span></i>
                        <span class="menu-text">Visitor List</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>
@endcan

{{-- ===== Contents ===== --}}
@canany(['home-content.view', 'about-us-content.view', 'health-package-content.view'])
    <li class="menu-item menu-item-submenu {{ $contentsOpen ? 'menu-item-open menu-item-here' : '' }}"
        aria-haspopup="true" data-menu-toggle="hover">
        <a href="#" class="menu-link menu-toggle">
            <span class="svg-icon menu-icon"><i class="fas fa-file-alt"></i></span>
            <span class="menu-text">Contents</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="menu-submenu" style="{{ $contentsOpen ? '' : 'display: none; overflow: hidden;' }}">
            <span class="menu-arrow"></span>
            <ul class="menu-subnav">
                <li class="menu-item menu-item-parent" aria-haspopup="true">
                    <span class="menu-link"><span class="menu-text">Contents</span></span>
                </li>
                @can('home-content.view')
                    <li class="menu-item {{ $isHomeContents ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/home-contents') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Home Contents</span>
                        </a>
                    </li>
                @endcan
                @can('about-us-content.view')
                    <li class="menu-item {{ $isAboutUs ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/about-us') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">About Us Contents</span>
                        </a>
                    </li>
                @endcan
                @can('health-package-content.view')
                    <li class="menu-item {{ $ishpc ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/health-package-content') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Health Package Content</span>
                        </a>
                    </li>
                @endcan
                @can('healthcare-contents.view')
                    <li class="menu-item {{ $ishec ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/healthcare-contents') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Healthcare Contents</span>
                        </a>
                    </li>
                @endcan
                @can('corporate-content.view')
                    <li class="menu-item {{ $isCorporateContent ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/corporate-contents') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Corporate Contents</span>
                        </a>
                    </li>
                @endcan
                @can('health-force-contents.view')
                    <li class="menu-item {{ $isHealthForceContents ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/health-force-contents') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Health Force Contents</span>
                        </a>
                    </li>
                @endcan
            </ul>
        </div>
    </li>
@endcanany

@can('principle.view')
    <li class="menu-item {{ $isPrinciple ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/principle" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Principles</span>
        </a>
    </li>
@endcan

{{-- ===== Website ===== --}}
@can('popup-image.view')
    <li class="menu-item {{ $isPopupImage ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/popup-image" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Popup Images</span>
        </a>
    </li>
@endcan

@can('website-banner.view')
    <li class="menu-item {{ $isWebsiteBanner ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/website-banner" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Website Banners</span>
        </a>
    </li>
@endcan

{{-- ===== Story ===== --}}
@can('story-category.view')
    <li class="menu-item {{ $isStoryCategory ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/story-category" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Story Category List</span>
        </a>
    </li>
@endcan

@can('story.view')
    <li class="menu-item {{ $isStory ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/story" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Story List</span>
        </a>
    </li>
@endcan

@can('story-comment.view')
    <li class="menu-item {{ $isStoryComments ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/story-comments" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Story Comment List</span>
        </a>
    </li>
@endcan

{{-- ===== People / Organization ===== --}}
@can('member.view')
    <li class="menu-item {{ $isMembers ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/members" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Member List</span>
        </a>
    </li>
@endcan

@can('people.view')
    <li class="menu-item {{ $isPeople ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/people" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">People List</span>
        </a>
    </li>
@endcan

@can('health-center.view')
    <li class="menu-item {{ $isHealthCenter ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/health-center" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Health Center List</span>
        </a>
    </li>
@endcan

@can('cultural-priority.view')
    <li class="menu-item {{ $isCultural ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/cultural-priorities" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Cultural Priorities List</span>
        </a>
    </li>
@endcan

@can('donate.view')
    <li class="menu-item {{ $isDonate ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/donate" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Donate</span>
        </a>
    </li>
@endcan

@can('news-event.view')
    <li class="menu-item {{ $isNewsEvent ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/news-event" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">News &amp; Events</span>
        </a>
    </li>
@endcan

@can('locator.view')
    <li class="menu-item {{ $isLocator ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/locator" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Locator List</span>
        </a>
    </li>
@endcan

@can('schedule.view')
    <li class="menu-item {{ $isSchedule ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/schedule" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Schedule List</span>
        </a>
    </li>
@endcan

@can('summary-report-setting.view')
    <li class="menu-item {{ $isSummarySettings ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/reports-summary-settings" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Summary Report Settings</span>
        </a>
    </li>
@endcan

@can('contact-request.view')
    <li class="menu-item {{ $isContact ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/contact" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Contact Request List</span>
        </a>
    </li>
@endcan

@can('designation.view')
    <li class="menu-item {{ $isDesignation ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/designation" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Designation</span>
        </a>
    </li>
@endcan

@can('department.view')
    <li class="menu-item {{ $isDepartment ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/department" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Department</span>
        </a>
    </li>
@endcan

@can('career.view')
    <li class="menu-item {{ $isCareer ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/career" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Applicants List</span>
        </a>
    </li>
@endcan

{{-- ===== Gallery ===== --}}
@canany(['photo-album.view', 'photo-sub-album.view', 'photo-gallery.view', 'video-gallery.view'])
    <li class="menu-item menu-item-submenu {{ $galleryOpen ? 'menu-item-open menu-item-here' : '' }}"
        aria-haspopup="true" data-menu-toggle="hover">
        <a href="#" class="menu-link menu-toggle">
            <span class="svg-icon menu-icon">{!! $bucketIcon !!}</span>
            <span class="menu-text">Gallery</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="menu-submenu" style="{{ $galleryOpen ? '' : 'display: none; overflow: hidden;' }}">
            <span class="menu-arrow"></span>
            <ul class="menu-subnav">
                <li class="menu-item menu-item-parent" aria-haspopup="true">
                    <span class="menu-link"><span class="menu-text">Gallery</span></span>
                </li>
                @can('photo-album.view')
                    <li class="menu-item {{ $isPhotoAlbum ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/photo-album') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Photo Album</span>
                        </a>
                    </li>
                @endcan
                @can('photo-sub-album.view')
                    <li class="menu-item {{ $isPhotoSubAlbum ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/photo-sub-album') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Photo Sub Album</span>
                        </a>
                    </li>
                @endcan
                @can('photo-gallery.view')
                    <li class="menu-item {{ $isPhotoGallery ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="{{ url('/admin/photo-gallery') }}" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Photo Gallery</span>
                        </a>
                    </li>
                @endcan
                @can('video-gallery.view')
                    <li class="menu-item {{ $isVideoGallery ? 'menu-item-active' : '' }}" aria-haspopup="true">
                        <a href="/admin/video-gallery" class="menu-link">
                            <i class="menu-bullet menu-bullet-dot"><span></span></i>
                            <span class="menu-text">Video Gallery</span>
                        </a>
                    </li>
                @endcan
            </ul>
        </div>
    </li>
@endcanany

{{-- ===== New backend modules ===== --}}
@can('home-slider.view')
    <li class="menu-item {{ $isHomeSlider ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/home-slider" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Home Slider</span>
        </a>
    </li>
@endcan

@can('service-content.view')
    <li class="menu-item {{ $isServiceContents ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/service-contents" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Service Contents</span>
        </a>
    </li>
@endcan

@can('healthcare-service.view')
    <li class="menu-item {{ $isHealthcareServices ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/healthcare-services" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Healthcare Services</span>
        </a>
    </li>
@endcan

@can('disease-specific-medicare.view')
    <li class="menu-item {{ $isDiseaseMedicare ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/disease-specific-medicare" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Disease Specific Medicares</span>
        </a>
    </li>
@endcan

@can('timeline.view')
    <li class="menu-item {{ $isTimeline ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/timeline" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Timelines</span>
        </a>
    </li>
@endcan

@can('newsletter.view')
    <li class="menu-item {{ $isNewsletter ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/newsletter" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Newsletters</span>
        </a>
    </li>
@endcan

{{-- ===== Settings ===== --}}
@can('setting.view')
    <li class="menu-item {{ $isSetting ? 'menu-item-active' : '' }}" aria-haspopup="true">
        <a href="/admin/setting" class="menu-link">
            <i class="menu-bullet menu-bullet-dot"><span></span></i>
            <span class="menu-text">Settings</span>
        </a>
    </li>
@endcan
