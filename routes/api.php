<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\HomeContentsApiController;
use App\Http\Controllers\API\HomeSliderContentsApiController;
use App\Http\Controllers\API\AboutUsContentsApiController;
use App\Http\Controllers\API\CorporateContentsApiController;
use App\Http\Controllers\API\CulturalPrioritiesApiController;
use App\Http\Controllers\API\CustomerAuthController;
use App\Http\Controllers\API\ServiceContentsApiController;
use App\Http\Controllers\API\HealthcareServicesAPIController;
use App\Http\Controllers\API\DiseaseSpecificMedicareAPIController;
use App\Http\Controllers\API\TimelineAPIController;
use App\Http\Controllers\API\NewsletterAPIController;
use App\Http\Controllers\API\StoryAPIController;
use App\Http\Controllers\API\MembersAPIController;
use App\Http\Controllers\API\PeoplesAPIController;
use App\Http\Controllers\API\HealthCentrersAPIController;
use App\Http\Controllers\API\LocatorsAPIController;
use App\Http\Controllers\API\SummaryReportsSettingsAPIController;
use App\Http\Controllers\API\DepartmentsAPIController;
use App\Http\Controllers\API\DesignationsAPIController;
use App\Http\Controllers\API\DonateController;
use App\Http\Controllers\API\PhotoAlbumsAPIController;
use App\Http\Controllers\API\PhotoGalleryAPIController;
use App\Http\Controllers\API\VideoGalleryAPIController;
use App\Http\Controllers\API\SearchAPIController;
use App\Http\Controllers\API\FormsAPIController;
use App\Http\Controllers\API\HealthCareContentApiController;
use App\Http\Controllers\API\HealthCenterController;
use App\Http\Controllers\API\HealthForceContentsApiController;
use App\Http\Controllers\API\LocationAPIController;
use App\Http\Controllers\API\NewsEventController;
use App\Http\Controllers\API\OrderApiController;
use App\Http\Controllers\API\PackageAPIController;
use App\Http\Controllers\API\WebsiteBannerAPIController;
use App\Http\Controllers\API\ScheduleController;
use App\Http\Controllers\API\SettingController;
use App\Http\Controllers\HealthForceContentsController;
use App\Http\Middleware\CustomerAuthMiddleware;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/* New Module API(s) */


Route::get('cultural-priorities', [CulturalPrioritiesApiController::class, 'index']);
Route::get('/schedules', [ScheduleController::class, 'index']);
Route::get('/popup-images', [HomeContentsApiController::class, 'popupapi']);
Route::get('/donates', [DonateController::class, 'index']);
Route::get('/donates/{id}', [DonateController::class, 'show'])->where('id', '[0-9]+');
Route::get('home-contents', [HomeContentsApiController::class, 'getHomepageContents']);
Route::get('principles', [HomeContentsApiController::class, 'principlesApi']);
Route::get('home-slider-contents', [HomeSliderContentsApiController::class, 'getHomeSliderContents']);
Route::get('about-us-contents', [AboutUsContentsApiController::class, 'getAboutUsContents']);
Route::get('service-contents', [ServiceContentsApiController::class, 'getServiceContents']);
Route::get('healthcare-services', [HealthcareServicesAPIController::class, 'getHealthcareServices']);
Route::get('disease-specific-medicare', [DiseaseSpecificMedicareAPIController::class, 'getDiseaseSpecificMedicare']);
Route::get('timeline', [TimelineAPIController::class, 'getTimeline']);
Route::get('newsletter', [NewsletterAPIController::class, 'getNewsletter']);
Route::get('service-contents/details', [ServiceContentsApiController::class, 'getServiceDetails']);
/* End New Module API(s) */
Route::get('story-categories', [StoryAPIController::class, 'getStoryCategories']);
Route::get('stories', [StoryAPIController::class, 'getStories']);
Route::get('members', [MembersAPIController::class, 'getMembers']);
Route::get('peoples', [PeoplesAPIController::class, 'getPeoples']);
Route::get('health-centers', [HealthCentrersAPIController::class, 'getHealthCenters']);
Route::get('locators', [LocatorsAPIController::class, 'getLocator']);
Route::get('summary-report-settings', [SummaryReportsSettingsAPIController::class, 'getSummaryReportSettings']);
Route::get('departments', [DepartmentsAPIController::class, 'getDepartments']);
Route::get('designations', [DesignationsAPIController::class, 'getDesignations']);
Route::get('photo-albums', [PhotoAlbumsAPIController::class, 'getPhotoAlbums']);
Route::get('photo-galleries', [PhotoGalleryAPIController::class, 'getPhotoGalleries']);
Route::get('video-galleries', [VideoGalleryAPIController::class, 'getVideoGallery']);
Route::get('recommended-video-galleries', [VideoGalleryAPIController::class, 'getRecommendedVideoGallery']);
Route::get('search-results', [SearchAPIController::class, 'getSearchResults']);
Route::post('save-contact-form', [FormsAPIController::class, 'saveContactFormData']);
Route::post('save-career-form', [FormsAPIController::class, 'saveCareerFormData']);
Route::get('/news-events/slider', [NewsEventController::class, 'slider']);
Route::get('/news-events', [NewsEventController::class, 'index']);
Route::get('/news-events/{id}', [NewsEventController::class, 'show']);
Route::get('banners/about', [WebsiteBannerAPIController::class, 'getAboutBanner']);
Route::get('banners/healthcare', [WebsiteBannerAPIController::class, 'getHealthcareBanner']);
Route::get('banners/corporate', [WebsiteBannerAPIController::class, 'getCorporateBanner']);
Route::get('banners/health-force', [WebsiteBannerAPIController::class, 'getHealthForceBanner']);
Route::get('banners/join-us', [WebsiteBannerAPIController::class, 'getJoinUsBanner']);
Route::get('banners/stories', [WebsiteBannerAPIController::class, 'getStoriesBanner']);




