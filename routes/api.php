<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Vacancy\VacancyController;
use App\Http\Controllers\Vacancy\EducationController;
use App\Http\Controllers\Vacancy\CouncilController;
use App\Http\Controllers\Vacancy\TrainingController;
use App\Http\Controllers\Vacancy\ExperienceinfoController;
use App\Http\Controllers\LookAllDetailsController;
use App\Http\Controllers\Recruitment\JobtypeController;
use App\Http\Controllers\Recruitment\JobserviceController;
use App\Http\Controllers\Recruitment\DesignationsController;
use App\Http\Controllers\Recruitment\JobgroupsController;
use App\Http\Controllers\Recruitment\JobclassesController;
use App\Http\Controllers\Recruitment\AddJobsController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\PaymentGatewayController; 
use App\Http\Controllers\RegisteredUsersController; 
use App\Http\Controllers\Candidate_verification_forwardingController; 
use App\Http\Controllers\AdminsController;









Route::post('/signup',[AuthController::class,'signup']);
Route::post('/login',[AuthController::class,'login']);
Route::get('districts/{province_id}',[LookAllDetailsController::class, 'getDistrictsByProvince']);
Route::get('municipalities/{district_id}',[LookAllDetailsController::class, 'getMunicipalitiesByDistrict']);
Route::get('province', [LookAllDetailsController::class, 'getProvince']);
Route::get('districts', [LookAllDetailsController::class, 'getAllDistricts']);

Route::get('/options', [LookAllDetailsController::class, 'getAllOptions']);  

Route::middleware('auth:sanctum')->group(function () {
    Route::get('personalsinfo',[VacancyController::class, 'getPersonalInfo']);
    Route::get('contactsinfo',[VacancyController::class, 'getContactInfo']);
    Route::get('othersinfo', [VacancyController::class, 'getOthersInfo']);
    Route::get('documentsinfo',[VacancyController::class, 'getDocumentInfo']);
    Route::post('/personalsinfo',[VacancyController::class, 'personalInfo']);
    Route::post('/contactsinfo',[VacancyController::class, 'contactInfo']);
    Route::post('/othersinfo/',[VacancyController::class, 'othersInfo']);
    Route::post('/documentsinfo',[VacancyController::class, 'documentInfo']);
    
    Route::get('/educationsinfo',[EducationController::class, 'index']);
    Route::get('/educationsinfo/{id}',[EducationController::class, 'show']);
    Route::post('/educationsinfo',[EducationController::class, 'store']);
    Route::post('/educationsinfo/{id}',[EducationController::class, 'update']);
    Route::delete('/educationsinfo/{id}',[EducationController::class, 'destroy']);
    
    Route::get('/councilsinfo',[CouncilController::class, 'index']);
    Route::get('/councilsinfo/{id}',[CouncilController::class, 'show']);
    Route::post('/councilsinfo',[CouncilController::class, 'store']);
    Route::post('/councilsinfo/{id}',[CouncilController::class, 'update']);
    Route::delete('/councilsinfo/{id}',[CouncilController::class, 'destroy']);

    Route::get('/trainingsinfo',[TrainingController::class,'index'] );
    Route::get('/trainingsinfo/{id}',[TrainingController::class,'show'] );
    Route::post('/trainingsinfo',[TrainingController::class,'store'] );
    Route::post('/trainingsinfo/{id}',[TrainingController::class,'update'] );
    Route::delete('/trainingsinfo/{id}',[TrainingController::class,'destroy'] );

    Route::get('/experiencesinfo',[ExperienceinfoController::class,'index'] );
    Route::get('/experiencesinfo/{id}',[ExperienceinfoController::class,'show'] );
    Route::post('/experiencesinfo',[ExperienceinfoController::class,'store'] );
    Route::post('/experiencesinfo/{id}',[ExperienceinfoController::class,'update']);
    Route::delete('/experiencesinfo/{id}',[ExperienceinfoController::class,'destroy']);



    Route::get('/allcandidates',[CandidateController::class,'index']);
    Route::get('/allcandidates/{id}',[CandidateController::class,'show']);
    Route::post('/apply',[CandidateController::class,'store']);
    Route::get('/myapplications',[CandidateController::class,'MyApplication']);
    Route::get('/candidates/{id}',[CandidateController::class,'candidateGetById']);
    
    
    Route::post('/candidate/verifications',[Candidate_verification_forwardingController::class,'store']);



    Route::get('/admins',[AdminsController::class,'index']);
    Route::get('/admins/{id}',[AdminsController::class,'show']);
    Route::post('/admins',[AdminsController::class,'store']);
    Route::post('/admins/{id}',[AdminsController::class,'update']);
    Route::delete('/admins/{id}',[AdminsController::class,'delete']);

});



Route::get('/jobtypes',[JobtypeController::class, 'index']);
Route::get('/jobtypes/{id}',[JobtypeController::class, 'show']);
Route::post('/jobtypes',[JobtypeController::class, 'store']);
Route::post('/jobtypes/{id}',[JobtypeController::class, 'update']);
Route::delete('/jobtypes/{id}',[JobtypeController::class, 'delete']);

Route::get('/jobservices',[JobserviceController::class, 'index']);
Route::get('/jobservices/{id}',[JobserviceController::class, 'show']);
Route::post('/jobservices',[JobserviceController::class, 'store']);
Route::post('/jobservices/{id}',[JobserviceController::class, 'update']);
Route::delete('/jobservices/{id}',[JobserviceController::class, 'delete']);


Route::get('/designations',[DesignationsController::class, 'index']);
Route::get('/designations/{id}',[DesignationsController::class, 'show']);
Route::post('/designations',[DesignationsController::class,'store']);
Route::post('/designations/{id}',[DesignationsController::class, 'update']);
Route::delete('/designations/{id}',[DesignationsController::class, 'delete']);

//Jobgroups
Route::get('/jobgroups',[JobgroupsController::class, 'index']);
Route::get('/jobgroups/{id}',[JobgroupsController::class, 'show']);
Route::post('/jobgroups',[JobgroupsController::class, 'store']);
Route::post('/jobgroups/{id}',[JobgroupsController::class, 'update']);
Route::delete('/jobgroups/{id}',[JobgroupsController::class, 'delete']); 



//Jobclasses
Route::get('/jobclasses',[JobclassesController::class,'index']);
Route::get('/jobclasses/{id}',[JobclassesController::class,'show']);
Route::post('/jobclasses',[JobclassesController::class,'store']);
Route::post('/jobclasses/{id}',[JobclassesController::class,'update']);
Route::delete('/jobclasses/{id}',[JobclassesController::class,'delete']);

Route::get('/jobs',[AddJobsController::class,'index']);
Route::get('/jobs/{id}',[AddJobsController::class,'show']);
Route::post('/jobs',[AddJobsController::class,'store']);
Route::post('/jobs/{id}',[AddJobsController::class,'update']);
Route::delete('/jobs/{id}',[AddJobsController::class,'delete']);

Route::post('/payments/{id}', [PaymentGatewayController::class, 'updateByPaymentGateway']);

    
Route::get('/registered-users',[RegisteredUsersController::class, 'showAll']);


Route::get('/candidate/verifications',[Candidate_verification_forwardingController::class,'showAllCandidateVerificationForwarding']);
Route::get('/candidate/verifications/{id}',[Candidate_verification_forwardingController::class,'getByCandidateVerificationForwarding']);