// new api
Route::get('summary-report-settings/basic', [SummaryReportsSettingsAPIController::class, 'getSummaryReportSettingsBasic']);
Route::get('summary-report-settings/healthcare', [SummaryReportsSettingsAPIController::class, 'getSummaryReportSettingsHealthcare']);
Route::get('service-contents/home', [ServiceContentsApiController::class, 'getServiceContentsHome']);
Route::get('service-contents/services', [ServiceContentsApiController::class, 'getServiceContentServices']);
Route::get('/get-health-centers', [HealthCenterController::class, 'getHealthCenters']);


Route::post('/orders', [OrderApiController::class, 'store']);
Route::get('/divisions', [LocationAPIController::class, 'getDivisions']);
Route::get('/districts', [LocationAPIController::class, 'getDistricts']);
Route::get('/upazillas', [LocationAPIController::class, 'getUpazillas']);
Route::get('/package-health-centers', [PackageAPIController::class, 'getPackageHealthCenters']);
Route::get('/get-package-categories', [PackageAPIController::class, 'getPackageCategories']);
Route::get('/get-packages', [PackageAPIController::class, 'getPackages']);
Route::get('/card-charge', [PackageAPIController::class, 'cardCharge']);
Route::get('/doctor-charge', [PackageAPIController::class, 'doctor_charge']);
Route::get('/tests', [PackageAPIController::class, 'test_list']);
Route::get('/health-package-content', [PackageAPIController::class, 'getHealthPackageContent']);

Route::post('/customer/register', [CustomerAuthController::class, 'register']);
Route::post('/customer/login', [CustomerAuthController::class, 'login']);
Route::post('/customer/check-email', [CustomerAuthController::class, 'checkEmail']);

Route::post('/customer/forgot-password', [CustomerAuthController::class, 'forgotPassword']);
Route::post('/customer/verify-otp', [CustomerAuthController::class, 'verifyOtp']);
Route::post('/customer/reset-password', [CustomerAuthController::class, 'resetPassword']);

Route::middleware([CustomerAuthMiddleware::class])->group(function () {

    Route::get('/profile', [CustomerAuthController::class, 'profile']);
    Route::post('/logout', [CustomerAuthController::class, 'logout']);
    Route::post('profile/update', [CustomerAuthController::class, 'updateProfile'])
        ->middleware('auth:customer');
});
Route::get('/setting', [SettingController::class, 'index']);


Route::get('/healthcare-content', [HealthCareContentApiController::class, 'getContents']);
Route::get('/corporate-contents', [CorporateContentsApiController::class, 'getContents']);
Route::get('/healthforce-content', [HealthForceContentsApiController::class, 'getContents']);
